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
    protected $signature = 'attendance:update-absent-to-leave';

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
            $this->info('Processing records from current year: ' . date('Y'));

            // Find all Absent records from current year
            $absentRecords = DB::table('t_att_status_log')
                ->where('status', 'Absent')
                ->whereYear('att_date', date('Y'))
                ->get();

            if ($absentRecords->isEmpty()) {
                $this->info('No Absent records found for the current year.');
                return 0;
            }

            $this->info("Found {$absentRecords->count()} Absent records to process.");

            $updatedCount = 0;
            $notFoundCount = 0;
            $errorCount = 0;

            // Process each Absent record
            foreach ($absentRecords as $record) {
                try {
                    // Find matching leave application for this employee and date
                    // Consider all leave statuses, select most recent if multiple matches
                    $leave = DB::table('leaves as l')
                        ->join('leave_types as lt', 'l.leave_type_id', '=', 'lt.id')
                        ->where('l.emp_mid', $record->emp_mid)
                        ->where('l.from_date', '<=', $record->att_date)
                        ->where('l.to_date', '>=', $record->att_date)
                        ->orderBy('l.created_at', 'desc')
                        ->select('lt.leave_name')
                        ->first();

                    if ($leave) {
                        // Update the status to leave type name
                        DB::table('t_att_status_log')
                            ->where('id', $record->id)
                            ->update([
                                'status' => $leave->leave_name,
                                'updated_at' => now()
                            ]);

                        $updatedCount++;
                        $this->line("Updated record ID {$record->id} (Emp: {$record->emp_mid}, Date: {$record->att_date}) to '{$leave->leave_name}'");
                    } else {
                        $notFoundCount++;
                        if ($this->getOutput()->isVerbose()) {
                            $this->line("No leave found for record ID {$record->id} (Emp: {$record->emp_mid}, Date: {$record->att_date})");
                        }
                    }
                } catch (Exception $e) {
                    $errorCount++;
                    $this->error("Error processing record ID {$record->id}: " . $e->getMessage());
                    Log::error("Error updating absent to leave type", [
                        'record_id' => $record->id,
                        'emp_mid' => $record->emp_mid,
                        'att_date' => $record->att_date,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }

            // Display summary
            $this->info("\n=== Summary ===");
            $this->info("Total records processed: {$absentRecords->count()}");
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

