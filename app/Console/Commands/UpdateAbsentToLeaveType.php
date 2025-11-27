<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Attendance\t_att_status_log;

class UpdateAbsentToLeaveType extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:update-absent-to-leave
                            {--all-years : Process all years instead of just current year}
                            {--debug : Show detailed debug information}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Absent status to leave type name for employees with leave applications';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $this->info('Starting absent to leave type update process...');
            $currentYear = date('Y');
            $this->info('Processing records from current year: ' . $currentYear);

            // Debug: Check total Absent records
            $totalAbsent = DB::table('t_att_status_log')
                ->where('status', 'Absent')
                ->count();

            $this->info("Total Absent records in database: {$totalAbsent}");

            // Debug: Check for potential status variations
            if ($this->option('debug')) {
                $statusVariations = DB::table('t_att_status_log')
                    ->selectRaw('status, COUNT(*) as count')
                    ->whereRaw("LOWER(TRIM(status)) LIKE '%absent%'")
                    ->groupBy('status')
                    ->get();

                if ($statusVariations->isNotEmpty()) {
                    $this->info('Status variations containing "absent":');
                    foreach ($statusVariations as $statusData) {
                        $this->line("  '{$statusData->status}': {$statusData->count} records");
                    }
                }
            }

            // Debug: Check Absent records by year
            $absentByYear = DB::table('t_att_status_log')
                ->where('status', 'Absent')
                ->selectRaw('YEAR(att_date) as year, COUNT(*) as count')
                ->groupBy('year')
                ->orderBy('year', 'desc')
                ->get();

            if ($absentByYear->isNotEmpty()) {
                $this->info('Absent records by year:');
                foreach ($absentByYear as $yearData) {
                    $this->line("  Year {$yearData->year}: {$yearData->count} records");
                }
            }

            // Find all Absent records
            $query = DB::table('t_att_status_log')
                ->where('status', 'Absent');

            if (!$this->option('all-years')) {
                $query->whereYear('att_date', $currentYear);
                $this->info("Filtering for year: {$currentYear}");
            } else {
                $this->info('Processing all years (--all-years option used)');
            }

            $absentRecords = $query->get();

            if ($absentRecords->isEmpty()) {
                $this->warn('No Absent records found.');
                if (!$this->option('all-years')) {
                    $this->info('Use --all-years to process all years, or check the year breakdown above.');
                }
                return 0;
            }

            $totalRecords = $absentRecords->count();
            $this->info("Found {$totalRecords} Absent records to process.");

            // Use optimized bulk update approach
            // First, get all records that have matching leaves using a single query
            $this->info('Checking for matching leave applications...');

            // Get all Absent records with their matching leave types
            // Using a subquery to get the most recent leave for each date range
            $recordsWithLeaves = DB::table('t_att_status_log as att')
                ->join('leaves as l', function($join) {
                    $join->on('att.emp_mid', '=', 'l.emp_mid')
                         ->whereRaw('att.att_date >= l.from_date')
                         ->whereRaw('att.att_date <= l.to_date');
                })
                ->join('leave_types as lt', 'l.leave_type_id', '=', 'lt.id')
                ->where('att.status', 'Absent')
                ->when(!$this->option('all-years'), function($query) use ($currentYear) {
                    $query->whereYear('att.att_date', $currentYear);
                })
                ->whereRaw('l.created_at = (
                    SELECT MAX(l2.created_at)
                    FROM leaves l2
                    WHERE l2.emp_mid = l.emp_mid
                    AND l2.from_date = l.from_date
                    AND l2.to_date = l.to_date
                    AND att.att_date >= l2.from_date
                    AND att.att_date <= l2.to_date
                )')
                ->select('att.id', 'lt.leave_name')
                ->distinct()
                ->get();

            $this->info("Found {$recordsWithLeaves->count()} records with matching leave applications.");

            if ($recordsWithLeaves->isEmpty()) {
                $this->warn('No matching leave applications found for any Absent records.');
                $this->info("\n=== Summary ===");
                $this->info("Total records checked: {$totalRecords}");
                $this->info("Successfully updated: 0");
                $this->info("No leave found: {$totalRecords}");
                return 0;
            }

            // Process updates in chunks for better performance
            $updatedCount = 0;
            $errorCount = 0;
            $chunkSize = 1000;
            $chunks = $recordsWithLeaves->chunk($chunkSize);

            $this->info("Updating records in chunks of {$chunkSize}...");
            $bar = $this->output->createProgressBar($recordsWithLeaves->count());
            $bar->start();

            foreach ($chunks as $chunk) {
                try {
                    foreach ($chunk as $record) {
                        try {
                            DB::table('t_att_status_log')
                                ->where('id', $record->id)
                                ->update([
                                    'status' => $record->leave_name,
                                    'updated_at' => now()
                                ]);
                            $updatedCount++;
                            $bar->advance();
                        } catch (Exception $e) {
                            $errorCount++;
                            $bar->advance();
                            Log::error("Error updating record", [
                                'record_id' => $record->id,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }
                } catch (Exception $e) {
                    $errorCount += $chunk->count();
                    $bar->advance($chunk->count());
                    Log::error("Error processing chunk", [
                        'error' => $e->getMessage()
                    ]);
                }
            }

            $bar->finish();
            $this->newLine(2);

            // Display summary
            $notFoundCount = $totalRecords - $updatedCount - $errorCount;
            $this->info("\n=== Summary ===");
            $this->info("Total records checked: {$totalRecords}");
            $this->info("Records with matching leaves: {$recordsWithLeaves->count()}");
            $this->info("Successfully updated: {$updatedCount}");
            $this->info("No leave found: {$notFoundCount}");
            if ($errorCount > 0) {
                $this->warn("Errors encountered: {$errorCount}");
            }

            $this->info("\nProcess completed successfully.");

            return 0;

        } catch (Exception $e) {
            $this->error("Error updating absent to leave type: " . $e->getMessage());
            Log::error("Absent to leave type update failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'executed_at' => now()
            ]);
            return 1;
        }
    }
}

