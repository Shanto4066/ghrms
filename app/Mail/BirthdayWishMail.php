<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BirthdayWishMail extends Mailable
{
    use Queueable, SerializesModels;

    public $employee;
    public $bccEmail;

    public function __construct($employee, $bccEmail)
    {
        $this->employee = $employee;
        $this->bccEmail = $bccEmail;
    }

    public function build()
    {
        return $this->subject('Happy Birthday 🎉. Wishing You a Wonderful Year Ahead')
                    ->view('emails.birthday-wish', ['employee' => $this->employee])
                    ->bcc([$this->bccEmail]);
    }
}
