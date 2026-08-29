<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSliderController extends Controller
{
    /**
     * Display a listing of the sliders.
     */
    public function index(Request $request)
    {
        $query = Slider::query();

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $sliders = $query->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new slider.
     */
    public function create()
    {
        $maxOrder = Slider::max('display_order') ?? 0;
        return view('admin.sliders.create', ['nextOrder' => $maxOrder + 1]);
    }

    /**
     * Store a newly created slider in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image'          => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'title'          => 'nullable|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'subtitle'       => 'nullable|string|max:500',
            'subtitle_en'    => 'nullable|string|max:500',
            'button_text'    => 'nullable|string|max:100',
            'button_text_en' => 'nullable|string|max:100',
            'button_link'    => 'nullable|string|max:255',
            'display_order'  => 'required|integer',
            'is_active'      => 'boolean',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sliders', 'public');
            $validated['image_path'] = $path;
        }

        Slider::create($validated);

        return redirect()->route('admin.sliders.index')->with('success', 'নতুন স্লাইড সফলভাবে যুক্ত হয়েছে (Slider added successfully).');
    }

    /**
     * Show the form for editing the specified slider.
     */
    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified slider in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $validated = $request->validate([
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'title'          => 'nullable|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'subtitle'       => 'nullable|string|max:500',
            'subtitle_en'    => 'nullable|string|max:500',
            'button_text'    => 'nullable|string|max:100',
            'button_text_en' => 'nullable|string|max:100',
            'button_link'    => 'nullable|string|max:255',
            'display_order'  => 'required|integer',
            'is_active'      => 'boolean',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            // Delete previous image if exists
            if ($slider->image_path && Storage::disk('public')->exists($slider->image_path)) {
                Storage::disk('public')->delete($slider->image_path);
            }
            $path = $request->file('image')->store('sliders', 'public');
            $validated['image_path'] = $path;
        }

        $slider->update($validated);

        return redirect()->route('admin.sliders.index')->with('success', 'স্লাইডের তথ্য সফলভাবে সংরক্ষিত হয়েছে (Slider updated successfully).');
    }

    /**
     * Remove the specified slider from storage.
     */
    public function destroy(Slider $slider)
    {
        if ($slider->image_path && Storage::disk('public')->exists($slider->image_path)) {
            Storage::disk('public')->delete($slider->image_path);
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'স্লাইডটি সফলভাবে মুছে ফেলা হয়েছে (Slider deleted).');
    }

    /**
     * Quick toggle active status.
     */
    public function toggle(Slider $slider)
    {
        $slider->update(['is_active' => !$slider->is_active]);

        return back()->with('success', 'স্লাইডের স্ট্যাটাস পরিবর্তন হয়েছে (Status updated).');
    }
}
