<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminPublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::latest()->paginate(10);
        return view('admin.publications.index', compact('publications'));
    }

    public function create()
    {
        return view('admin.publications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:publications,slug',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'file' => 'required|file|mimes:pdf|max:20480',
            'is_published' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        }

        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('publications/covers', 'public');
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $sizeInBytes = $file->getSize();
            $sizeInMb = round($sizeInBytes / (1024 * 1024), 2) . ' MB';
            $path = $file->store('publications/files', 'public');
            $validated['file_path'] = $path;
            $validated['file_size'] = $sizeInMb;
        }

        Publication::create($validated);

        return redirect()->route('admin.publications.index')->with('success', 'প্রকাশনা সফলভাবে যোগ করা হয়েছে (Publication added).');
    }

    public function edit(Publication $publication)
    {
        return view('admin.publications.edit', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:publications,slug,' . $publication->id,
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'file' => 'nullable|file|mimes:pdf|max:20480',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('cover_image')) {
            if ($publication->cover_image && Storage::disk('public')->exists($publication->cover_image)) {
                Storage::disk('public')->delete($publication->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('publications/covers', 'public');
        }

        if ($request->hasFile('file')) {
            if ($publication->file_path && Storage::disk('public')->exists($publication->file_path)) {
                Storage::disk('public')->delete($publication->file_path);
            }
            $file = $request->file('file');
            $sizeInBytes = $file->getSize();
            $sizeInMb = round($sizeInBytes / (1024 * 1024), 2) . ' MB';
            $validated['file_path'] = $file->store('publications/files', 'public');
            $validated['file_size'] = $sizeInMb;
        }

        $publication->update($validated);

        return redirect()->route('admin.publications.index')->with('success', 'প্রকাশনা আপডেট করা হয়েছে (Publication updated).');
    }

    public function destroy(Publication $publication)
    {
        if ($publication->cover_image && Storage::disk('public')->exists($publication->cover_image)) {
            Storage::disk('public')->delete($publication->cover_image);
        }
        if ($publication->file_path && Storage::disk('public')->exists($publication->file_path)) {
            Storage::disk('public')->delete($publication->file_path);
        }
        $publication->delete();

        return redirect()->route('admin.publications.index')->with('success', 'প্রকাশনা মুছে ফেলা হয়েছে (Publication deleted).');
    }
}
