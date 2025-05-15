<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BirthdayNotification extends Notification
{
    use Queueable;

    protected $birthday_person;
    protected $recipient;

    public function __construct($birthday_person, $recipient)
    {
        $this->birthday_person = $birthday_person;
        $this->recipient = $recipient;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Birthday Alert: ' . $this->birthday_person->full_name)
            ->view('emails.birthday-notification', [
                'birthday_person' => $this->birthday_person,
                'recipient' => $this->recipient
            ])
            ->cc(['hr@galaxybd.com', 'itdept@galaxybd.com','walid@galaxybd.com','wamia.walid@galaxybd.com','marina@galaxybd.com']);
    }
}