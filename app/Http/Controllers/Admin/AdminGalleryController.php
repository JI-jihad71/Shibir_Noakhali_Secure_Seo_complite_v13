<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminGalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::withCount('photos')->latest()->paginate(10);
        return view('admin.gallery.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:gallery_albums,slug',
            'description' => 'nullable|string',
            'event_date' => 'nullable|date',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        }

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('gallery/covers', 'public');
            $validated['cover_image'] = $path;
        }

        $album = GalleryAlbum::create($validated);

        return redirect()->route('admin.gallery.edit', $album->id)->with('success', 'অ্যালবাম তৈরি হয়েছে। এখন ছবি যুক্ত করুন (Album created. Add photos now).');
    }

    public function edit(GalleryAlbum $gallery)
    {
        $gallery->load('photos');
        return view('admin.gallery.edit', ['album' => $gallery]);
    }

    public function update(Request $request, GalleryAlbum $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:gallery_albums,slug,' . $gallery->id,
            'description' => 'nullable|string',
            'event_date' => 'nullable|date',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($gallery->cover_image && Storage::disk('public')->exists($gallery->cover_image)) {
                Storage::disk('public')->delete($gallery->cover_image);
            }
            $path = $request->file('cover_image')->store('gallery/covers', 'public');
            $validated['cover_image'] = $path;
        }

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'অ্যালবাম আপডেট করা হয়েছে (Album updated).');
    }

    public function destroy(GalleryAlbum $gallery)
    {
        foreach ($gallery->photos as $photo) {
            if (Storage::disk('public')->exists($photo->image)) {
                Storage::disk('public')->delete($photo->image);
            }
        }
        if ($gallery->cover_image && Storage::disk('public')->exists($gallery->cover_image)) {
            Storage::disk('public')->delete($gallery->cover_image);
        }
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'অ্যালবাম মুছে ফেলা হয়েছে (Album deleted).');
    }

    public function addPhotos(Request $request, GalleryAlbum $gallery)
    {
        $request->validate([
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'caption' => 'nullable|string|max:255',
            'caption_en' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('photos')) {
            $currentOrder = $gallery->photos()->max('display_order') ?? 0;
            foreach ($request->file('photos') as $file) {
                $currentOrder++;
                $path = $file->store('gallery/photos', 'public');
                GalleryPhoto::create([
                    'gallery_album_id' => $gallery->id,
                    'image' => $path,
                    'caption' => $request->caption,
                    'caption_en' => $request->caption_en,
                    'display_order' => $currentOrder,
                ]);
            }
        }

        return redirect()->route('admin.gallery.edit', $gallery->id)->with('success', 'ছবি আপলোড সম্পন্ন হয়েছে (Photos uploaded successfully).');
    }

    public function deletePhoto(GalleryPhoto $photo)
    {
        $albumId = $photo->gallery_album_id;
        if (Storage::disk('public')->exists($photo->image)) {
            Storage::disk('public')->delete($photo->image);
        }
        $photo->delete();

        return redirect()->route('admin.gallery.edit', $albumId)->with('success', 'ছবি মুছে ফেলা হয়েছে (Photo deleted).');
    }
}
