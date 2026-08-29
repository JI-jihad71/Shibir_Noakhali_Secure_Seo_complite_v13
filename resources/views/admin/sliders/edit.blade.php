@extends('layouts.admin')

@section('title', 'স্লাইডার সম্পাদনা')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">স্লাইড সম্পাদনা</h1>
            <p class="text-sm text-neutral-2">হোমপেজের ব্যানার স্লাইডারের তথ্য ও ছবি আপডেট করুন</p>
        </div>
        <a href="{{ route('admin.sliders.index') }}" class="inline-flex items-center gap-1 text-sm text-accent hover:text-accent-1 font-medium transition-colors no-underline">
            &larr; স্লাইডার তালিকায় ফিরুন
        </a>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.sliders.update', $slider) }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PATCH')

        <!-- Current Image & New Image Upload -->
        <div class="space-y-3">
            <label class="block text-sm font-semibold text-accent">
                বর্তমান স্লাইডার ছবি
            </label>
            <div class="w-full max-w-md h-36 rounded overflow-hidden border border-surface bg-surface">
                <img src="{{ storage_file_url($slider->image_path) }}" alt="{{ $slider->title ?? 'Slide' }}" class="w-full h-full object-cover">
            </div>

            <label for="image" class="block text-sm font-semibold text-accent pt-2">
                নতুন ছবি আপলোড করুন <span class="text-xs font-normal text-neutral-2">(পরিবর্তন না করতে চাইলে খালি রাখুন)</span>
            </label>
            <div class="border-2 border-dashed border-surface rounded-xs p-4 text-center hover:border-accent/40 transition-colors">
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm text-neutral-2 file:mr-4 file:py-2 file:px-4 file:rounded-xs file:border-0 file:text-sm file:font-semibold file:bg-accent file:text-primary hover:file:bg-[#0c3154] cursor-pointer">
                <p class="text-xs text-neutral-2 mt-2">প্রস্তাবিত সাইজ: ১৯২০×৮০০ পিক্সেল (2.4:1 অনুপাত), সর্বোচ্চ ৪ MB, JPG/PNG/WebP</p>
            </div>
            <div id="image-preview" class="hidden mt-3">
                <p class="text-xs font-semibold text-accent mb-1">নতুন ছবির প্রিভিউ:</p>
                <div class="w-full max-h-48 rounded overflow-hidden border border-surface bg-surface">
                    <img id="preview-img" src="" alt="Preview" class="w-full h-full object-cover">
                </div>
            </div>
            @error('image')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Titles (BN & EN) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="title" class="block text-sm font-semibold text-accent mb-1">
                    শিরোনাম (বাংলা)
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $slider->title) }}" placeholder="যেমন: নতুন দিনের প্রত্যয়" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('title')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="title_en" class="block text-sm font-semibold text-accent mb-1">
                    শিরোনাম (ইংরেজি)
                </label>
                <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $slider->title_en) }}" placeholder="e.g. A New Dawn" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('title_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Subtitles (BN & EN) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="subtitle" class="block text-sm font-semibold text-accent mb-1">
                    উপ-শিরোনাম / বার্তা (বাংলা)
                </label>
                <textarea name="subtitle" id="subtitle" rows="2" placeholder="স্লাইডারের সংক্ষিপ্ত বিবরণ বা বার্তা..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('subtitle', $slider->subtitle) }}</textarea>
                @error('subtitle')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="subtitle_en" class="block text-sm font-semibold text-accent mb-1">
                    উপ-শিরোনাম / বার্তা (ইংরেজি)
                </label>
                <textarea name="subtitle_en" id="subtitle_en" rows="2" placeholder="Brief description or message..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('subtitle_en', $slider->subtitle_en) }}</textarea>
                @error('subtitle_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Button Text & Link -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="button_text" class="block text-sm font-semibold text-accent mb-1">
                    বাটন টেক্সট (বাংলা)
                </label>
                <input type="text" name="button_text" id="button_text" value="{{ old('button_text', $slider->button_text) }}" placeholder="যেমন: বিস্তারিত জানুন" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('button_text')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="button_text_en" class="block text-sm font-semibold text-accent mb-1">
                    বাটন টেক্সট (ইংরেজি)
                </label>
                <input type="text" name="button_text_en" id="button_text_en" value="{{ old('button_text_en', $slider->button_text_en) }}" placeholder="e.g. Learn More" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('button_text_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="button_link" class="block text-sm font-semibold text-accent mb-1">
                    বাটন লিংক (URL)
                </label>
                <input type="text" name="button_link" id="button_link" value="{{ old('button_link', $slider->button_link) }}" placeholder="যেমন: /about অথবা https://..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('button_link')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Order & Schedule Dates -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-surface">
            <div>
                <label for="display_order" class="block text-sm font-semibold text-accent mb-1">
                    প্রদর্শন ক্রম (Display Order)
                </label>
                <input type="number" name="display_order" id="display_order" value="{{ old('display_order', $slider->display_order) }}" min="0" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                <span class="text-[11px] text-neutral-2">ছোট সংখ্যা আগে দেখাবে</span>
                @error('display_order')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="start_date" class="block text-sm font-semibold text-accent mb-1">
                    প্রদর্শন শুরুর তারিখ
                </label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $slider->start_date?->format('Y-m-d')) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                <span class="text-[11px] text-neutral-2">খালি রাখলে অবিলম্বে শুরু হবে</span>
                @error('start_date')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="end_date" class="block text-sm font-semibold text-accent mb-1">
                    প্রদর্শন শেষের তারিখ
                </label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $slider->end_date?->format('Y-m-d')) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                <span class="text-[11px] text-neutral-2">খালি রাখলে স্বয়ংক্রিয়ভাবে শেষ হবে না</span>
                @error('end_date')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Active Checkbox -->
        <div class="pt-2 border-t border-surface">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent w-4 h-4">
                <span class="text-sm font-semibold text-accent">স্লাইডারটি সক্রিয় রাখুন</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface">
            <a href="{{ route('admin.sliders.index') }}" class="bg-surface text-accent text-sm py-2 px-4 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                বাতিল
            </a>
            <button type="submit" class="bg-accent text-primary text-sm font-semibold py-2 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                স্লাইডার আপডেট করুন
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('image')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('preview-img').src = evt.target.result;
                document.getElementById('image-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
