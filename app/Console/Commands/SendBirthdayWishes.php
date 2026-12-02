<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\emp\v_emp_info;
use Illuminate\Console\Command;
use App\Mail\BirthdayWishMail;
use App\Models\BirthdayWishLog;
use App\Services\BirthdayWishFilter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBirthdayWishes extends Command
{
    protected $signature = 'birthday:wishes';
    protected $description = 'Send birthday wishes to employees whose birthday is today';

    public function handle()
    {
        $today = Carbon::today();
        $staticToEmail = 'all@galaxybd.com';
        // Hidden copy so the myportal mailbox keeps proof of every wish sent.
        $staticBccEmail = 'myportal@galaxybd.com';

        // v_emp_info has no dob — filter via emps.dob
        $birthday_employees = v_emp_info::query()
            ->join('emps', 'emps.id', '=', 'v_emp_info.id')
            ->whereMonth('emps.dob', $today->month)
            ->whereDay('emps.dob', $today->day)
            ->where('v_emp_info.emp_status', 'Active')
            ->select('v_emp_info.*')
            ->get();

        if ($birthday_employees->isEmpty()) {
            $this->info('No active employees with birthday today.');
            return 0;
        }

        // Settings > Birthday Wish Control: rules and individually excluded employees.
        $excluded = app(BirthdayWishFilter::class)->excluded($birthday_employees->pluck('id')->all());

        foreach ($birthday_employees as $employee) {
            if (isset($excluded[$employee->id])) {
                // A re-run must not overwrite the record of a wish already sent today.
                $alreadySent = BirthdayWishLog::where('emp_id', $employee->id)
                    ->whereDate('wish_date', $today->toDateString())
                    ->where('status', 'sent')->exists();
                if (! $alreadySent) {
                    $this->logWish($employee->id, $today, 'excluded', null, $excluded[$employee->id]);
                }
                $this->info("Birthday wish skipped for {$employee->full_name}: {$excluded[$employee->id]}");
                continue;
            }

            try {
                Mail::to($staticToEmail)->bcc($staticBccEmail)->send(new BirthdayWishMail($employee));
                $this->logWish($employee->id, $today, 'sent', $staticToEmail);
                $this->info("Birthday wish sent to {$employee->full_name}");
            } catch (Exception $e) {
                $this->logWish($employee->id, $today, 'failed', $staticToEmail, $e->getMessage());
                $this->error("Failed to send birthday wish to {$employee->full_name}: " . $e->getMessage());
                Log::error("Birthday wish failed for {$employee->full_name}: " . $e->getMessage());
            }
        }
        $this->info('Birthday wishes sent successfully!');
        return 0;
    }

    /**
     * Record the outcome for the dashboard. Never let a logging problem
     * stop the remaining wishes from going out.
     */
    private function logWish($empId, Carbon $date, string $status, ?string $sentTo, ?string $error = null): void
    {
        try {
            BirthdayWishLog::updateOrCreate(
                ['emp_id' => $empId, 'wish_date' => $date->toDateString()],
                ['status' => $status, 'sent_to' => $sentTo, 'error' => $error ? mb_substr($error, 0, 2000) : null]
            );
        } catch (Exception $e) {
            Log::error("Birthday wish log failed for emp {$empId}: " . $e->getMessage());
        }
    }
}
