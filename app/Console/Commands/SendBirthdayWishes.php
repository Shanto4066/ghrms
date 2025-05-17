<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\emp\v_emp_info;
use Illuminate\Console\Command;
use App\Mail\BirthdayWishMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Barryvdh\Debugbar\Facades\Debugbar;
use App\Notifications\BirthdayNotification;

class SendBirthdayWishes extends Command
{
    protected $signature = 'birthday:wishes';
    protected $description = 'Send birthday wishes to employees whose birthday is today';

    public function handle()
    {
        $today = Carbon::today();
        $staticToEmail = 'myportal@galaxybd.com';
        $staticBccEmail = 'shakaouth.hossain@galaxybd.com';

        // Get employees whose birthday is today
        $birthday_employees = v_emp_info::whereMonth('dob', $today->month)->whereDay('dob', $today->day)
            ->where('emp_status', 'Active')->get();

        Debugbar::info('Birthday employees found:', $birthday_employees->toArray());
        foreach ($birthday_employees as $employee) {
            // Send birthday wish to the employee
            try {
                Mail::to($staticToEmail)->send(new BirthdayWishMail($employee, $staticBccEmail));
                $this->info("Birthday wish sent to {$employee->full_name}");
            } catch (Exception $e) {
                $this->error("Failed to send birthday wish to {$employee->full_name}: " . $e->getMessage());
                Log::error("Birthday wish failed for {$employee->full_name}: " . $e->getMessage());
            }
        }
        $this->info('Birthday wishes sent successfully!');
    }
}
