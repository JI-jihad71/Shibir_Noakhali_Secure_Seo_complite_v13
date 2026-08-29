<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use Illuminate\Http\Request;

class AdminMembershipApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = MembershipApplication::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('institution', 'like', "%{$search}%")
                  ->orWhere('thana', 'like', "%{$search}%");
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        $statusCounts = [
            'all' => MembershipApplication::count(),
            'new' => MembershipApplication::where('status', 'new')->count(),
            'reviewed' => MembershipApplication::where('status', 'reviewed')->count(),
            'approved' => MembershipApplication::where('status', 'approved')->count(),
            'rejected' => MembershipApplication::where('status', 'rejected')->count(),
        ];

        return view('admin.applications.index', compact('applications', 'statusCounts'));
    }

    public function show(MembershipApplication $application)
    {
        $application->load('replies.admin');
        return view('admin.applications.show', compact('application'));
    }

    public function reply(Request $request, MembershipApplication $application)
    {
        if (empty($application->email)) {
            return redirect()->back()->with('error', 'এই আবেদনকারীর কোনো ইমেইল ঠিকানা নেই (No email address).');
        }

        $validated = $request->validate([
            'subject'     => 'required|string|max:255',
            'message'     => 'required|string|max:5000',
            'status'      => 'nullable|in:new,reviewed,approved,rejected',
        ]);

        // Create reply record
        $application->replies()->create([
            'user_id' => auth()->id(),
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        // Update application status if provided
        if (!empty($validated['status'])) {
            $application->update(['status' => $validated['status']]);
        }

        // Queue email reply
        \Illuminate\Support\Facades\Mail::to($application->email)->queue(
            new \App\Mail\MembershipReplyMailable($application, $validated['message'], $validated['subject'])
        );

        // Record mail log
        \App\Models\MailLog::log(
            $application->email,
            $validated['subject'],
            'membership-reply',
            'queued'
        );

        return redirect()->route('admin.applications.show', $application)->with('success', 'উত্তর সফলভাবে কিউতে যোগ করা হয়েছে এবং আবেদনকারীকে ইমেইল পাঠানো হচ্ছে।');
    }

    public function updateStatus(Request $request, MembershipApplication $application)
    {
        $request->validate([
            'status' => 'required|in:new,reviewed,approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $application->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->back()->with('success', 'আবেদনের স্ট্যাটাস আপডেট করা হয়েছে (Status updated).');
    }

    public function destroy(MembershipApplication $application)
    {
        $application->delete();
        return redirect()->route('admin.applications.index')->with('success', 'আবেদন মুছে ফেলা হয়েছে (Application deleted).');
    }
}
