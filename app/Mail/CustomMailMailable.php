<?php

namespace App\Mail;

use App\Models\MailLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomMailMailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $emailSubject;
    public string $bodyContent;
    public ?string $attachmentPath;
    public string $toEmail;

    public function __construct(string $toEmail, string $subject, string $bodyContent, ?string $attachmentPath = null)
    {
        $this->toEmail = $toEmail;
        $this->emailSubject = $subject;
        $this->bodyContent = $bodyContent;
        $this->attachmentPath = $attachmentPath;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.custom-mail',
            with: [
                'subject'     => $this->emailSubject,
                'bodyContent' => $this->bodyContent,
            ],
        );
    }

    public function attachments(): array
    {
        if ($this->attachmentPath && file_exists($this->attachmentPath)) {
            return [
                Attachment::fromPath($this->attachmentPath),
            ];
        }
        return [];
    }

    public function failed(\Throwable $exception): void
    {
        MailLog::log(
            $this->toEmail,
            $this->emailSubject,
            'custom',
            'failed',
            $exception->getMessage()
        );
    }
}
