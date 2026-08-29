<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeveloperInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDeveloperInfoController extends Controller
{
    public function edit()
    {
        $developer = DeveloperInfo::first() ?? new DeveloperInfo();
        return view('admin.developer.edit', compact('developer'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'age'          => 'nullable|integer|between:10,100',
            'education'    => 'nullable|string|max:255',
            'position'     => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'nullable|string|max:50',
            'skills_input' => 'nullable|string|max:1000',
            'bio'          => 'nullable|string|max:5000',
            'website_url'  => 'nullable|url|max:255',
            'github_url'   => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'photo'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $developer = DeveloperInfo::first() ?? new DeveloperInfo();
        $developer->name = $validated['name'];
        $developer->age = $validated['age'] ?? null;
        $developer->education = $validated['education'] ?? null;
        $developer->position = $validated['position'] ?? null;
        $developer->email = $validated['email'] ?? null;
        $developer->phone = $validated['phone'] ?? null;
        $developer->bio = $validated['bio'] ?? null;
        $developer->website_url = $validated['website_url'] ?? null;
        $developer->github_url = $validated['github_url'] ?? null;
        $developer->facebook_url = $validated['facebook_url'] ?? null;
        $developer->linkedin_url = $validated['linkedin_url'] ?? null;

        // Process skills as array
        if (!empty($validated['skills_input'])) {
            $skillsArray = array_filter(array_map('trim', explode(',', $validated['skills_input'])));
            $developer->skills = array_values($skillsArray);
        } else {
            $developer->skills = [];
        }

        // Photo upload handling
        if ($request->hasFile('photo')) {
            // Delete old uploaded photo if in storage
            if ($developer->photo_path && str_starts_with($developer->photo_path, 'developer/') && Storage::disk('public')->exists($developer->photo_path)) {
                Storage::disk('public')->delete($developer->photo_path);
            }
            $developer->photo_path = $request->file('photo')->store('developer', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($developer->photo_path && str_starts_with($developer->photo_path, 'developer/') && Storage::disk('public')->exists($developer->photo_path)) {
                Storage::disk('public')->delete($developer->photo_path);
            }
            $developer->photo_path = null;
        }

        $developer->save();

        return redirect()->route('admin.developer.edit')->with('success', 'ডেভেলপার তথ্য সফলভাবে সংরক্ষিত ও আপডেট করা হয়েছে (Developer info updated successfully).');
    }
}
