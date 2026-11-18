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

    public function __construct($employee)
    {
        $this->employee = $employee;
        // $this->bccEmail = $bccEmail;
    }

    public function build()
    {

        // Recipients (To: all@, Bcc: myportal@) are set by the birthday:wishes command.
        return $this->subject('Happy Birthday 🎉.' . $this->employee->full_name)
                    ->view('emails.birthday-wish', ['employee' => $this->employee]);
    }
}
// $imagePath = !empty($this->employee->image_path) && file_exists(public_path('public/' . $this->employee->image_path))
// ? public_path('public/' . $this->employee->image_path)
// : public_path('public/resources/images/userimages/def.png');

// return $this->subject('Happy Birthday 🎉.' . $this->employee->full_name)
// ->view('emails.birthday-wish', ['employee' => $this->employee])
// ->attach($imagePath, [
//     'as' => 'cake.png',
//     'mime' => 'image/png',
// ]);