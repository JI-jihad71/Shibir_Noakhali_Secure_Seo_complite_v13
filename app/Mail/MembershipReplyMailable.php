<?php

namespace App\Mail;

use App\Models\MailLog;
use App\Models\MembershipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MembershipReplyMailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public MembershipApplication $application;
    public string $replyMessage;
    public string $emailSubject;

    public function __construct(MembershipApplication $application, string $replyMessage, ?string $emailSubject = null)
    {
        $this->application = $application;
        $this->replyMessage = $replyMessage;
        $this->emailSubject = $emailSubject ?: 'আপনার সদস্যপদ আবেদন সংক্রান্ত বার্তা — বাংলাদেশ ইসলামী ছাত্রশিবির';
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
            view: 'emails.membership-reply',
            with: [
                'application'  => $this->application,
                'replyMessage' => $this->replyMessage,
                'subject'      => $this->emailSubject,
            ],
        );
    }

    public function failed(\Throwable $exception): void
    {
        if ($this->application->email) {
            MailLog::log(
                $this->application->email,
                $this->emailSubject,
                'membership-reply',
                'failed',
                $exception->getMessage()
            );
        }
    }
}
