@extends('layouts.admin')

@section('title', 'নতুন অ্যালবাম তৈরি')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নতুন অ্যালবাম তৈরি</h1>
            <p class="text-sm text-neutral-2">ছবি আপলোড করার পূর্বে একটি অ্যালবাম তৈরি করুন</p>
        </div>
        <a href="{{ route('admin.gallery.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf

        <!-- Bengali Title -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">অ্যালবামের নাম / শিরোনাম (বাংলা) <span class="text-accent-2">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- English Title -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">Album Title (English)</label>
            <input type="text" name="title_en" value="{{ old('title_en') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Event Date -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">ইভেন্টের তারিখ</label>
                <input type="date" name="event_date" value="{{ old('event_date', date('Y-m-d')) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Cover Image -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">কভার ছবি (Cover Image) <span class="text-xs text-neutral-2">(Max: 2MB)</span></label>
                <input type="file" name="cover_image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">বিবরণ (Description)</label>
            <textarea name="description" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description') }}</textarea>
        </div>

        <!-- Submit -->
        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                অ্যালবাম তৈরি ও ছবি যোগ করুন
            </button>
            <a href="{{ route('admin.gallery.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
