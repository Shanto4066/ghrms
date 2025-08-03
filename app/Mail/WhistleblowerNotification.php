<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class WhistleblowerNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $threadData;
    public $recipientName;
    public $attachmentPath;

    /**
     * Create a new message instance.
     */
    public function __construct($threadData, $recipientName, $attachmentPath = null)
    {
        $this->threadData = $threadData;
        $this->recipientName = $recipientName;
        $this->attachmentPath = $attachmentPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Whistleblower Report: ' . $this->threadData['subject'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.whistleblower-notification',
            with: [
                'threadData' => $this->threadData,
                'recipientName' => $this->recipientName,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        if ($this->attachmentPath) {
            // Check both possible paths based on the downloadAttachment method
            $storagePath = public_path('storage/' . $this->attachmentPath);
            $resourcesPath = public_path('resources/' . $this->attachmentPath);

            $filePath = null;
            $fileName = null;

            if (file_exists($storagePath)) {
                $filePath = $storagePath;
                $fileName = basename($this->attachmentPath);
            } elseif (file_exists($resourcesPath)) {
                $filePath = $resourcesPath;
                $fileName = basename($this->attachmentPath);
            }

            if ($filePath && $fileName) {
                $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                $mimeType = $this->getMimeType($extension);

                $attachments[] = Attachment::fromPath($filePath)
                    ->as($fileName)
                    ->withMime($mimeType);
            }
        }

        return $attachments;
    }

    /**
     * Get MIME type based on file extension
     */
    private function getMimeType($extension): string
    {
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'txt' => 'text/plain',
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
        ];

        return $mimeTypes[strtolower($extension)] ?? 'application/octet-stream';
    }
}
