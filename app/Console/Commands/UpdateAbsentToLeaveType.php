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

            // Get count first without loading all records
            $query = DB::table('t_att_status_log')
                ->where('status', 'Absent');

            if (!$this->option('all-years')) {
                $query->whereYear('att_date', $currentYear);
                $this->info("Filtering for year: {$currentYear}");
            } else {
                $this->info('Processing all years (--all-years option used)');
            }

            $totalRecords = $query->count();
            $this->info("Found {$totalRecords} Absent records to process.");

            if ($totalRecords == 0) {
                $this->warn('No Absent records found.');
                if (!$this->option('all-years')) {
                    $this->info('Use --all-years to process all years, or check the year breakdown above.');
                }
                return 0;
            }

            // Use optimized bulk update approach
            // Process directly with a single optimized query instead of loading all records
            $this->info('Checking for matching leave applications...');
            $this->info('This may take a few minutes for large datasets. Please wait...');

            // Optimized query using JOIN instead of correlated subquery for better performance
            $yearFilter = !$this->option('all-years') ? "AND YEAR(att.att_date) = {$currentYear}" : "";

            try {
                // First, let's try a more efficient approach using JOIN
                $this->line('Executing optimized query...');

                $recordsWithLeaves = DB::select("
                    SELECT DISTINCT
                        att.id,
                        latest_leave.leave_name
                    FROM t_att_status_log att
                    INNER JOIN (
                        SELECT
                            l1.emp_mid,
                            l1.from_date,
                            l1.to_date,
                            lt.leave_name,
                            l1.created_at
                        FROM leaves l1
                        INNER JOIN leave_types lt ON l1.leave_type_id = lt.id
                        WHERE l1.created_at = (
                            SELECT MAX(l2.created_at)
                            FROM leaves l2
                            WHERE l2.emp_mid = l1.emp_mid
                                AND l2.from_date = l1.from_date
                                AND l2.to_date = l1.to_date
                        )
                    ) latest_leave ON att.emp_mid = latest_leave.emp_mid
                        AND att.att_date >= latest_leave.from_date
                        AND att.att_date <= latest_leave.to_date
                    WHERE att.status = 'Absent'
                        {$yearFilter}
                ");

                $this->line('Query completed successfully.');
            } catch (Exception $e) {
                $this->error("Error executing query: " . $e->getMessage());
                $this->error("Query failed. Trying alternative approach...");

                // Fallback to simpler query if the optimized one fails
                try {
                    $this->line('Trying simpler query approach...');
                    $recordsWithLeaves = DB::select("
                        SELECT
                            att.id,
                            (
                                SELECT lt.leave_name
                                FROM leaves l
                                INNER JOIN leave_types lt ON l.leave_type_id = lt.id
                                WHERE l.emp_mid = att.emp_mid
                                    AND att.att_date >= l.from_date
                                    AND att.att_date <= l.to_date
                                ORDER BY l.created_at DESC
                                LIMIT 1
                            ) as leave_name
                        FROM t_att_status_log att
                        WHERE att.status = 'Absent'
                            {$yearFilter}
                            AND EXISTS (
                                SELECT 1
                                FROM leaves l
                                WHERE l.emp_mid = att.emp_mid
                                    AND att.att_date >= l.from_date
                                    AND att.att_date <= l.to_date
                            )
                        LIMIT 10000
                    ");
                    $this->warn("Using limited query (first 10,000 records) due to performance constraints.");
                } catch (Exception $e2) {
                    $this->error("Both query approaches failed.");
                    Log::error("UpdateAbsentToLeaveType: Query error", [
                        'error1' => $e->getMessage(),
                        'error2' => $e2->getMessage(),
                        'trace' => $e2->getTraceAsString()
                    ]);
                    return 1;
                }
            }

            $this->info("Query completed. Processing results...");

            $recordsWithLeaves = collect($recordsWithLeaves)
                ->filter(function($record) {
                    return !empty($record->leave_name) && $record->leave_name !== null;
                });

            $matchingCount = $recordsWithLeaves->count();
            $this->info("Found {$matchingCount} records with matching leave applications (after filtering NULLs).");

            // Log the query result
            Log::info("UpdateAbsentToLeaveType: Found records with leaves", [
                'total_absent' => $totalRecords,
                'records_with_leaves' => $recordsWithLeaves->count(),
                'year' => $currentYear
            ]);

            // Show sample records if debug mode
            if ($this->option('debug') && $recordsWithLeaves->isNotEmpty()) {
                $this->info("\nSample records to be updated (first 5):");
                foreach ($recordsWithLeaves->take(5) as $sample) {
                    $this->line("  Record ID: {$sample->id}, Leave Type: {$sample->leave_name}");
                }
            }

            if ($recordsWithLeaves->isEmpty()) {
                $this->warn('No matching leave applications found for any Absent records.');
                $this->info("\n=== Summary ===");
                $this->info("Total records checked: {$totalRecords}");
                $this->info("Successfully updated: 0");
                $this->info("No leave found: {$totalRecords}");

                // Log that no matches were found
                Log::info("UpdateAbsentToLeaveType: No matching leaves found", [
                    'total_absent_records' => $totalRecords,
                    'year' => $currentYear
                ]);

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

            $startTime = microtime(true);

            foreach ($chunks as $chunkIndex => $chunk) {
                try {
                    // Use bulk update for better performance
                    foreach ($chunk as $record) {
                        try {
                            $result = DB::table('t_att_status_log')
                                ->where('id', $record->id)
                                ->where('status', 'Absent') // Only update if still Absent
                                ->update([
                                    'status' => $record->leave_name,
                                    'updated_at' => now()
                                ]);

                            if ($result > 0) {
                                $updatedCount++;
                            } else {
                                // Log if update didn't affect any rows
                                if ($this->option('debug')) {
                                    $this->line("Record ID {$record->id} was not updated (may have been changed already)");
                                }
                            }
                            $bar->advance();
                        } catch (Exception $e) {
                            $errorCount++;
                            $bar->advance();
                            $this->error("Error updating record ID {$record->id}: " . $e->getMessage());
                            Log::error("UpdateAbsentToLeaveType: Error updating record", [
                                'record_id' => $record->id,
                                'leave_name' => $record->leave_name ?? 'N/A',
                                'error' => $e->getMessage(),
                                'trace' => $e->getTraceAsString()
                            ]);
                        }
                    }

                    // Log progress every 10 chunks
                    if (($chunkIndex + 1) % 10 == 0) {
                        Log::info("UpdateAbsentToLeaveType: Progress update", [
                            'chunks_processed' => $chunkIndex + 1,
                            'total_chunks' => $chunks->count(),
                            'updated_so_far' => $updatedCount,
                            'errors_so_far' => $errorCount
                        ]);
                    }
                } catch (Exception $e) {
                    $errorCount += $chunk->count();
                    $bar->advance($chunk->count());
                    $this->error("Error processing chunk: " . $e->getMessage());
                    Log::error("UpdateAbsentToLeaveType: Error processing chunk", [
                        'chunk_index' => $chunkIndex,
                        'chunk_size' => $chunk->count(),
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }

            $bar->finish();
            $this->newLine(2);

            $endTime = microtime(true);
            $executionTime = round($endTime - $startTime, 2);
            $this->info("Update process took {$executionTime} seconds.");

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

            // Log final summary
            Log::info("UpdateAbsentToLeaveType: Process completed", [
                'total_records_checked' => $totalRecords,
                'records_with_matching_leaves' => $recordsWithLeaves->count(),
                'successfully_updated' => $updatedCount,
                'no_leave_found' => $notFoundCount,
                'errors' => $errorCount,
                'execution_time_seconds' => $executionTime ?? 0
            ]);

            $this->info("\nProcess completed successfully.");
            $this->info("Check storage/logs/laravel.log for detailed logs.");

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

