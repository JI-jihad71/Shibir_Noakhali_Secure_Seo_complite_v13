@extends('layouts.admin')

@section('title', 'কর্মসূচি সম্পাদনা')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">কর্মসূচি সম্পাদনা</h1>
            <p class="text-sm text-neutral-2">ইভেন্টের তারিখ, স্থান বা বিবরণ পরিবর্তন করুন</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.events.update', $event->id) }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Bengali Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">কর্মসূচির নাম (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- English Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Event Title (English)</label>
                <input type="text" name="title_en" value="{{ old('title_en', $event->title_en) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Event Date -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">কর্মসূচির তারিখ <span class="text-accent-2">*</span></label>
                <input type="date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Event Time -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">সময়</label>
                <input type="text" name="event_time" value="{{ old('event_time', $event->event_time) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Venue BN -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">স্থান / ভেন্যু (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="venue" value="{{ old('venue', $event->venue) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Venue EN -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Venue (English)</label>
                <input type="text" name="venue_en" value="{{ old('venue_en', $event->venue_en) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Slug -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ইউআরএল স্লাগ (Slug) <span class="text-accent-2">*</span></label>
            <input type="text" name="slug" value="{{ old('slug', $event->slug) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- Image Upload -->
        <div class="space-y-2">
            <label class="block text-sm font-semibold text-info">ব্যানার / ছবি (Image)</label>
            @if($event->image)
                <div class="flex items-center gap-3 p-2 bg-surface rounded-xs">
                    <img src="{{ storage_file_url($event->image) }}" alt="" class="w-20 h-14 object-cover rounded-xs border border-accent/20">
                    <span class="text-xs text-info">বর্তমান ছবি যুক্ত আছে। নতুন ছবি দিলে প্রতিস্থাপিত হবে।</span>
                </div>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- Bengali Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">কর্মসূচির বিস্তারিত বিবরণ (বাংলা)</label>
            <textarea name="description" rows="5" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description', $event->description) }}</textarea>
        </div>

        <!-- English Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">Description (English)</label>
            <textarea name="description_en" rows="4" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description_en', $event->description_en) }}</textarea>
        </div>

        <!-- Featured checkbox -->
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $event->is_featured) ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent">
            <label for="is_featured" class="text-sm font-medium text-info">মূলপাতায় বিশেষ কর্মসূচি হিসেবে হাইলাইট করুন (Featured Event)</label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                আপডেট সংরক্ষণ করুন
            </button>
            <a href="{{ route('admin.events.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
