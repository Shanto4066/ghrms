<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OptimizedAttendanceProcess extends Command
{
    protected $signature = 'attendance:optimized
        {--days=1 : Process today and previous N-1 days}
        {--chunk=0 : Employees per chunk (0 = auto-calculate based on total employees)}
        {--dry-run : Preview only}
        {--debug : Show debug information}';

    protected $description = 'Optimized attendance processing using MySQL stored procedures with race condition handling';

    private $startTime;
    private $totalProcessed = 0;
    private $totalErrors = 0;
    private $processingTimes = [];

    public function handle(): int
    {
        $this->startTime = microtime(true);
        $this->info('=== OPTIMIZED ATTENDANCE PROCESSING STARTED ===');
        $this->info('Start Time: ' . Carbon::now()->format('Y-m-d H:i:s'));

        $days = max(1, (int) $this->option('days'));
        $chunkSize = (int) $this->option('chunk');
        $isDryRun = $this->option('dry-run');
        $isDebug = $this->option('debug');

        $dates = [];
        for ($i = 0; $i < $days; $i++) {
            $dates[] = Carbon::today()->subDays($i)->toDateString();
        }

        $this->info('Processing dates: ' . implode(', ', $dates));

        // Calculate optimal chunk size if not specified
        if ($chunkSize <= 0) {
            $totalEmployees = $this->getTotalActiveEmployees();
            $chunkSize = $this->calculateOptimalChunkSize($totalEmployees);
            $this->info("Total active employees: {$totalEmployees}");
            $this->info("Auto-calculated chunk size: {$chunkSize}");
        } else {
            $this->info("Using specified chunk size: {$chunkSize}");
        }

        if ($isDryRun) {
            $this->info('DRY RUN MODE - No changes will be made');
            return 0;
        }

        // Use database-level locking to prevent race conditions
        $lockKey = 'attendance:optimized:' . md5(implode(',', $dates));
        $lockStartTime = microtime(true);

        $lockRow = DB::selectOne('SELECT GET_LOCK(?, 30) AS l', [$lockKey]);
        $gotLock = (int) ($lockRow->l ?? 0);

        $lockTime = round((microtime(true) - $lockStartTime) * 1000, 2);

        if (!$gotLock) {
            $this->warn("Failed to acquire lock after {$lockTime}ms. Another attendance process is running. Exiting.");
            return 0;
        }

        $this->info("Database lock acquired in {$lockTime}ms");

        try {
            foreach ($dates as $date) {
                $dateStartTime = microtime(true);
                $this->info("\n--- Processing date: {$date} ---");

                $result = $this->processDate($date, $chunkSize, $isDebug);

                $dateEndTime = microtime(true);
                $dateDuration = round(($dateEndTime - $dateStartTime) * 1000, 2);
                $this->processingTimes[$date] = $dateDuration;

                $this->info("Date {$date} completed in {$dateDuration}ms");
                $this->info("Processed: {$result['processed']}, Errors: {$result['errors']}");

                $this->totalProcessed += $result['processed'];
                $this->totalErrors += $result['errors'];
            }

            $this->logFinalResults();

        } catch (\Throwable $e) {
            $this->logError($e);
            return 1;
        } finally {
            $this->releaseLock($lockKey);
        }

        return 0;
    }

    private function processDate(string $date, int $chunkSize, bool $isDebug): array
    {
        $processed = 0;
        $errors = 0;

        // Get total active employees for this date
        $countStartTime = microtime(true);
        $totalEmployees = DB::table('emps')
            ->where('status', 'Active')
            ->count();
        $countTime = round((microtime(true) - $countStartTime) * 1000, 2);

        $this->info("Total active employees: {$totalEmployees} (counted in {$countTime}ms)");

        // Process in chunks to avoid memory issues
        $offset = 0;
        $chunkNumber = 1;

        while ($offset < $totalEmployees) {
            $chunkStartTime = microtime(true);

            try {
                $result = $this->processChunk($date, $offset, $chunkSize, $isDebug);
                $processed += $result['processed'];
                $errors += $result['errors'];

                $chunkEndTime = microtime(true);
                $chunkDuration = round(($chunkEndTime - $chunkStartTime) * 1000, 2);

                if ($isDebug || $chunkDuration > 5000) { // Log if debug or chunk takes > 5 seconds
                    $this->info("Chunk {$chunkNumber}: {$result['processed']} processed, {$result['errors']} errors in {$chunkDuration}ms");
                }

                $offset += $chunkSize;
                $chunkNumber++;

            } catch (\Throwable $e) {
                $errors++;
                $chunkEndTime = microtime(true);
                $chunkDuration = round(($chunkEndTime - $chunkStartTime) * 1000, 2);

                Log::error('Chunk processing failed', [
                    'date' => $date,
                    'chunk' => $chunkNumber,
                    'offset' => $offset,
                    'duration_ms' => $chunkDuration,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $this->error("Chunk {$chunkNumber} error after {$chunkDuration}ms: " . $e->getMessage());
            }
        }

        return ['processed' => $processed, 'errors' => $errors];
    }

    private function processChunk(string $date, int $offset, int $chunkSize, bool $isDebug): array
    {
        $processed = 0;
        $errors = 0;

        // Get employee chunk with all required data
        $empQueryStart = microtime(true);
        $employees = DB::table('emps as e')
            ->join('add_shifts as s', 's.id', '=', 'e.shift_id')
            ->where('e.status', 'Active')
            ->select([
                'e.id as emp_mid',
                'e.machine_id',
                'e.company_type',
                'e.company_id',
                'e.shift_id',
                's.in_time_grace_period',
                's.in_Time as shift_in_time'
            ])
            ->offset($offset)
            ->limit($chunkSize)
            ->get();
        $empQueryTime = round((microtime(true) - $empQueryStart) * 1000, 2);

        if ($employees->isEmpty()) {
            return ['processed' => 0, 'errors' => 0];
        }

        $machineIds = $employees->pluck('machine_id')->filter()->values()->all();
        $empIds = $employees->pluck('emp_mid')->values()->all();

        // Get attendance data for this chunk
        $dataQueryStart = microtime(true);
        $attendanceData = $this->getAttendanceData($date, $machineIds, $empIds);
        $dataQueryTime = round((microtime(true) - $dataQueryStart) * 1000, 2);

        // Get existing status log data
        $statusQueryStart = microtime(true);
        $existingStatus = $this->getExistingStatus($date, $machineIds);
        $statusQueryTime = round((microtime(true) - $statusQueryStart) * 1000, 2);

        if ($isDebug) {
            $this->info("Data queries - Employees: {$empQueryTime}ms, Attendance: {$dataQueryTime}ms, Status: {$statusQueryTime}ms");
        }

        // Process each employee
        $processStart = microtime(true);
        foreach ($employees as $emp) {
            try {
                $this->processEmployee($emp, $date, $attendanceData, $existingStatus, $isDebug);
                $processed++;
            } catch (\Throwable $e) {
                $errors++;
                Log::error('Employee processing failed', [
                    'emp_mid' => $emp->emp_mid,
                    'machine_id' => $emp->machine_id,
                    'date' => $date,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
        $processTime = round((microtime(true) - $processStart) * 1000, 2);

        if ($isDebug) {
            $this->info("Employee processing: {$processTime}ms for " . $employees->count() . " employees");
        }

        return ['processed' => $processed, 'errors' => $errors];
    }

    private function getAttendanceData(string $date, array $machineIds, array $empIds): array
    {
        // Get attendance in/out data
        $inouts = DB::table('t_att_inout')
            ->whereDate('att_date', $date)
            ->whereIn('machine_id', $machineIds)
            ->get()
            ->keyBy('machine_id');

        // Get leave data
        $leaves = DB::table('leaves as l')
            ->join('leave_types as lt', 'lt.id', '=', 'l.leave_type_id')
            ->select('l.emp_mid', 'lt.leave_name')
            ->whereDate('l.from_date', '<=', $date)
            ->whereDate('l.to_date', '>=', $date)
            ->whereIn('l.emp_mid', $empIds)
            ->whereIn('l.status', [1, 2, 3, 4, 7, 8]) // Approved statuses
            ->orderBy('l.created_at', 'desc')
            ->get()
            ->unique('emp_mid')
            ->pluck('leave_name', 'emp_mid')
            ->all();

        // Get in-lieu data
        $inLieu = DB::table('leave_inlieu')
            ->whereDate('leave_date', $date)
            ->whereIn('emp_mid', $empIds)
            ->pluck('emp_mid')
            ->all();

        // Get duty travel data
        $dutyTravel = DB::table('leave_duty_travel')
            ->whereDate('from_date', '<=', $date)
            ->whereDate('to_date', '>=', $date)
            ->whereIn('emp_mid', $empIds)
            ->pluck('emp_mid')
            ->all();

        return [
            'inouts' => $inouts,
            'leaves' => $leaves,
            'in_lieu' => $inLieu,
            'duty_travel' => $dutyTravel
        ];
    }

    private function getExistingStatus(string $date, array $machineIds): array
    {
        return DB::table('t_att_status_log')
            ->whereDate('att_date', $date)
            ->whereIn('machine_id', $machineIds)
            ->get()
            ->keyBy('machine_id')
            ->toArray();
    }

    private function processEmployee($emp, string $date, array $attendanceData, array $existingStatus, bool $isDebug): void
    {
        $attDate = Carbon::parse($date);

        // Check if it's a holiday
        $isHoliday = DB::table('holidays')->whereDate('date', $attDate)->exists();

        // Check if it's a weekend
        $weekday = strtoupper($attDate->englishDayOfWeek);
        $isWeekend = DB::table('weekends')
            ->where('status', 1)
            ->where('company_type', $emp->company_type)
            ->where('company_id', $emp->company_id)
            ->whereRaw('UPPER(weekend_name) = ?', [$weekday])
            ->exists();

        // Get attendance data
        $inout = $attendanceData['inouts'][$emp->machine_id] ?? null;
        $actualIntime = $inout && $inout->intime ? substr((string) $inout->intime, 0, 5) : null;
        $actualOuttime = $inout && $inout->outtime ? substr((string) $inout->outtime, 0, 5) : null;
        $src = $inout->src ?? null;

        // Calculate grace time threshold using shift data (like stored procedure)
        $graceThreshold = $this->calculateGraceThreshold($emp->in_time_grace_period, $emp->shift_in_time);

        // Determine status using the same logic as MySQL function
        $status = $this->getAttendanceStatus(
            $attDate,
            $actualIntime,
            $graceThreshold,
            $emp->company_type,
            $emp->company_id,
            $emp->emp_mid,
            $attendanceData['leaves'][$emp->emp_mid] ?? null,
            in_array($emp->emp_mid, $attendanceData['in_lieu']),
            in_array($emp->emp_mid, $attendanceData['duty_travel']),
            $isHoliday,
            $isWeekend
        );

        // Calculate working hours
        $workingHour = null;
        if ($actualIntime && $actualOuttime) {
            $workingHour = $this->calculateWorkingHours($actualIntime, $actualOuttime);
        }

        // Get existing status
        $existing = $existingStatus[$emp->machine_id] ?? null;
        $oldStatus = $existing->status ?? null;
        $attLogId = $existing->id ?? null;

        // Apply status transition logic
        $finalStatus = $this->applyStatusTransitionLogic($status, $oldStatus, $actualIntime, $actualOuttime, $workingHour, $src, $attLogId);

        // Prepare data for upsert
        $upsertData = [
            'att_date' => $attDate->toDateString(),
            'machine_id' => $emp->machine_id,
            'emp_mid' => $emp->emp_mid,
            'shift_id' => $emp->shift_id,
            'src' => $src,
            'intime' => $actualIntime,
            'outtime' => $actualOuttime,
            'working_hour' => $workingHour,
            'status' => $finalStatus,
        ];

        // Handle existing record updates
        if ($existing) {
            $upsertData = $this->handleExistingRecord($upsertData, $existing, $status, $oldStatus);
        }

        // Use atomic upsert to prevent race conditions
        DB::table('t_att_status_log')->upsert(
            [$upsertData],
            ['att_date', 'machine_id'],
            ['intime', 'outtime', 'working_hour', 'status', 'emp_mid', 'src', 'shift_id']
        );

        if ($isDebug && $finalStatus === 'Processing..') {
            $this->warn("Processing.. status for emp {$emp->emp_mid}: old='{$oldStatus}', new='{$status}'");
        }
    }

    private function getAttendanceStatus(
        Carbon $attDate,
        ?string $actualIntime,
        ?string $graceThreshold,
        string $companyType,
        int $companyId,
        int $empMid,
        ?string $leaveTypeName,
        bool $hasInLieu,
        bool $hasDutyTravel,
        bool $isHoliday,
        bool $isWeekend
    ): string {
        // If no check-in time
        if (!$actualIntime) {
            if ($leaveTypeName) {
                return $leaveTypeName;
            }
            if ($hasInLieu) {
                return 'In Lieu';
            }
            if ($hasDutyTravel) {
                return 'Duty Travel';
            }
            if ($isHoliday) {
                return 'Holiday';
            }
            if ($isWeekend) {
                return 'Weekend';
            }
            return 'Absent';
        }

        // If there is check-in time
        if ($isHoliday || $isWeekend) {
            return 'Present';
        }

        // Check if within grace period
        if ($graceThreshold && $actualIntime <= $graceThreshold) {
            return 'Present';
        }

        return 'Late';
    }

    private function calculateGraceThreshold($gracePeriod, $shiftInTime = null): ?string
    {
        if (!$gracePeriod) {
            return null;
        }

        // If gracePeriod is a time string (e.g., '10:15:00'), use it directly
        if (is_string($gracePeriod) && strpos($gracePeriod, ':') !== false) {
            try {
                $graceTime = Carbon::createFromFormat('H:i:s', $gracePeriod);
                return $graceTime->format('H:i');
            } catch (\Throwable $e) {
                try {
                    $graceTime = Carbon::createFromFormat('H:i', $gracePeriod);
                    return $graceTime->format('H:i');
                } catch (\Throwable $e2) {
                    return null;
                }
            }
        }

        // If gracePeriod is minutes (integer), calculate from shift time
        $graceMinutes = (int) $gracePeriod;
        if ($graceMinutes <= 0) {
            return null;
        }

        // Use shift time as base (like stored procedure does)
        if ($shiftInTime) {
            try {
                $baseTime = Carbon::createFromFormat('H:i:s', $shiftInTime);
            } catch (\Throwable $e) {
                try {
                    $baseTime = Carbon::createFromFormat('H:i', $shiftInTime);
                } catch (\Throwable $e2) {
                    // If shift time is invalid, return null (no grace period)
                    return null;
                }
            }
        } else {
            // If no shift time, return null (no grace period)
            return null;
        }

        $threshold = $baseTime->copy()->addMinutes($graceMinutes);
        return $threshold->format('H:i');
    }

    private function calculateWorkingHours(string $intime, string $outtime): ?string
    {
        try {
            $in = Carbon::createFromFormat('H:i', substr($intime, 0, 5));
            $out = Carbon::createFromFormat('H:i', substr($outtime, 0, 5));

            if ($out->lessThan($in)) {
                return null;
            }

            $minutes = $in->diffInMinutes($out);
            $hours = intdiv($minutes, 60);
            $mins = $minutes % 60;

            return sprintf('%02d:%02d', $hours, $mins);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function applyStatusTransitionLogic(
        string $newStatus,
        ?string $oldStatus,
        ?string $intime,
        ?string $outtime,
        ?string $workingHour,
        ?string $src,
        ?int $attLogId = null
    ): string {
        // Apply the same logic as the stored procedure
        if ($newStatus === 'Holiday') {
            return 'Holiday';
        }

        if ($newStatus === 'Weekend') {
            return 'Weekend';
        }

        if ($newStatus === 'Present') {
            return 'Present';
        }

        if ($newStatus === 'Late' && in_array($oldStatus, ['Late','Late Applied', 'Late Approved'], true)) {
            // If already has approval status, check for higher priority
            if ($attLogId && in_array($oldStatus, ['Late Applied', 'Late Approved'], true)) {
                $correctStatus = $this->getCorrectLateStatus($attLogId);
                return $correctStatus;
            }
            return $oldStatus;
        }

        if ($oldStatus === 'Weekend' && in_array($newStatus, ['Present', 'Late', 'Absent'], true)) {
            return $newStatus;
        }

        if ($oldStatus === 'Holiday' && in_array($newStatus, ['Present', 'Late', 'Absent'], true)) {
            return $newStatus;
        }

        if ($newStatus === $oldStatus) {
            return $newStatus;
        }

        if ($oldStatus === 'Absent' && in_array($newStatus, [
            'Leave', 'Annual Leave', 'Casual Leave', 'Sick Leave',
            'Maternity Leave', 'Paternity Leave', 'Duty Travel', 'In Lieu'
        ], true)) {
            return $newStatus;
        }

        if ($oldStatus === 'Processing..' && in_array($newStatus, [
            'Leave', 'Annual Leave', 'Casual Leave', 'Sick Leave',
            'Maternity Leave', 'Paternity Leave', 'Duty Travel', 'In Lieu',
            'Late', 'Present', 'Absent'
        ], true)) {
            return $newStatus;
        }

        // If none of the above conditions match, return Processing..
        return 'Processing..';
    }

    private function getCorrectLateStatus(int $attLogId): string
    {
        // Get all approval statuses for this attendance log
        $approvalStatuses = DB::table('late_approval_logs')
            ->where('att_log_mid', $attLogId)
            ->pluck('status')
            ->toArray();

        // Priority order: Late Approved > Late Applied > Late
        if (in_array('Late Approved', $approvalStatuses)) {
            return 'Late Approved';
        }

        if (in_array('Late Applied', $approvalStatuses)) {
            return 'Late Applied';
        }

        return 'Late';
    }

    private function handleExistingRecord(array $upsertData, $existing, string $newStatus, ?string $oldStatus): array
    {
        // Preserve existing data when appropriate
        if ($newStatus === 'Holiday' || $newStatus === 'Weekend') {
            $upsertData['intime'] = $existing->intime ?? $upsertData['intime'];
            $upsertData['outtime'] = $existing->outtime ?? $upsertData['outtime'];
            $upsertData['working_hour'] = $existing->working_hour ?? $upsertData['working_hour'];
        }

        if ($newStatus === 'Late' && in_array($oldStatus, ['Late Applied', 'Late Approved'], true)) {
            $upsertData['intime'] = $existing->intime;
        }

        if ($newStatus === $oldStatus) {
            $upsertData['intime'] = $existing->intime;
        }

        return $upsertData;
    }

    private function releaseLock(string $lockKey): void
    {
        try {
            $releaseStart = microtime(true);
            DB::select('SELECT RELEASE_LOCK(?) AS r', [$lockKey]);
            $releaseTime = round((microtime(true) - $releaseStart) * 1000, 2);
            $this->info("Database lock released in {$releaseTime}ms");
        } catch (\Throwable $e) {
            Log::warning('Failed to release lock', [
                'error' => $e->getMessage(),
                'lock_key' => $lockKey
            ]);
        }
    }

    private function logFinalResults(): void
    {
        $endTime = microtime(true);
        $totalDuration = round(($endTime - $this->startTime) * 1000, 2);
        $totalDurationSeconds = round($totalDuration / 1000, 2);

        $this->info("\n=== PROCESSING COMPLETED ===");
        $this->info("End Time: " . Carbon::now()->format('Y-m-d H:i:s'));
        $this->info("Total Duration: {$totalDuration}ms ({$totalDurationSeconds}s)");
        $this->info("Total Processed: {$this->totalProcessed}");
        $this->info("Total Errors: {$this->totalErrors}");

        if ($this->totalProcessed > 0) {
            $avgTimePerEmployee = round($totalDuration / $this->totalProcessed, 2);
            $this->info("Average time per employee: {$avgTimePerEmployee}ms");
        }

        // Log per-date timing
        $this->info("\nPer-date timing:");
        foreach ($this->processingTimes as $date => $duration) {
            $this->info("  {$date}: {$duration}ms");
        }

        // Log to file for monitoring
        Log::info('Attendance processing completed', [
            'total_duration_ms' => $totalDuration,
            'total_duration_seconds' => $totalDurationSeconds,
            'total_processed' => $this->totalProcessed,
            'total_errors' => $this->totalErrors,
            'avg_time_per_employee_ms' => $this->totalProcessed > 0 ? round($totalDuration / $this->totalProcessed, 2) : 0,
            'per_date_timing' => $this->processingTimes,
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
        ]);
    }

    private function logError(\Throwable $e): void
    {
        $endTime = microtime(true);
        $totalDuration = round(($endTime - $this->startTime) * 1000, 2);

        $this->error("\n=== PROCESSING FAILED ===");
        $this->error("Error: " . $e->getMessage());
        $this->error("Duration before failure: {$totalDuration}ms");
        $this->error("Processed before failure: {$this->totalProcessed}");
        $this->error("Errors before failure: {$this->totalErrors}");

        Log::error('Attendance processing failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'duration_before_failure_ms' => $totalDuration,
            'processed_before_failure' => $this->totalProcessed,
            'errors_before_failure' => $this->totalErrors,
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
        ]);
    }

    private function getTotalActiveEmployees(): int
    {
        return DB::table('emps')
            ->where('status', 'Active')
            ->count();
    }

    private function calculateOptimalChunkSize(int $totalEmployees): int
    {
        // Memory considerations
        $availableMemory = $this->getAvailableMemory();
        $memoryPerEmployee = 0.5; // MB per employee (estimated)

        // Calculate memory-based chunk size
        $memoryBasedChunk = max(100, (int) ($availableMemory / $memoryPerEmployee));

        // Performance considerations
        $performanceBasedChunk = $this->getPerformanceBasedChunkSize($totalEmployees);

        // Database connection considerations
        $dbBasedChunk = min(2000, max(500, $totalEmployees / 4));

        // Use the most conservative (smallest) chunk size
        $optimalChunk = min($memoryBasedChunk, $performanceBasedChunk, $dbBasedChunk);

        // Ensure minimum and maximum bounds
        $optimalChunk = max(100, min(2000, $optimalChunk));

        // For very large datasets, use smaller chunks
        if ($totalEmployees > 5000) {
            $optimalChunk = min($optimalChunk, 500);
        }

        return $optimalChunk;
    }

    private function getAvailableMemory(): float
    {
        $memoryLimit = ini_get('memory_limit');
        $memoryUsed = memory_get_usage(true);

        if ($memoryLimit === '-1') {
            // No memory limit
            return 512; // Default 512MB
        }

        $memoryLimitBytes = $this->convertToBytes($memoryLimit);
        $availableMemory = ($memoryLimitBytes - $memoryUsed) / 1024 / 1024; // Convert to MB

        // Use 70% of available memory for safety
        return $availableMemory * 0.7;
    }

    private function convertToBytes(string $memoryLimit): int
    {
        $memoryLimit = trim($memoryLimit);
        $last = strtolower($memoryLimit[strlen($memoryLimit) - 1]);
        $memoryLimit = (int) $memoryLimit;

        switch ($last) {
            case 'g':
                $memoryLimit *= 1024;
            case 'm':
                $memoryLimit *= 1024;
            case 'k':
                $memoryLimit *= 1024;
        }

        return $memoryLimit;
    }

    private function getPerformanceBasedChunkSize(int $totalEmployees): int
    {
        // Performance-based chunk sizing based on total employees
        if ($totalEmployees <= 100) {
            return $totalEmployees; // Process all at once for small datasets
        } elseif ($totalEmployees <= 500) {
            return 250;
        } elseif ($totalEmployees <= 1000) {
            return 500;
        } elseif ($totalEmployees <= 2000) {
            return 750;
        } elseif ($totalEmployees <= 5000) {
            return 1000;
        } else {
            return 1500; // For very large datasets
        }
    }
}
