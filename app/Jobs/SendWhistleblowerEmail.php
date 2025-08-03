<?php

namespace App\Jobs;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use App\Mail\WhistleblowerNotification;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendWhistleblowerEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $recipientEmail;
    protected $recipientName;
    protected $threadData;
    protected $attachmentPath;

    /**
     * Create a new job instance.
     */
    public function __construct($recipientEmail, $recipientName, $threadData, $attachmentPath = null)
    {
        $this->recipientEmail = $recipientEmail;
        $this->recipientName = $recipientName;
        $this->threadData = $threadData;
        $this->attachmentPath = $attachmentPath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Mail::to($this->recipientEmail)
                ->send(new WhistleblowerNotification($this->threadData, $this->recipientName, $this->attachmentPath));
        } catch (Exception $e) {
            Log::error('Failed to send whistleblower email to ' . $this->recipientEmail . ': ' . $e->getMessage());
            throw $e;
        }
    }
}
