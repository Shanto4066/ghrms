<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class notification_mail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(private $applicant_name,private $applicant_code,private $sd,private $ed,private $leave_type,private $days_count,private $location,private $reson,private $designation,private $department,private $company,private $created,private $approver_name)
    {
        //
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Leave Notification for Employee '.$this->applicant_name.' ['.$this->applicant_code.']',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'mail.notify_mail',
            with: ['applicant_name' => $this->applicant_name,'applicant_code' => $this->applicant_code,'sd' => $this->sd,'ed' => $this->ed,'leave_type' => $this->leave_type,'days_count' => $this->days_count,'location' => $this->location,'reson' => $this->reson,'designation' => $this->designation,'department' => $this->department,'company' => $this->company,'created'=>$this->created,'approver_name'=>$this->approver_name],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
