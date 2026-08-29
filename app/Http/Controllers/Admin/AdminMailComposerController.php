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

        // Queue custom mailable
        Mail::to($validated['to_email'])->queue(
            new CustomMailMailable(
                $validated['to_email'],
                $validated['subject'],
                $validated['message'],
                $attachmentPath
            )
        );

        // Record mail log as queued
        MailLog::log(
            $validated['to_email'],
            $validated['subject'],
            'custom',
            'queued'
        );

        return redirect()->route('admin.mail.compose')->with('success', "ইমেইলটি সফলভাবে কিউতে যোগ করা হয়েছে এবং {$validated['to_email']} ঠিকানায় পাঠানো হচ্ছে।");
    }
}
