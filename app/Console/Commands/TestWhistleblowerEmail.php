<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\WhistleblowerNotification;
use Illuminate\Support\Facades\Mail;

class TestWhistleblowerEmail extends Command
{
    protected $signature = 'test:whistleblower-email {email} {--with-attachment}';
    protected $description = 'Test whistleblower email functionality';

    public function handle()
    {
        $email = $this->argument('email');
        $withAttachment = $this->option('with-attachment');

        if (!$email) {
            $this->error('Please provide an email address');
            return 1;
        }

        $this->info('Testing whistleblower email functionality...');

        $threadData = [
            'subject' => 'Test Whistleblower Report with Inline CSS',
            'message' => 'This is a test message for the whistleblower system with inline CSS support for Outlook compatibility.',
            'category_name' => 'Test Category',
            'sender_token' => 'test-token-12345',
            'created_at' => now(),
            'attachment_path' => $withAttachment ? 'whistleblower/test-file.txt' : null,
        ];

        try {
            Mail::to($email)->send(new WhistleblowerNotification($threadData, 'Test Recipient', $threadData['attachment_path']));
            $this->info('Email sent successfully to: ' . $email);

            if ($withAttachment) {
                $this->info('Email included attachment test');
            }
        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
