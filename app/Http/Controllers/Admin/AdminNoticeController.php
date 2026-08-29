<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;

class AdminNoticeController extends Controller
{
    /**
     * Display a listing of the notices.
     */
    public function index(Request $request)
    {
        $query = Notice::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('importance')) {
            $query->where('is_important', $request->importance === 'important');
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $notices = $query->orderBy('is_important', 'desc')
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.notices.index', compact('notices'));
    }

    /**
     * Show the form for creating a new notice.
     */
    public function create()
    {
        return view('admin.notices.create');
    }

    /**
     * Store a newly created notice in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'title_en'     => 'nullable|string|max:255',
            'content'      => 'nullable|string|max:1000',
            'content_en'   => 'nullable|string|max:1000',
            'link'         => 'nullable|url|max:255',
            'is_important' => 'boolean',
            'is_active'    => 'boolean',
            'publish_at'   => 'nullable|date',
            'expires_at'   => 'nullable|date|after_or_equal:publish_at',
        ]);

        $validated['is_important'] = $request->has('is_important');
        $validated['is_active'] = $request->has('is_active');

        Notice::create($validated);

        return redirect()->route('admin.notices.index')->with('success', 'নতুন নোটিশ সফলভাবে যুক্ত হয়েছে (Notice published).');
    }

    /**
     * Show the form for editing the specified notice.
     */
    public function edit(Notice $notice)
    {
        return view('admin.notices.edit', compact('notice'));
    }

    /**
     * Update the specified notice in storage.
     */
    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'title_en'     => 'nullable|string|max:255',
            'content'      => 'nullable|string|max:1000',
            'content_en'   => 'nullable|string|max:1000',
            'link'         => 'nullable|url|max:255',
            'is_important' => 'boolean',
            'is_active'    => 'boolean',
            'publish_at'   => 'nullable|date',
            'expires_at'   => 'nullable|date|after_or_equal:publish_at',
        ]);

        $validated['is_important'] = $request->has('is_important');
        $validated['is_active'] = $request->has('is_active');

        $notice->update($validated);

        return redirect()->route('admin.notices.index')->with('success', 'নোটিশ সফলভাবে সংরক্ষিত হয়েছে (Notice updated).');
    }

    /**
     * Remove the specified notice from storage.
     */
    public function destroy(Notice $notice)
    {
        $notice->delete();

        return redirect()->route('admin.notices.index')->with('success', 'নোটিশটি সফলভাবে মুছে ফেলা হয়েছে (Notice deleted).');
    }

    /**
     * Quick toggle active status.
     */
    public function toggle(Notice $notice)
    {
        $notice->update(['is_active' => !$notice->is_active]);

        return back()->with('success', 'নোটিশ স্ট্যাটাস পরিবর্তন হয়েছে (Status updated).');
    }
}
