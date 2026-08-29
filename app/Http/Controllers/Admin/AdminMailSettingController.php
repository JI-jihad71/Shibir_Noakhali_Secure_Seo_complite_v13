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

    /**
     * Preview an email template rendered with sample dummy data.
     */
    public function previewTemplate(Request $request)
    {
        $type = $request->query('type', 'test');

        switch ($type) {
            case 'test':
                return (new \App\Mail\TestEmailMailable())->render();

            case 'contact-reply':
                $dummyMsg = new \App\Models\ContactMessage([
                    'name' => 'আব্দুল্লাহ আল মাহমুদ',
                    'email' => 'abdullah@example.com',
                    'phone' => '01812345678',
                    'subject' => 'সংগঠনের সদস্য হওয়ার বিষয়ে তথ্য জানতে চাই',
                    'message' => 'আসসালামু আলাইকুম। আমি নোয়াখালী সরকারি কলেজের ছাত্র। আমি ছাত্রশিবিরের সাথে যুক্ত হতে ইচ্ছুক। দয়া করে বিস্তারিত জানাবেন।',
                ]);
                $replyBody = "ওয়ালাইকুম আসসালাম ওয়া রাহমাতুল্লাহ।\n\nআপনার আগ্রহের জন্য আন্তরিক ধন্যবাদ ও মুবারকবাদ। নোয়াখালী জেলা দক্ষিণ শাখার পক্ষ থেকে আপনাকে স্বাগত জানাই। আপনি আমাদের ওয়েবসাইটে অনলাইন সদস্যপদ ফরম পূরণ করতে পারেন অথবা আপনার নিকটস্থ থানা বা কলেজ শাখার দায়িত্বশীলের সাথে যোগাযোগ করতে পারেন।\n\nআল্লাহ আপনাকে দ্বীনের পথে অটল রাখুন।\n\nশুভেচ্ছান্তে,\nদপ্তর সম্পাদক, বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা।";
                $replySubject = 'Re: সংগঠনের সদস্য হওয়ার বিষয়ে তথ্য জানতে চাই';
                return (new \App\Mail\ContactMessageReplyMailable($dummyMsg, $replyBody, $replySubject))->render();

            case 'membership-confirmation':
                $dummyApp = new \App\Models\MembershipApplication([
                    'name' => 'মুহাম্মদ তানভীর হাসান',
                    'email' => 'tanvir@example.com',
                    'phone' => '01711223344',
                    'thana' => 'সদর',
                    'institution' => 'নোয়াখালী জিলা স্কুল',
                    'class_year' => 'দশম শ্রেণি',
                    'status' => 'pending',
                ]);
                return (new \App\Mail\MembershipConfirmationMailable($dummyApp))->render();

            case 'membership-reply':
                $dummyApp = new \App\Models\MembershipApplication([
                    'name' => 'মুহাম্মদ তানভীর হাসান',
                    'email' => 'tanvir@example.com',
                    'phone' => '01711223344',
                    'thana' => 'সদর',
                    'institution' => 'নোয়াখালী জিলা স্কুল',
                    'class_year' => 'দশম শ্রেণি',
                ]);
                $replyBody = "প্রিয় ভাই তানভীর হাসান,\n\nআসসালামু আলাইকুম। আপনার সদস্যপদ আবেদনটি পর্যালোচনা করা হয়েছে। আপনার সাথে আমাদের স্থানীয় থানা সভাপতি শীঘ্রই যোগাযোগ করবেন।\n\nআল্লাহ আপনাকে উত্তম প্রতিদান দিন।\n\nধন্যবাদান্তে,\nমানবসম্পদ বিভাগ, বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ।";
                $replySubject = 'আপনার সদস্যপদ আবেদন সংক্রান্ত বার্তা';
                return (new \App\Mail\MembershipReplyMailable($dummyApp, $replyBody, $replySubject))->render();

            case 'custom':
            default:
                $subject = 'ইসলামী ছাত্রশিবিরের বিশেষ নোটিশ ও শুভেচ্ছা বার্তা';
                $body = "সম্মানিত ভাই,\n\nআসসালামু আলাইকুম ওয়া রাহমাতুল্লাহ।\nবাংলাদেশ ইসলামী ছাত্রশিবির নোয়াখালী জেলা দক্ষিণ শাখার পক্ষ থেকে আপনাকে আন্তরিক শুভেচ্ছা ও মুবারকবাদ।\n\nজ্ঞান, চরিত্র ও ইসলামি মূল্যবোধে বলীয়ান হয়ে একটি সুন্দর ও ইনসাফভিত্তিক সমাজ গঠনে ছাত্রসমাজের ঐক্যবদ্ধ প্রচেষ্টাই আমাদের লক্ষ্য। আমাদের চলমান কর্মসূচি ও সমাজসেবামূলক কার্যক্রমে আপনার আন্তরিক দোয়া ও সহযোগিতা প্রত্যাশা করছি।\n\nআল্লাহ আমাদের সকলকে সত্য ও ন্যায়ের পথে পরিচালিত করুন।";
                return (new \App\Mail\CustomMailMailable('user@example.com', $subject, $body))->render();
        }
    }
}
