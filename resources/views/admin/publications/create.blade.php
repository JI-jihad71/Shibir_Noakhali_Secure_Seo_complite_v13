@extends('layouts.admin')

@section('title', 'নতুন প্রকাশনা যোগ করুন')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নতুন প্রকাশনা যোগ</h1>
            <p class="text-sm text-neutral-2">ওয়েবসাইটে ডাউনলোডের জন্য পিডিএফ বই বা নির্দেশিকা আপলোড করুন</p>
        </div>
        <a href="{{ route('admin.publications.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.publications.store') }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Bengali Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">বই বা প্রকাশনার নাম (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- English Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Title (English)</label>
                <input type="text" name="title_en" value="{{ old('title_en') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Slug -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ইউআরএল স্লাগ (Slug)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" placeholder="e.g. shibir-guide-2026" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- PDF File Upload -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">পিডিএফ ফাইল (PDF File) <span class="text-accent-2">*</span> <span class="text-xs text-neutral-2">(Max: 20MB)</span></label>
                <input type="file" name="file" accept="application/pdf" required class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Cover Image -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">কভার ছবি (Cover Image) <span class="text-xs text-neutral-2">(Max: 2MB)</span></label>
                <input type="file" name="cover_image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Bengali Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">সংক্ষিপ্ত বিবরণ (বাংলা)</label>
            <textarea name="description" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description') }}</textarea>
        </div>

        <!-- English Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">Description (English)</label>
            <textarea name="description_en" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description_en') }}</textarea>
        </div>

        <!-- Publish toggle -->
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent">
            <label for="is_published" class="text-sm font-medium text-info">ওয়েবসাইটে প্রকাশের জন্য উন্মুক্ত রাখুন (Published)</label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                প্রকাশনা সংরক্ষণ করুন
            </button>
            <a href="{{ route('admin.publications.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
