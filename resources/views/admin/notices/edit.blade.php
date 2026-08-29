@extends('layouts.admin')

@section('title', 'নোটিশ সম্পাদনা')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নোটিশ সম্পাদনা</h1>
            <p class="text-sm text-neutral-2">নোটিশের বিবরণ, সময়সূচি বা স্ট্যাটাস পরিবর্তন করুন</p>
        </div>
        <a href="{{ route('admin.notices.index') }}" class="inline-flex items-center gap-1 text-sm text-accent hover:text-accent-1 font-medium transition-colors no-underline">
            &larr; নোটিশ তালিকায় ফিরুন
        </a>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.notices.update', $notice) }}" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PATCH')

        <!-- Titles (BN & EN) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="title" class="block text-sm font-semibold text-accent mb-1">
                    নোটিশ শিরোনাম (বাংলা) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $notice->title) }}" placeholder="যেমন: জেলা শাখার বার্ষিক সম্মেলন অনুষ্ঠিত হবে" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" required>
                @error('title')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="title_en" class="block text-sm font-semibold text-accent mb-1">
                    নোটিশ শিরোনাম (ইংরেজি)
                </label>
                <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $notice->title_en) }}" placeholder="e.g. Annual District Conference Announced" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('title_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Content/Description (BN & EN) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="content" class="block text-sm font-semibold text-accent mb-1">
                    বিস্তারিত বিবরণ / বার্তা (বাংলা)
                </label>
                <textarea name="content" id="content" rows="3" placeholder="নোটিশের সংক্ষিপ্ত বার্তা বা দিকনির্দেশনা..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('content', $notice->content) }}</textarea>
                @error('content')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="content_en" class="block text-sm font-semibold text-accent mb-1">
                    বিস্তারিত বিবরণ / বার্তা (ইংরেজি)
                </label>
                <textarea name="content_en" id="content_en" rows="3" placeholder="Brief notice content or message..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('content_en', $notice->content_en) }}</textarea>
                @error('content_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Link -->
        <div>
            <label for="link" class="block text-sm font-semibold text-accent mb-1">
                লিংক / URL <span class="text-xs font-normal text-neutral-2">(নোটিশে ক্লিক করলে যে পেজ বা লিংকে যাবে)</span>
            </label>
            <input type="text" name="link" id="link" value="{{ old('link', $notice->link) }}" placeholder="যেমন: /events অথবা https://..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            @error('link')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Schedule Datetimes -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-surface">
            <div>
                <label for="publish_at" class="block text-sm font-semibold text-accent mb-1">
                    প্রকাশনার সময় (Publish At)
                </label>
                <input type="datetime-local" name="publish_at" id="publish_at" value="{{ old('publish_at', $notice->publish_at?->format('Y-m-d\TH:i')) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                <span class="text-[11px] text-neutral-2">খালি রাখলে অবিলম্বে শুরু হবে</span>
                @error('publish_at')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="expires_at" class="block text-sm font-semibold text-accent mb-1">
                    মেয়াদ শেষের সময় (Expires At)
                </label>
                <input type="datetime-local" name="expires_at" id="expires_at" value="{{ old('expires_at', $notice->expires_at?->format('Y-m-d\TH:i')) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                <span class="text-[11px] text-neutral-2">খালি রাখলে স্বয়ংক্রিয়ভাবে শেষ হবে না</span>
                @error('expires_at')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Checkboxes: Important & Active -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-surface">
            <div class="p-3 bg-rose-50/60 border border-rose-100 rounded-xs">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_important" value="1" {{ old('is_important', $notice->is_important) ? 'checked' : '' }} class="rounded border-rose-300 text-rose-600 focus:ring-rose-500 w-4 h-4">
                    <div>
                        <span class="text-sm font-bold text-rose-700">জরুরি নোটিশ হিসেবে চিহ্নিত করুন</span>
                        <p class="text-[11px] text-rose-600">হোমপেজে লাল ব্যাকগ্রাউন্ড ও অ্যানিমেশনের সাথে প্রদর্শিত হবে</p>
                    </div>
                </label>
            </div>
            <div class="p-3 bg-neutral-1 border border-surface rounded-xs flex items-center">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $notice->is_active) ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent w-4 h-4">
                    <div>
                        <span class="text-sm font-semibold text-accent">নোটিশটি সক্রিয় রাখুন</span>
                        <p class="text-[11px] text-neutral-2">ওয়েবসাইটে দৃশ্যমান হবে</p>
                    </div>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface">
            <a href="{{ route('admin.notices.index') }}" class="bg-surface text-accent text-sm py-2 px-4 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                বাতিল
            </a>
            <button type="submit" class="bg-accent text-primary text-sm font-semibold py-2 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                নোটিশ আপডেট করুন
            </button>
        </div>
    </form>
</div>
@endsection
