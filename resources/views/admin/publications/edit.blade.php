@extends('layouts.admin')

@section('title', 'প্রকাশনা সম্পাদনা')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">প্রকাশনা সম্পাদনা</h1>
            <p class="text-sm text-neutral-2">বইয়ের শিরোনাম, ফাইল বা কভার ছবি হালনাগাদ করুন</p>
        </div>
        <a href="{{ route('admin.publications.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.publications.update', $publication->id) }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Bengali Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">বই বা প্রকাশনার নাম (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="title" value="{{ old('title', $publication->title) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- English Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Title (English)</label>
                <input type="text" name="title_en" value="{{ old('title_en', $publication->title_en) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Slug -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ইউআরএল স্লাগ (Slug) <span class="text-accent-2">*</span></label>
            <input type="text" name="slug" value="{{ old('slug', $publication->slug) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- PDF File Upload -->
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-info">পিডিএফ ফাইল (PDF File)</label>
                <div class="text-xs text-info p-2 bg-surface rounded-xs">
                    বর্তমান ফাইল: <a href="{{ storage_file_url($publication->file_path) }}" target="_blank" class="text-accent underline font-semibold">ডাউনলোড / দেখুন</a> ({{ $publication->file_size }})
                </div>
                <input type="file" name="file" accept="application/pdf" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Cover Image -->
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-info">কভার ছবি (Cover Image)</label>
                @if($publication->cover_image)
                    <div class="flex items-center gap-3 p-2 bg-surface rounded-xs">
                        <img src="{{ storage_file_url($publication->cover_image) }}" alt="" class="w-10 h-14 object-cover rounded-xs border border-accent/20">
                        <span class="text-xs text-info">বর্তমান কভার ছবি যুক্ত আছে।</span>
                    </div>
                @endif
                <input type="file" name="cover_image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Bengali Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">সংক্ষিপ্ত বিবরণ (বাংলা)</label>
            <textarea name="description" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description', $publication->description) }}</textarea>
        </div>

        <!-- English Description -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">Description (English)</label>
            <textarea name="description_en" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('description_en', $publication->description_en) }}</textarea>
        </div>

        <!-- Publish toggle -->
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $publication->is_published) ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent">
            <label for="is_published" class="text-sm font-medium text-info">ওয়েবসাইটে প্রকাশের জন্য উন্মুক্ত রাখুন (Published)</label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                আপডেট সংরক্ষণ করুন
            </button>
            <a href="{{ route('admin.publications.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
