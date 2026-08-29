<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::query();

        if ($request->filled('filter')) {
            if ($request->filter === 'unread') {
                $query->where('is_read', false);
            } elseif ($request->filter === 'read') {
                $query->where('is_read', true);
            }
        }

        $messages = $query->latest()->paginate(15)->withQueryString();
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $message)
    {
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }
        $message->load('replies.admin');
        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // Create reply record
        $message->replies()->create([
            'user_id' => auth()->id(),
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        // Update message status
        $message->update([
            'status'     => 'replied',
            'replied_at' => now(),
        ]);

        // Queue email reply
        \Illuminate\Support\Facades\Mail::to($message->email)->queue(
            new \App\Mail\ContactMessageReplyMailable($message, $validated['message'], $validated['subject'])
        );

        // Record mail log
        \App\Models\MailLog::log(
            $message->email,
            $validated['subject'],
            'contact-reply',
            'queued'
        );

        return redirect()->route('admin.messages.show', $message)->with('success', 'উত্তর সফলভাবে কিউতে যোগ করা হয়েছে এবং প্রাপকের ইমেইলে পাঠানো হচ্ছে।');
    }

    public function toggleRead(ContactMessage $message)
    {
        $message->update(['is_read' => !$message->is_read]);
        return redirect()->back()->with('success', 'মেসেজের স্ট্যাটাস পরিবর্তিত হয়েছে (Status changed).');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'মেসেজ মুছে ফেলা হয়েছে (Message deleted).');
    }
}
