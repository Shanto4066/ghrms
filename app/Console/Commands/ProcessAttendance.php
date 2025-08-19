<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessAttendance extends Command
{
    protected $signature = 'attendance:process
        {--days=1 : Process today and previous N-1 days}
        {--chunk=500 : Employees per chunk}
        {--dry-run : Preview only}';

    protected $description = 'Efficient attendance processing in PHP (replaces stored procedure) including get_att_status logic';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $chunkSize = max(50, (int) $this->option('chunk'));

        $dates = [];
        for ($i = 0; $i < $days; $i++) {
            $dates[] = Carbon::today()->subDays($i)->toDateString();
        }

        $this->info('Processing dates: ' . implode(', ', $dates));
        if ($this->option('dry-run')) {
            return 0;
        }

        $lockKey = 'attendance:process-php';
        $lockRow = DB::selectOne('SELECT GET_LOCK(?, 0) AS l', [$lockKey]);
        $gotLock = (int) ($lockRow->l ?? 0);
        if (!$gotLock) {
            $this->warn('Another attendance process is running. Exiting.');
            return 0;
        }

        try {
            foreach ($dates as $date) {
                $this->processOneDate($date, $chunkSize);
            }
        } catch (\Throwable $e) {
            Log::error('attendance:process failed', ['error' => $e->getMessage()]);
            $this->error($e->getMessage());
            return 1;
        } finally {
            try {
                DB::select('SELECT RELEASE_LOCK(?) AS r', [$lockKey]);
            } catch (\Throwable $e) {
                // ignore
            }
        }

        $this->info('Attendance processing complete.');
        return 0;
    }

    private function processOneDate(string $date, int $chunkSize): void
    {
        $attDate = Carbon::parse($date);

        $isHoliday = DB::table('holidays')->whereDate('date', $attDate)->exists();

        $weekday = strtoupper($attDate->englishDayOfWeek);
        $weekendCompanies = DB::table('weekends')
            ->select('company_type', 'company_id')
            ->where('status', 1)
            ->whereRaw('UPPER(weekend_name) = ?', [$weekday])
            ->get()
            ->map(fn ($r) => ($r->company_type ?? '') . ':' . ($r->company_id ?? 0))
            ->toArray();
        $weekendCompanySet = array_flip($weekendCompanies);

        $leaves = DB::table('leaves as l')
            ->join('leave_types as lt', 'lt.id', '=', 'l.leave_type_id')
            ->select('l.emp_mid', 'lt.leave_name')
            ->whereDate('l.from_date', '<=', $attDate)
            ->whereDate('l.to_date', '>=', $attDate)
            ->whereIn('l.status', [1, 2, 3, 4, 7, 8])
            ->orderBy('l.created_at', 'desc')
            ->get()
            ->unique('emp_mid')
            ->pluck('leave_name', 'emp_mid')
            ->all();

        DB::table('emps as e')
            ->join('add_shifts as s', 's.id', '=', 'e.shift_id')
            ->where('e.status', 'Active')
            ->orderBy('e.id')
            ->select([
                'e.id as emp_mid',
                'e.machine_id',
                'e.company_type',
                'e.company_id',
                'e.shift_id',
                DB::raw('s.in_Time as shift_in_time'),
                's.in_time_grace_period',
            ])
            ->chunk($chunkSize, function ($rows) use ($attDate, $isHoliday, $weekendCompanySet, $leaves) {
                if ($rows->isEmpty()) {
                    return;
                }

                $machineIds = $rows->pluck('machine_id')->filter()->all();

                $inouts = DB::table('t_att_inout')
                    ->whereDate('att_date', $attDate)
                    ->when(!empty($machineIds), fn ($q) => $q->whereIn('machine_id', $machineIds))
                    ->get()
                    ->keyBy('machine_id');

                $existing = DB::table('t_att_status_log')
                    ->whereDate('att_date', $attDate)
                    ->when(!empty($machineIds), fn ($q) => $q->whereIn('machine_id', $machineIds))
                    ->get()
                    ->keyBy('machine_id');

                $upserts = [];

                foreach ($rows as $r) {
                    $companyKey = ($r->company_type ?? '') . ':' . ($r->company_id ?? 0);
                    $hasWeekend = isset($weekendCompanySet[$companyKey]);

                    $io = $inouts[$r->machine_id] ?? null;
                    $actualIntime = $io && $io->intime ? substr((string) $io->intime, 0, 5) : null;
                    $actualOuttime = $io && $io->outtime ? substr((string) $io->outtime, 0, 5) : null;
                    $src = $io->src ?? null;

                    $graceThreshold = $this->computeGraceThreshold($r->shift_in_time, (int) $r->in_time_grace_period);
                    $leaveTypeName = $leaves[$r->emp_mid] ?? null;

                    $pStatus = $this->getAttStatus(
                        $attDate,
                        $actualIntime,
                        $graceThreshold,
                        (string) $r->company_type,
                        (int) $r->company_id,
                        (int) $r->emp_mid,
                        $leaveTypeName,
                        (bool) $isHoliday,
                        (bool) $hasWeekend
                    );

                    $old = $existing[$r->machine_id] ?? null;
                    $oldStatus = $old->status ?? null;

                    $workingHour = null;
                    if ($actualIntime && $actualOuttime) {
                        $workingHour = $this->diffHm($actualIntime, $actualOuttime);
                    }

                    $final = [
                        'att_date' => $attDate->toDateString(),
                        'machine_id' => $r->machine_id,
                        'emp_mid' => $r->emp_mid,
                        'shift_id' => $r->shift_id,
                        'src' => $src,
                        'intime' => $actualIntime,
                        'outtime' => $actualOuttime,
                        'working_hour' => $workingHour,
                        'status' => $pStatus,
                    ];

                    if ($old) {
                        if ($pStatus === 'Holiday') {
                            $final['status'] = 'Holiday';
                            $final['intime'] = $old->intime ?? $final['intime'];
                            $final['outtime'] = $old->outtime ?? $final['outtime'];
                            $final['working_hour'] = $old->working_hour ?? $final['working_hour'];
                        } elseif ($pStatus === 'Weekend') {
                            $final['status'] = 'Weekend';
                            $final['intime'] = $old->intime ?? $final['intime'];
                            $final['outtime'] = $old->outtime ?? $final['outtime'];
                            $final['working_hour'] = $old->working_hour ?? $final['working_hour'];
                        } elseif ($pStatus === 'Present') {
                            // keep full update
                        } elseif ($pStatus === 'Late' && in_array($oldStatus, ['Late Applied', 'Late Approved'], true)) {
                            $final['intime'] = $old->intime;
                        } elseif ($oldStatus === 'Weekend' && in_array($pStatus, ['Late', 'Present', 'Absent'], true)) {
                            // keep full update
                        } elseif ($oldStatus === 'Holiday' && in_array($pStatus, ['Late', 'Present', 'Absent'], true)) {
                            // keep full update
                        } elseif ($pStatus === $oldStatus) {
                            $final['intime'] = $old->intime;
                        } elseif ($oldStatus === 'Absent' && $leaveTypeName && in_array($leaveTypeName, ['Leave', 'Annual Leave', 'Casual Leave', 'Sick Leave', 'Maternity Leave', 'Paternity Leave'], true)) {
                            $final['status'] = $leaveTypeName;
                        } elseif ($oldStatus === 'Processing..' && in_array($pStatus, ['Late', 'Present', 'Absent', 'Leave'], true)) {
                            // keep full update
                        } else {
                            $final['status'] = 'Processing..';
                            $final['intime'] = $old->intime ?? $final['intime'];
                            $final['outtime'] = $old->outtime ?? $final['outtime'];
                            $final['working_hour'] = $old->working_hour ?? $final['working_hour'];
                        }
                    }

                    $upserts[] = $final;
                }

                if (!empty($upserts)) {
                    DB::table('t_att_status_log')->upsert(
                        $upserts,
                        ['att_date', 'machine_id'],
                        ['intime', 'outtime', 'working_hour', 'status', 'emp_mid', 'src', 'shift_id']
                    );
                }
            });
    }

    private function getAttStatus(
        Carbon $attDate,
        ?string $actualIntime,
        ?string $graceTimeThreshold,
        string $comType,
        int $comID,
        int $empMid,
        ?string $leaveTypeName,
        bool $isHoliday,
        bool $hasWeekend
    ): string {
        if (!$actualIntime) {
            if ($leaveTypeName) {
                return $leaveTypeName;
            }
            if ($isHoliday) {
                return 'Holiday';
            }
            if ($hasWeekend) {
                return 'Weekend';
            }
            return 'Absent';
        }

        if ($graceTimeThreshold) {
            return ($actualIntime <= $graceTimeThreshold) ? 'Present' : 'Late';
        }

        return 'Present';
    }

    private function computeGraceThreshold(?string $shiftInTime, int $graceMinutes): ?string
    {
        if (!$shiftInTime) {
            return null;
        }
        try {
            $base = Carbon::createFromFormat('H:i:s', $shiftInTime);
        } catch (\Throwable $e) {
            try {
                $base = Carbon::createFromFormat('H:i', $shiftInTime);
            } catch (\Throwable $e2) {
                return null;
            }
        }
        $threshold = $base->copy()->addMinutes($graceMinutes);
        return $threshold->format('H:i');
    }

    private function diffHm(string $in, string $out): ?string
    {
        try {
            $a = Carbon::createFromFormat('H:i', substr($in, 0, 5));
            $b = Carbon::createFromFormat('H:i', substr($out, 0, 5));
            if ($b->lessThan($a)) {
                return null;
            }
            $mins = $a->diffInMinutes($b);
            $h = intdiv($mins, 60);
            $m = $mins % 60;
            return sprintf('%02d:%02d', $h, $m);
        } catch (\Throwable $e) {
            return null;
        }
    }
}


//php artisan attendance:process --days=3 for 2days
