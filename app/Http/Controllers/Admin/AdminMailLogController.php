<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MailLog;
use Illuminate\Http\Request;

class AdminMailLogController extends Controller
{
    public function index(Request $request)
    {
        $query = MailLog::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('to_address', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $logs = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total'  => MailLog::count(),
            'sent'   => MailLog::where('status', 'sent')->count(),
            'queued' => MailLog::where('status', 'queued')->count(),
            'failed' => MailLog::where('status', 'failed')->count(),
        ];

        return view('admin.mail.logs', compact('logs', 'stats'));
    }

    public function retry(MailLog $log)
    {
        \App\Models\MailSetting::applyConfig();

        try {
            \Illuminate\Support\Facades\Mail::raw("পূর্বের প্রেরিত বার্তার পুনঃপ্রেরণ: {$log->subject}", function ($message) use ($log) {
                $message->to($log->to_address)
                        ->subject($log->subject);
            });

            $log->update([
                'status'        => 'sent',
                'sent_at'       => now(),
                'error_message' => null,
            ]);

            return redirect()->back()->with('success', "ইমেইলটি সফলভাবে {$log->to_address} ঠিকানায় পুনরায় পাঠানো হয়েছে (Email resent successfully).");
        } catch (\Throwable $e) {
            $log->update([
                'status'        => 'failed',
                'error_message' => mb_substr($e->getMessage(), 0, 2000),
            ]);

            return redirect()->back()->with('error', "পুনরায় প্রেরণে ত্রুটি: {$e->getMessage()}");
        }
    }

    public function destroy(MailLog $log)
    {
        $log->delete();
        return redirect()->back()->with('success', 'মেইল লগ মুছে ফেলা হয়েছে (Log deleted).');
    }

    public function clearAll()
    {
        MailLog::truncate();
        return redirect()->back()->with('success', 'সকল মেইল লগ পরিষ্কার করা হয়েছে (All logs cleared).');
    }
}
