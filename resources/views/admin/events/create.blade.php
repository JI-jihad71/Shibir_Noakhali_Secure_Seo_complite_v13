@extends('layouts.admin')

@section('title', 'নতুন কর্মসূচি যোগ করুন')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নতুন কর্মসূচি যোগ</h1>
            <p class="text-sm text-neutral-2">জেলা বা থানা শাখার ইভেন্টের তথ্য পূরণ করুন</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Bengali Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">কর্মসূচির নাম (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- English Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Event Title (English)</label>
                <input type="text" name="title_en" value="{{ old('title_en') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Event Date -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">কর্মসূচির তারিখ <span class="text-accent-2">*</span></label>
                <input type="date" name="event_date" value="{{ old('event_date', date('Y-m-d')) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Event Time -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">সময় (e.g. সকাল ৯:০০ টা)</label>
                <input type="text" name="event_time" value="{{ old('event_time') }}" placeholder="সকাল ১০:০০ টা" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Venue BN -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">স্থান / ভেন্যু (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="venue" value="{{ old('venue') }}" required placeholder="e.g. মাইজদী কোর্ট মিলনায়তন" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Venue EN -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Venue (English)</label>
                <input type="text" name="venue_en" value="{{ old('venue_en') }}" placeholder="e.g. Maijdee Court Auditorium" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Custom Slug -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ইউআরএল স্লাগ (Slug) <span class="text-xs text-neutral-2">(খালি রাখলে স্বয়ংক্রিয় তৈরি হবে)</span></label>
            <input type="text" name="slug" value="{{ old('slug') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- Image Upload -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ব্যানার / ছবি (Image) <span class="text-xs text-neutral-2">(Max: 2MB)</span></label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- Bengali Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">কর্মসূচির বিস্তারিত বিবরণ (বাংলা)</label>
            <textarea name="description" rows="5" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description') }}</textarea>
        </div>

        <!-- English Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">Description (English)</label>
            <textarea name="description_en" rows="4" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description_en') }}</textarea>
        </div>

        <!-- Featured checkbox -->
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent">
            <label for="is_featured" class="text-sm font-medium text-info">মূলপাতায় বিশেষ কর্মসূচি হিসেবে হাইলাইট করুন (Featured Event)</label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                কর্মসূচি সংরক্ষণ করুন
            </button>
            <a href="{{ route('admin.events.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
