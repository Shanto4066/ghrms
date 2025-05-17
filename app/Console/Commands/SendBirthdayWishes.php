<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\emp\v_emp_info;
use Illuminate\Console\Command;
use App\Notifications\BirthdayWish;
use Illuminate\Support\Facades\Log;
use Barryvdh\Debugbar\Facades\Debugbar;
use App\Notifications\BirthdayNotification;

class SendBirthdayWishes extends Command
{
    protected $signature = 'birthday:wishes';
    protected $description = 'Send birthday wishes to employees whose birthday is today';

    public function handle()
    {
        $today = Carbon::today();

        // Get employees whose birthday is today
        $birthday_employees = v_emp_info::whereMonth('dob', $today->month)->whereDay('dob', $today->day)
        ->where('emp_status', 'Active')->where('office_email', '!=', null)->where('office_email', '!=', '')->get();


        foreach ($birthday_employees as $employee) {

            // Send birthday wish to the employee
            if ($employee->office_email) {
                try {
                    $employee->notify(new BirthdayWish($employee));
                    $this->info("Birthday wish sent to {$employee->full_name}");
                } catch (Exception $e) {
                    $this->error("Failed to send birthday wish to {$employee->full_name}: " . $e->getMessage());
                    Log::error("Birthday wish failed for {$employee->full_name}: " . $e->getMessage());
                }
            }

            // Get colleagues from the same company
            $colleagues = v_emp_info::where('company', $employee->company)
                ->where('id', '!=', $employee->id)
                ->where('emp_status', 'Active')
                ->whereNotNull('office_email')
                ->where('office_email', '!=', '')
                ->get();

            // Send notifications to colleagues
            foreach ($colleagues as $colleague) {
                try {

                    $colleague->notify(new BirthdayNotification($employee, $colleague));
                } catch (Exception $e) {
                    Debugbar::error('Failed to send notification:', [
                        'colleague' => $colleague->full_name,
                        'error' => $e->getMessage()
                    ]);
                    $this->error("Failed to send notification to {$colleague->full_name}: " . $e->getMessage());
                    Log::error("Birthday notification failed for {$colleague->full_name}: " . $e->getMessage());
                }
            }

        }
        $this->info('Birthday wishes and notifications sent successfully!');
    }
}
