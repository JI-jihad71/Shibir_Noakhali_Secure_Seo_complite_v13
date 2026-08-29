<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TestEmailMailable;
use App\Models\MailLog;
use App\Models\MailSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Transport\Dsn;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransportFactory;

class AdminMailSettingController extends Controller
{
    public function edit()
    {
        $settings = MailSetting::getSettings();
        return view('admin.mail.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'smtp_host'       => 'nullable|string|max:255',
            'smtp_port'       => 'nullable|integer|between:1,65535',
            'smtp_username'   => 'nullable|string|max:255',
            'smtp_password'   => 'nullable|string|max:255',
            'smtp_encryption' => 'nullable|string|in:tls,ssl,none',
            'from_address'    => 'nullable|email|max:255',
            'from_name'       => 'nullable|string|max:255',
        ]);

        $setting = MailSetting::first() ?? new MailSetting();
        $setting->smtp_host = $validated['smtp_host'] ?? null;
        $setting->smtp_port = $validated['smtp_port'] ?? 587;
        $setting->smtp_username = $validated['smtp_username'] ?? null;

        // Only update password if a new one was entered
        if ($request->filled('smtp_password')) {
            $setting->smtp_password = $request->input('smtp_password');
        }

        $setting->smtp_encryption = $validated['smtp_encryption'] ?? 'tls';
        $setting->from_address = $validated['from_address'] ?? null;
        $setting->from_name = $validated['from_name'] ?? null;
        $setting->save();

        MailSetting::clearCache();
        MailSetting::applyConfig();

        return redirect()->route('admin.settings.mail')->with('success', 'মেইল কনফিগারেশন সফলভাবে সংরক্ষিত হয়েছে (Mail settings saved successfully).');
    }

    public function sendTestEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $testEmail = $request->test_email;

        // Apply latest configuration to runtime
        MailSetting::applyConfig();

        try {
            // Direct synchronous send for the test email so admin gets immediate feedback
            Mail::to($testEmail)->send(new TestEmailMailable());

            MailLog::log(
                $testEmail,
                'এসএমটিপি টেস্ট ইমেইল — বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী',
                'test',
                'sent'
            );

            return redirect()->back()->with('success', "টেস্ট ইমেইল সফলভাবে {$testEmail} ঠিকানায় পাঠানো হয়েছে (Test email sent successfully).");
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();

            MailLog::log(
                $testEmail,
                'এসএমটিপি টেস্ট ইমেইল — বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী',
                'test',
                'failed',
                $errorMessage
            );

            return redirect()->back()->with('error', "ইমেইল প্রেরণে ত্রুটি: {$errorMessage}");
        }
    }
}
