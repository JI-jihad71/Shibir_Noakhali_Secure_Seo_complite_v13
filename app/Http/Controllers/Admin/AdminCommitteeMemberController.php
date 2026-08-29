<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCommitteeMemberController extends Controller
{
    public function index(Request $request)
    {
        $query = CommitteeMember::query();

        if ($request->filled('level')) {
            $query->where('committee_level', $request->level);
        }

        $members = $query->orderBy('committee_level', 'asc')
            ->orderBy('display_order', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.committee.index', compact('members'));
    }

    public function create()
    {
        return view('admin.committee.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position' => 'required|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'committee_level' => 'required|in:district,thana,ward_campus',
            'unit_name' => 'nullable|string|max:255',
            'unit_name_en' => 'nullable|string|max:255',
            'display_order' => 'required|integer',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_visible' => 'boolean',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('committee', 'public');
            $validated['photo'] = $path;
        }

        CommitteeMember::create($validated);

        return redirect()->route('admin.committee.index')->with('success', 'নেতৃত্বের তথ্য যুক্ত হয়েছে (Committee member added).');
    }

    public function edit(CommitteeMember $committee)
    {
        return view('admin.committee.edit', compact('committee'));
    }

    public function update(Request $request, CommitteeMember $committee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position' => 'required|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'committee_level' => 'required|in:district,thana,ward_campus',
            'unit_name' => 'nullable|string|max:255',
            'unit_name_en' => 'nullable|string|max:255',
            'display_order' => 'required|integer',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_visible' => 'boolean',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('photo')) {
            if ($committee->photo && Storage::disk('public')->exists($committee->photo)) {
                Storage::disk('public')->delete($committee->photo);
            }
            $path = $request->file('photo')->store('committee', 'public');
            $validated['photo'] = $path;
        }

        $committee->update($validated);

        return redirect()->route('admin.committee.index')->with('success', 'নেতৃত্বের তথ্য আপডেট করা হয়েছে (Committee member updated).');
    }

    public function destroy(CommitteeMember $committee)
    {
        if ($committee->photo && Storage::disk('public')->exists($committee->photo)) {
            Storage::disk('public')->delete($committee->photo);
        }
        $committee->delete();

        return redirect()->route('admin.committee.index')->with('success', 'নেতৃত্বের তথ্য মুছে ফেলা হয়েছে (Committee member deleted).');
    }
}
