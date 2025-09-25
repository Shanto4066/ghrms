<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ConsolidateAttendanceData extends Command
{
    protected $signature = 'attendance:consolidate
        {--days=4 : Process last N days of data}
        {--dry-run : Preview only}
        {--debug : Show debug information}';

    protected $description = 'Consolidate raw attendance punches into daily intime/outtime records (equivalent to att_min_max procedure)';

    private $startTime;
    private $totalProcessed = 0;
    private $totalInserted = 0;
    private $totalUpdated = 0;
    private $totalErrors = 0;

    public function handle(): int
    {
        $this->startTime = microtime(true);
        $this->info('=== ATTENDANCE DATA CONSOLIDATION STARTED ===');
        $this->info('Start Time: ' . Carbon::now()->format('Y-m-d H:i:s'));

        $days = max(1, (int) $this->option('days'));
        $isDryRun = $this->option('dry-run');
        $isDebug = $this->option('debug');

        $this->info("Processing last {$days} days of data");

        if ($isDryRun) {
            $this->info('DRY RUN MODE - No changes will be made');
        }

        try {
            $this->consolidateAttendanceData($days, $isDryRun, $isDebug);
            $this->logFinalResults();

        } catch (\Throwable $e) {
            $this->logError($e);
            return 1;
        }

        return 0;
    }

    private function consolidateAttendanceData(int $days, bool $isDryRun, bool $isDebug): void
    {
        $startDate = Carbon::now()->subDays($days);
        $endDate = Carbon::now();

        $this->info("Date range: {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}");

        // Get consolidated data from raw attendance table
        $consolidatedData = $this->getConsolidatedData($startDate, $endDate, $isDebug);

        if ($consolidatedData->isEmpty()) {
            $this->info('No raw attendance data found for the specified period');
            return;
        }

        $this->info("Found {$consolidatedData->count()} consolidated records to process");

        // Process each consolidated record
        foreach ($consolidatedData as $record) {
            try {
                $this->processConsolidatedRecord($record, $isDryRun, $isDebug);
                $this->totalProcessed++;
            } catch (\Throwable $e) {
                $this->totalErrors++;
                Log::error('Consolidation processing failed', [
                    'machine_id' => $record->machine_id,
                    'att_date' => $record->att_date,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                if ($isDebug) {
                    $this->error("Error processing machine {$record->machine_id} for {$record->att_date}: " . $e->getMessage());
                }
            }
        }
    }

    private function getConsolidatedData(Carbon $startDate, Carbon $endDate, bool $isDebug): \Illuminate\Support\Collection
    {
        $queryStart = microtime(true);

        // This query replicates the stored procedure logic
        $data = DB::table('t_att')
            ->select([
                'machine_id',
                DB::raw('CAST(dtime AS DATE) as att_date'),
                DB::raw('MIN(DATE_FORMAT(TIMESTAMP(dtime), \'%H:%i\')) as intime'),
                DB::raw('MAX(DATE_FORMAT(TIMESTAMP(dtime), \'%H:%i\')) as outtime'),
                'src'
            ])
            ->whereBetween(DB::raw('CAST(dtime AS DATE)'), [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('machine_id', DB::raw('CAST(dtime AS DATE)'), 'src')
            ->orderBy('att_date')
            ->orderBy('machine_id')
            ->get();

        $queryTime = round((microtime(true) - $queryStart) * 1000, 2);

        if ($isDebug) {
            $this->info("Consolidation query completed in {$queryTime}ms");
        }

        return $data;
    }

    private function processConsolidatedRecord($record, bool $isDryRun, bool $isDebug): void
    {
        $machineId = $record->machine_id;
        $attDate = $record->att_date;
        $intime = $record->intime;
        $outtime = $record->outtime;
        $src = $record->src;

        // Check if record already exists
        $existingRecord = DB::table('t_att_inout')
            ->where('att_date', $attDate)
            ->where('machine_id', $machineId)
            ->first();

        if (!$existingRecord) {
            // Record doesn't exist - INSERT
            if (!$isDryRun) {
                DB::table('t_att_inout')->insert([
                    'machine_id' => $machineId,
                    'att_date' => $attDate,
                    'intime' => $intime,
                    'outtime' => $outtime,
                    'src' => $src,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            $this->totalInserted++;

            if ($isDebug) {
                $this->info("INSERT: Machine {$machineId}, Date {$attDate}, Time {$intime}-{$outtime}");
            }
        } else {
            // Record exists - check if times are different
            if ($existingRecord->intime !== $intime || $existingRecord->outtime !== $outtime) {
                // Times are different - UPDATE
                if (!$isDryRun) {
                    DB::table('t_att_inout')
                        ->where('att_date', $attDate)
                        ->where('machine_id', $machineId)
                        ->update([
                            'intime' => $intime,
                            'outtime' => $outtime,
                            'src' => $src,
                            'updated_at' => now()
                        ]);
                }

                $this->totalUpdated++;

                if ($isDebug) {
                    $this->info("UPDATE: Machine {$machineId}, Date {$attDate}, Time {$intime}-{$outtime} (was {$existingRecord->intime}-{$existingRecord->outtime})");
                }
            } else {
                // Times are same - no action needed
                if ($isDebug) {
                    $this->info("SKIP: Machine {$machineId}, Date {$attDate}, Time {$intime}-{$outtime} (no changes)");
                }
            }
        }
    }

    private function logFinalResults(): void
    {
        $endTime = microtime(true);
        $totalDuration = round(($endTime - $this->startTime) * 1000, 2);
        $totalDurationSeconds = round($totalDuration / 1000, 2);

        $this->info("\n=== CONSOLIDATION COMPLETED ===");
        $this->info("End Time: " . Carbon::now()->format('Y-m-d H:i:s'));
        $this->info("Total Duration: {$totalDuration}ms ({$totalDurationSeconds}s)");
        $this->info("Total Processed: {$this->totalProcessed}");
        $this->info("Records Inserted: {$this->totalInserted}");
        $this->info("Records Updated: {$this->totalUpdated}");
        $this->info("Total Errors: {$this->totalErrors}");

        if ($this->totalProcessed > 0) {
            $avgTimePerRecord = round($totalDuration / $this->totalProcessed, 2);
            $this->info("Average time per record: {$avgTimePerRecord}ms");
        }

        // Log to file for monitoring
        Log::info('Attendance data consolidation completed', [
            'total_duration_ms' => $totalDuration,
            'total_duration_seconds' => $totalDurationSeconds,
            'total_processed' => $this->totalProcessed,
            'records_inserted' => $this->totalInserted,
            'records_updated' => $this->totalUpdated,
            'total_errors' => $this->totalErrors,
            'avg_time_per_record_ms' => $this->totalProcessed > 0 ? round($totalDuration / $this->totalProcessed, 2) : 0,
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
        ]);
    }

    private function logError(\Throwable $e): void
    {
        $endTime = microtime(true);
        $totalDuration = round(($endTime - $this->startTime) * 1000, 2);

        $this->error("\n=== CONSOLIDATION FAILED ===");
        $this->error("Error: " . $e->getMessage());
        $this->error("Duration before failure: {$totalDuration}ms");
        $this->error("Processed before failure: {$this->totalProcessed}");
        $this->error("Errors before failure: {$this->totalErrors}");

        Log::error('Attendance data consolidation failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'duration_before_failure_ms' => $totalDuration,
            'processed_before_failure' => $this->totalProcessed,
            'errors_before_failure' => $this->totalErrors,
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
        ]);
    }
}
