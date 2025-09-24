<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class CleanupLogs extends Command
{
    protected $signature = 'logs:cleanup
        {--days=30 : Keep logs for this many days}
        {--dry-run : Preview what would be deleted}';

    protected $description = 'Clean up old log files to save disk space';

    public function handle(): int
    {
        $days = max(7, (int) $this->option('days'));
        $isDryRun = $this->option('dry-run');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("Cleaning up logs older than {$days} days (before {$cutoffDate->format('Y-m-d H:i:s')})");

        // Get all log files in the logs directory
        $logDirectory = storage_path('logs');
        $logFiles = [];
        
        if (File::exists($logDirectory)) {
            $files = File::files($logDirectory);
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'log') {
                    $logFiles[] = $file->getPathname();
                }
            }
        }
        
        // Also check for specific important log files
        $specificLogs = [
            storage_path('logs/attendance-processing.log'),
            storage_path('logs/laravel.log'),
            storage_path('logs/scheduler.log'),
            storage_path('logs/worker.log'),
        ];
        
        foreach ($specificLogs as $log) {
            if (File::exists($log) && !in_array($log, $logFiles)) {
                $logFiles[] = $log;
            }
        }

        $deletedCount = 0;
        $deletedSize = 0;

        foreach ($logFiles as $logFile) {
            if (File::exists($logFile)) {
                $fileTime = Carbon::createFromTimestamp(File::lastModified($logFile));

                if ($fileTime->lt($cutoffDate)) {
                    $fileSize = File::size($logFile);

                    if ($isDryRun) {
                        $this->info("Would delete: {$logFile} (Size: " . $this->formatBytes($fileSize) . ", Modified: {$fileTime->format('Y-m-d H:i:s')})");
                    } else {
                        File::delete($logFile);
                        $this->info("Deleted: {$logFile} (Size: " . $this->formatBytes($fileSize) . ")");
                        $deletedCount++;
                        $deletedSize += $fileSize;
                    }
                } else {
                    $this->info("Keeping: {$logFile} (Modified: {$fileTime->format('Y-m-d H:i:s')})");
                }
            }
        }

        if ($isDryRun) {
            $this->info("DRY RUN - No files were actually deleted");
        } else {
            $this->info("Cleanup complete. Deleted {$deletedCount} files, freed " . $this->formatBytes($deletedSize));
        }

        return 0;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
