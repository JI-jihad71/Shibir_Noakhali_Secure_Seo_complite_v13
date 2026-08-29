@extends('layouts.admin')

@section('title', 'অ্যালবাম ও ছবি ব্যবস্থাপনা')

@section('content')
<div class="space-y-8 max-w-5xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">অ্যালবাম ও ছবি ব্যবস্থাপনা</h1>
            <p class="text-sm text-neutral-2">"{{ $album->title }}" অ্যালবামের তথ্য ও ছবি পরিচালনা</p>
        </div>
        <a href="{{ route('admin.gallery.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; অ্যালবামে ফিরে যান
        </a>
    </div>

    <!-- Section 1: Edit Album Info -->
    <div class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        <h3 class="font-display text-lg font-bold text-accent border-b border-surface pb-3">অ্যালবাম তথ্য সম্পাদনা</h3>
        <form method="POST" action="{{ route('admin.gallery.update', $album->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">অ্যালবামের নাম (বাংলা) <span class="text-accent-2">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $album->title) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">Title (English)</label>
                    <input type="text" name="title_en" value="{{ old('title_en', $album->title_en) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">ইউআরএল স্লাগ (Slug) <span class="text-accent-2">*</span></label>
                    <input type="text" name="slug" value="{{ old('slug', $album->slug) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">ইভেন্টের তারিখ</label>
                    <input type="date" name="event_date" value="{{ old('event_date', $album->event_date ? $album->event_date->format('Y-m-d') : '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-info">কভার ছবি (Cover Image)</label>
                @if($album->cover_image)
                    <div class="flex items-center gap-3 p-2 bg-surface rounded-xs">
                        <img src="{{ storage_file_url($album->cover_image) }}" alt="" class="w-20 h-14 object-cover rounded-xs border border-accent/20">
                        <span class="text-xs text-info">বর্তমান কভার ছবি।</span>
                    </div>
                @endif
                <input type="file" name="cover_image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">বিবরণ</label>
                <textarea name="description" rows="2" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description', $album->description) }}</textarea>
            </div>

            <div>
                <button type="submit" class="bg-accent text-primary font-medium text-sm py-2 px-5 rounded-xs hover:bg-[#0c3154] transition-colors">
                    অ্যালবাম তথ্য আপডেট করুন
                </button>
            </div>
        </form>
    </div>

    <!-- Section 2: Upload Photos to Album -->
    <div class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        <h3 class="font-display text-lg font-bold text-accent border-b border-surface pb-3">অ্যালবামে নতুন ছবি আপলোড করুন</h3>
        <form method="POST" action="{{ route('admin.gallery.photos.store', $album->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">ছবি নির্বাচন করুন (একাধিক ছবি নির্বাচন সম্ভব) <span class="text-accent-2">*</span></label>
                <input type="file" name="photos[]" multiple accept="image/*" required class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">ছবির ক্যাপশন (বাংলা) <span class="text-xs text-neutral-2">(ঐচ্ছিক)</span></label>
                    <input type="text" name="caption" placeholder="ছবির বিবরণ বা ক্যাপশন" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">Caption (English)</label>
                    <input type="text" name="caption_en" placeholder="Caption in English" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>
            </div>

            <div>
                <button type="submit" class="bg-accent-1 text-primary font-medium text-sm py-2 px-6 rounded-xs hover:bg-[#138496] transition-colors">
                    ছবিগুলো আপলোড করুন
                </button>
            </div>
        </form>
    </div>

    <!-- Section 3: Album Photos Gallery -->
    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
        <div class="flex justify-between items-center border-b border-surface pb-3">
            <h3 class="font-display text-lg font-bold text-accent">এই অ্যালবামের ছবি সমূহ ({{ $album->photos->count() }} টি)</h3>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @forelse($album->photos as $photo)
                <div class="border border-surface rounded-xs overflow-hidden flex flex-col justify-between bg-neutral-1/20 group relative">
                    <img src="{{ storage_file_url($photo->image) }}" alt="" class="w-full h-32 object-cover">
                    <div class="p-2 text-xs">
                        <p class="font-medium text-info truncate">{{ $photo->caption ?: 'ক্যাপশন নেই' }}</p>
                    </div>
                    <div class="p-2 pt-0 flex justify-end">
                        <form action="{{ route('admin.gallery.photos.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('এই ছবিটি মুছে ফেলতে চান?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-accent-2 hover:bg-rose-50 px-2 py-0.5 rounded font-medium">
                                মুছে ফেলুন
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-neutral-2">
                    এই অ্যালবামে এখনও কোন ছবি যোগ করা হয়নি।
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
