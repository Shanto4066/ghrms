<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\emp\v_emp_info;
use Illuminate\Console\Command;
use App\Mail\BirthdayWishMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBirthdayWishes extends Command
{
    protected $signature = 'birthday:wishes';
    protected $description = 'Send birthday wishes to employees whose birthday is today';

    public function handle()
    {
        $today = Carbon::today();
        $staticToEmail = 'myportal@galaxybd.com';
        // $staticBccEmail = 'shakaouth.hossain@galaxybd.com';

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

        foreach ($birthday_employees as $employee) {
            try {
                Mail::to($staticToEmail)->send(new BirthdayWishMail($employee));
                $this->info("Birthday wish sent to {$employee->full_name}");
            } catch (Exception $e) {
                $this->error("Failed to send birthday wish to {$employee->full_name}: " . $e->getMessage());
                Log::error("Birthday wish failed for {$employee->full_name}: " . $e->getMessage());
            }
        }
        $this->info('Birthday wishes sent successfully!');
        return 0;
    }
}
