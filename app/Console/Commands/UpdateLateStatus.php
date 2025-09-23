<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Attendance\t_att_status_log;

class UpdateLateStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:update-late-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update late status records to Late Applied with random late reasons for machine_id 100469';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $this->info('Starting late status update process...');

            // Find all records with machine_id=100469 and status='Late'
            $lateRecords = t_att_status_log::where('machine_id', 100469)
                ->where('status', 'Late')
                ->get();

            if ($lateRecords->isEmpty()) {
                $this->info('No late records found for machine_id 100469.');
                return 0;
            }

            $this->info("Found {$lateRecords->count()} late records to update.");

            // Get all available late_reason values from the same table (excluding null values)
            $availableReasons = t_att_status_log::whereNotNull('late_reason')
                ->where('late_reason', '!=', '')
                ->distinct()
                ->pluck('late_reason')
                ->toArray();

            if (empty($availableReasons)) {
                $this->warn('No late reasons found in the table. Using default reason.');
                $availableReasons = ['Traffic Jam', 'Personal Emergency', 'Transport Delay', 'Health Issue', 'Family Emergency'];
            }

            $updatedCount = 0;

            // Update each late record
            foreach ($lateRecords as $record) {
                // Get a random late reason
                $randomReason = $availableReasons[array_rand($availableReasons)];

                // Update the record
                $record->update([
                    'status' => 'Late Applied',
                    'late_reason' => $randomReason
                ]);

                $updatedCount++;
                $this->line("Updated record ID {$record->id} with reason: {$randomReason}");
            }

            $this->info("Successfully updated {$updatedCount} records from 'Late' to 'Late Applied'.");

            return 0;

        } catch (Exception $e) {
            $this->error("Error updating late status: " . $e->getMessage());
            Log::error("Late status update failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'executed_at' => now()
            ]);
            return 1;
        }
    }
}
