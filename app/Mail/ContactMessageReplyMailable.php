<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\MailLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageReplyMailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public ContactMessage $contactMessage;
    public string $replyMessage;
    public string $emailSubject;

    public function __construct(ContactMessage $contactMessage, string $replyMessage, ?string $emailSubject = null)
    {
        $this->contactMessage = $contactMessage;
        $this->replyMessage = $replyMessage;
        $this->emailSubject = $emailSubject ?: ('Re: ' . ($contactMessage->subject ?: 'আপনার অনুসন্ধানের প্রেক্ষিতে বার্তা'));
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
            view: 'emails.contact-reply',
            with: [
                'contactMessage' => $this->contactMessage,
                'replyMessage'   => $this->replyMessage,
                'subject'        => $this->emailSubject,
            ],
        );
    }

    public function failed(\Throwable $exception): void
    {
        MailLog::log(
            $this->contactMessage->email,
            $this->emailSubject,
            'contact-reply',
            'failed',
            $exception->getMessage()
        );
    }
}
