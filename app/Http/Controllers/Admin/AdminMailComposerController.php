<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\CustomMailMailable;
use App\Models\ContactMessage;
use App\Models\MailLog;
use App\Models\MembershipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminMailComposerController extends Controller
{
    public function create(Request $request)
    {
        $prefilledEmail = $request->query('to', '');
        $prefilledSubject = $request->query('subject', '');

        // Fetch recent contact messages and membership applicants with emails for quick-picker
        $contacts = ContactMessage::select('name', 'email')->whereNotNull('email')->distinct()->latest()->take(20)->get();
        $applicants = MembershipApplication::select('name', 'email')->whereNotNull('email')->distinct()->latest()->take(20)->get();

        return view('admin.mail.compose', compact('prefilledEmail', 'prefilledSubject', 'contacts', 'applicants'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'to_email'   => 'required|email|max:255',
            'subject'    => 'required|string|max:255',
            'message'    => 'required|string|max:10000',
            'attachment' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,zip',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('mail-attachments', 'local');
            $attachmentPath = storage_path('app/' . $attachmentPath);
        }

        try {
            // Apply latest database SMTP configuration
            \App\Models\MailSetting::applyConfig();

            // Send custom mailable
            Mail::to($validated['to_email'])->send(
                new CustomMailMailable(
                    $validated['to_email'],
                    $validated['subject'],
                    $validated['message'],
                    $attachmentPath
                )
            );

            // Record mail log as sent
            MailLog::log(
                $validated['to_email'],
                $validated['subject'],
                'custom',
                'sent'
            );

            return redirect()->route('admin.mail.compose')->with('success', "ইমেইলটি সফলভাবে {$validated['to_email']} ঠিকানায় পাঠানো হয়েছে।");
        } catch (\Throwable $e) {
            // Record failed mail log
            MailLog::log(
                $validated['to_email'],
                $validated['subject'],
                'custom',
                'failed',
                $e->getMessage()
            );

            return redirect()->route('admin.mail.compose')
                ->withInput()
                ->with('error', "ইমেইল প্রেরণে ত্রুটি হয়েছে: " . $e->getMessage() . "। অনুগ্রহ করে 'মেইল সেটিংস' পেজে গিয়ে আপনার SMTP কনফিগারেশন চেক করুন।");
        }
    }
}
