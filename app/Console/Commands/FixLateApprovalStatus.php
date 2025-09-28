<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FixLateApprovalStatus extends Command
{
    protected $signature = 'attendance:fix-late-approval
        {--days=30 : Process last N days of data}
        {--dry-run : Preview only}
        {--debug : Show debug information}';

    protected $description = 'Fix late approval statuses by prioritizing Late Approved over Late Applied';

    private $startTime;
    private $totalProcessed = 0;
    private $totalFixed = 0;
    private $totalErrors = 0;

    public function handle(): int
    {
        $this->startTime = microtime(true);
        $this->info('=== LATE APPROVAL STATUS FIX STARTED ===');
        $this->info('Start Time: ' . Carbon::now()->format('Y-m-d H:i:s'));

        $days = max(1, (int) $this->option('days'));
        $isDryRun = $this->option('dry-run');
        $isDebug = $this->option('debug');

        $this->info("Processing last {$days} days of data");

        if ($isDryRun) {
            $this->info('DRY RUN MODE - No changes will be made');
        }

        try {
            $this->fixLateApprovalStatuses($days, $isDryRun, $isDebug);
            $this->logFinalResults();

        } catch (\Throwable $e) {
            $this->logError($e);
            return 1;
        }

        return 0;
    }

    private function fixLateApprovalStatuses(int $days, bool $isDryRun, bool $isDebug): void
    {
        $startDate = Carbon::now()->subDays($days);
        $endDate = Carbon::now();

        $this->info("Date range: {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}");

        // Get all attendance records that have late approval logs
        $attendanceRecords = $this->getAttendanceRecordsWithLateApprovals($startDate, $endDate, $isDebug);

        if ($attendanceRecords->isEmpty()) {
            $this->info('No attendance records with late approvals found for the specified period');
            return;
        }

        $this->info("Found {$attendanceRecords->count()} attendance records with late approvals to process");

        // Process each attendance record
        foreach ($attendanceRecords as $record) {
            try {
                $this->processAttendanceRecord($record, $isDryRun, $isDebug);
                $this->totalProcessed++;
            } catch (\Throwable $e) {
                $this->totalErrors++;
                Log::error('Late approval fix failed', [
                    'att_log_id' => $record->id,
                    'machine_id' => $record->machine_id,
                    'att_date' => $record->att_date,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                if ($isDebug) {
                    $this->error("Error processing attendance record {$record->id}: " . $e->getMessage());
                }
            }
        }
    }

    private function getAttendanceRecordsWithLateApprovals(Carbon $startDate, Carbon $endDate, bool $isDebug): \Illuminate\Support\Collection
    {
        $queryStart = microtime(true);

        // Get attendance records that have late approval logs
        $data = DB::table('t_att_status_log as tasl')
            ->join('late_approval_logs as lal', 'lal.att_log_mid', '=', 'tasl.id')
            ->whereBetween('tasl.att_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('tasl.status', ['Late', 'Late Applied', 'Late Approved'])
            ->select([
                'tasl.id',
                'tasl.att_date',
                'tasl.machine_id',
                'tasl.status as current_status',
                DB::raw('GROUP_CONCAT(DISTINCT lal.status ORDER BY lal.status SEPARATOR ",") as approval_statuses')
            ])
            ->groupBy('tasl.id', 'tasl.att_date', 'tasl.machine_id', 'tasl.status')
            ->orderBy('tasl.att_date', 'desc')
            ->orderBy('tasl.id')
            ->get();

        $queryTime = round((microtime(true) - $queryStart) * 1000, 2);

        if ($isDebug) {
            $this->info("Late approval query completed in {$queryTime}ms");
        }

        return $data;
    }

    private function processAttendanceRecord($record, bool $isDryRun, bool $isDebug): void
    {
        $attLogId = $record->id;
        $currentStatus = $record->current_status;
        $approvalStatuses = $record->approval_statuses;

        // Determine the correct status based on approval logs
        $correctStatus = $this->determineCorrectStatus($approvalStatuses, $currentStatus);

        // Only update if the status needs to be changed
        if ($correctStatus !== $currentStatus) {
            if (!$isDryRun) {
                DB::table('t_att_status_log')
                    ->where('id', $attLogId)
                    ->update(['status' => $correctStatus]);
            }

            $this->totalFixed++;

            if ($isDebug) {
                $this->info("FIXED: ID {$attLogId}, Machine {$record->machine_id}, Date {$record->att_date}");
                $this->info("  Current: {$currentStatus} → Correct: {$correctStatus}");
                $this->info("  Approval Statuses: {$approvalStatuses}");
            }
        } else {
            if ($isDebug) {
                $this->info("SKIP: ID {$attLogId}, Machine {$record->machine_id}, Date {$record->att_date} (already correct: {$currentStatus})");
            }
        }
    }

    private function determineCorrectStatus(string $approvalStatuses, string $currentStatus): string
    {
        // Split the comma-separated approval statuses
        $statuses = explode(',', $approvalStatuses);
        $statuses = array_unique($statuses);

        // Priority order: Late Approved > Late Applied > Late
        if (in_array('Late Approved', $statuses)) {
            return 'Late Approved';
        }

        if (in_array('Late Applied', $statuses)) {
            return 'Late Applied';
        }

        // If only 'Late' or no specific approval status, keep as 'Late'
        return 'Late';
    }

    private function logFinalResults(): void
    {
        $endTime = microtime(true);
        $totalDuration = round(($endTime - $this->startTime) * 1000, 2);
        $totalDurationSeconds = round($totalDuration / 1000, 2);

        $this->info("\n=== LATE APPROVAL FIX COMPLETED ===");
        $this->info("End Time: " . Carbon::now()->format('Y-m-d H:i:s'));
        $this->info("Total Duration: {$totalDuration}ms ({$totalDurationSeconds}s)");
        $this->info("Total Processed: {$this->totalProcessed}");
        $this->info("Records Fixed: {$this->totalFixed}");
        $this->info("Total Errors: {$this->totalErrors}");

        if ($this->totalProcessed > 0) {
            $avgTimePerRecord = round($totalDuration / $this->totalProcessed, 2);
            $this->info("Average time per record: {$avgTimePerRecord}ms");
        }

        // Log to file for monitoring
        Log::info('Late approval status fix completed', [
            'total_duration_ms' => $totalDuration,
            'total_duration_seconds' => $totalDurationSeconds,
            'total_processed' => $this->totalProcessed,
            'records_fixed' => $this->totalFixed,
            'total_errors' => $this->totalErrors,
            'avg_time_per_record_ms' => $this->totalProcessed > 0 ? round($totalDuration / $this->totalProcessed, 2) : 0,
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
        ]);
    }

    private function logError(\Throwable $e): void
    {
        $endTime = microtime(true);
        $totalDuration = round(($endTime - $this->startTime) * 1000, 2);

        $this->error("\n=== LATE APPROVAL FIX FAILED ===");
        $this->error("Error: " . $e->getMessage());
        $this->error("Duration before failure: {$totalDuration}ms");
        $this->error("Processed before failure: {$this->totalProcessed}");
        $this->error("Fixed before failure: {$this->totalFixed}");

        Log::error('Late approval status fix failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'duration_before_failure_ms' => $totalDuration,
            'processed_before_failure' => $this->totalProcessed,
            'fixed_before_failure' => $this->totalFixed,
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
        ]);
    }
}
