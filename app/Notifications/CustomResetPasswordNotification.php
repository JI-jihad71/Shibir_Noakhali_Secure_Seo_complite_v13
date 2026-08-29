<?php

namespace App\Notifications;

use App\Models\MailLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public string $token;

    public function __construct(#[\SensitiveParameter] string $token)
    {
        $this->token = $token;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        // Log the queued password reset email
        MailLog::log(
            $notifiable->getEmailForPasswordReset(),
            'পাসওয়ার্ড রিসেট লিংক — বাংলাদেশ ইসলামী ছাত্রশিবির',
            'password-reset',
            'queued'
        );

        return (new MailMessage)
            ->subject('পাসওয়ার্ড রিসেট লিংক — বাংলাদেশ ইসলামী ছাত্রশিবির')
            ->view('emails.auth.reset-password', [
                'user'     => $notifiable,
                'resetUrl' => $url,
            ]);
    }

    public function failed(\Throwable $exception): void
    {
        // Notification failed handler
    }
}
