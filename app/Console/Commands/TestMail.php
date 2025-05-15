<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class TestMail extends Command
{
    protected $signature = 'test:mail';
    protected $description = 'Test mail configuration';

    public function handle()
    {
        try {
            $this->info('Attempting to send test email...');

            // Force SMTP configuration
            Config::set('mail.default', 'smtp');

            Mail::raw('Test email content', function ($message) {
                $message->to('shakaouth.hossain@galaxybd.com')
                        ->subject('Test Email');
            });

            $this->info('Email sent successfully!');

        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
            Log::error('Mail sending failed: ' . $e->getMessage());

            // Additional debugging information
            $this->info('Current mail configuration:');
            $this->info('MAIL_MAILER: ' . config('mail.default'));
            $this->info('MAIL_HOST: ' . config('mail.mailers.smtp.host'));
            $this->info('MAIL_PORT: ' . config('mail.mailers.smtp.port'));
            $this->info('MAIL_USERNAME: ' . config('mail.mailers.smtp.username'));
        }
    }
}
