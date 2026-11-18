<?php

namespace App\Console\Commands;

use App\Models\Transfer\EmpTransfer;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApplyScheduledTransfers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transfer:apply-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Apply scheduled employee transfers whose "Apply in portal on" date has arrived';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Oldest first, so multiple transfers for the same employee apply in order.
        $transfers = EmpTransfer::where('status', 'Scheduled')
            ->whereDate('action_date', '<=', Carbon::today())
            ->orderBy('action_date')
            ->orderBy('id')
            ->get();

        if ($transfers->isEmpty()) {
            $this->info('No scheduled transfers due.');
            return Command::SUCCESS;
        }

        $applied = 0;
        $failed  = 0;

        foreach ($transfers as $transfer) {
            // One transaction per transfer: a single failure must not block the rest.
            try {
                DB::transaction(function () use ($transfer) {
                    $transfer->apply();
                });
                $applied++;
                $this->info("Applied transfer #{$transfer->id} (emp_id {$transfer->emp_id}).");
            } catch (\Throwable $e) {
                $failed++;
                $msg = "Failed to apply transfer #{$transfer->id} (emp_id {$transfer->emp_id}): " . $e->getMessage();
                $this->error($msg);
                Log::error($msg);
            }
        }

        $this->info("Done. Applied: {$applied}, Failed: {$failed}.");

        return $failed > 0 ? Command::FAILURE : Command::SUCCESS;
    }
}
