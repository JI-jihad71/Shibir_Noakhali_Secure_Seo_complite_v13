@extends('layouts.admin')

@section('title', 'সংবাদ সম্পাদনা')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">সংবাদ সম্পাদনা</h1>
            <p class="text-sm text-neutral-2">সংবাদটির তথ্য ও ছবি হালনাগাদ করুন</p>
        </div>
        <a href="{{ route('admin.news.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.news.update', $news->id) }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Bengali Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">শিরোনাম (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- English Title -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Title (English)</label>
                <input type="text" name="title_en" value="{{ old('title_en', $news->title_en) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Category -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">ক্যাটাগরি <span class="text-accent-2">*</span></label>
                <select name="category" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $news->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">স্ট্যাটাস <span class="text-accent-2">*</span></label>
                <select name="status" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>প্রকাশিত (Published)</option>
                    <option value="draft" {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>খসড়া (Draft)</option>
                </select>
            </div>

            <!-- Published Date -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">প্রকাশের সময়</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Slug -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ইউআরএল স্লাগ (Slug) <span class="text-accent-2">*</span></label>
            <input type="text" name="slug" value="{{ old('slug', $news->slug) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- Featured Image -->
        <div class="space-y-2">
            <label class="block text-sm font-semibold text-info">ফিচার্ড ছবি (Featured Image)</label>
            @if($news->featured_image)
                <div class="flex items-center gap-3 p-2 bg-surface rounded-xs">
                    <img src="{{ storage_file_url($news->featured_image) }}" alt="" class="w-20 h-14 object-cover rounded-xs border border-accent/20">
                    <span class="text-xs text-info">বর্তমান ছবি সংযুক্ত আছে। নতুন ছবি আপলোড করলে পুরনোটি প্রতিস্থাপিত হবে।</span>
                </div>
            @endif
            <input type="file" name="featured_image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- Bengali Excerpt -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">সংক্ষিপ্ত বিবরণ / সারসংক্ষেপ (বাংলা)</label>
            <textarea name="excerpt" rows="2" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('excerpt', $news->excerpt) }}</textarea>
        </div>

        <!-- English Excerpt -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">Short Excerpt (English)</label>
            <textarea name="excerpt_en" rows="2" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('excerpt_en', $news->excerpt_en) }}</textarea>
        </div>

        <!-- Bengali Body -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">মূল সংবাদ / বিস্তারিত (বাংলা) <span class="text-accent-2">*</span></label>
            <textarea name="body" rows="8" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('body', $news->body) }}</textarea>
        </div>

        <!-- English Body -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">Full Content (English)</label>
            <textarea name="body_en" rows="6" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('body_en', $news->body_en) }}</textarea>
        </div>

        <!-- SEO Metadata -->
        <div class="border-t border-surface pt-4 space-y-4">
            <h3 class="text-sm font-bold text-accent">এসইও মেটাডাটা (SEO Metadata)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-info">মেটা টাইটেল (Meta Title)</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $news->meta_title) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-info">মেটা ডেসক্রিপশন (Meta Description)</label>
                    <input type="text" name="meta_description" value="{{ old('meta_description', $news->meta_description) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                আপডেট সংরক্ষণ করুন
            </button>
            <a href="{{ route('admin.news.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
