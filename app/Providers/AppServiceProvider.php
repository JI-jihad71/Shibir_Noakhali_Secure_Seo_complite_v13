<?php

namespace App\Providers;

use App\Models\MailLog;
use App\Models\MailSetting;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS only when running behind a trusted HTTPS proxy (e.g. Nginx, Cloudflare, cPanel SSL)
        // Do NOT force on plain XAMPP/Apache HTTP installs — causes asset URL schema mismatch → 404s
        if (app()->isProduction() && request()->server('HTTPS') === 'on') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        MailSetting::applyConfig();

        // Share dynamic SiteSettings to all views
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $view->with('siteSettings', \App\Models\SiteSetting::allSettings());
        });

        // Apply dynamic timezone setting from SiteSetting if available
        try {
            $timezone = \App\Models\SiteSetting::get('timezone', config('app.timezone', 'Asia/Dhaka'));
            if (!empty($timezone)) {
                date_default_timezone_set($timezone);
                config(['app.timezone' => $timezone]);
            }
        } catch (\Throwable $e) {
            // Fallback gracefully during early migrations
        }

        // Listen for successful mail sends to automatically update MailLog status to 'sent'
        Event::listen(MessageSent::class, function (MessageSent $event) {
            $toAddresses = [];
            foreach ($event->message->getTo() as $address) {
                $toAddresses[] = $address->getAddress();
            }

            $subject = $event->message->getSubject() ?: 'বার্তা';

            // Find matching queued log entry
            $log = MailLog::whereIn('to_address', $toAddresses)
                ->where('status', 'queued')
                ->latest()
                ->first();

            if ($log) {
                $log->update([
                    'status'        => 'sent',
                    'sent_at'       => now(),
                    'error_message' => null,
                ]);
            } else {
                // If this mail wasn't pre-logged (e.g. built-in password reset or test mail)
                $firstTo = $toAddresses[0] ?? 'unknown';
                $type = 'system';
                if (stripos($subject, 'password') !== false || stripos($subject, 'পাসওয়ার্ড') !== false || stripos($subject, 'Reset Password') !== false) {
                    $type = 'password-reset';
                }
                MailLog::log($firstTo, $subject, $type, 'sent');
            }
        });

        // Listen for failed queued jobs to update MailLog status to 'failed'
        Event::listen(JobFailed::class, function (JobFailed $event) {
            $log = MailLog::where('status', 'queued')->latest()->first();
            if ($log) {
                $log->update([
                    'status'        => 'failed',
                    'error_message' => mb_substr($event->exception->getMessage(), 0, 2000),
                ]);
            }
        });
    }
}
