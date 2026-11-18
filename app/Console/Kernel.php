<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\ConsolidateAttendanceData::class,
        \App\Console\Commands\OptimizedAttendanceProcess::class,
        \App\Console\Commands\UpdateLateStatus::class,
        \App\Console\Commands\UpdateAbsentToLeaveType::class,
        \App\Console\Commands\CleanupLogs::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();

        // Run birthday wishes check daily at 01:00 AM
        $schedule->command('birthday:wishes')->dailyAt('01:00');

        // Consolidate raw attendance data every 5 minutes (runs first)
        $schedule->command('attendance:consolidate --days=15')
            ->everyFiveMinutes()
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/attendance-consolidation.log'));

        // Run optimized attendance processing every 5 minutes (runs after consolidation)
        $schedule->command('attendance:optimized --days=15')
            ->everyFiveMinutes()
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/attendance-processing.log'));

        // Run late status update daily at 11:00 PM
        $schedule->command('attendance:update-late-status')->dailyAt('23:00');

        // Apply scheduled employee transfers whose portal apply date has arrived
        $schedule->command('transfer:apply-scheduled')
            ->dailyAt('00:05')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/transfer-apply.log'));

        // Optional: Run a cleanup command to remove old log files
        $schedule->command('logs:cleanup --days=30')->dailyAt('02:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
