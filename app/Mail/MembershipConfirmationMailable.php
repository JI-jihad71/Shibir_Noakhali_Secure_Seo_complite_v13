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

class MembershipConfirmationMailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public MembershipApplication $application;
    public string $emailSubject;

    public function __construct(MembershipApplication $application)
    {
        $this->application = $application;
        $this->emailSubject = 'সদস্যপদ আবেদন প্রাপ্তি স্বীকার — বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা';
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
            view: 'emails.membership-confirmation',
            with: [
                'application' => $this->application,
            ],
        );
    }

    public function failed(\Throwable $exception): void
    {
        if ($this->application->email) {
            MailLog::log(
                $this->application->email,
                $this->emailSubject,
                'membership-confirmation',
                'failed',
                $exception->getMessage()
            );
        }
    }
}
