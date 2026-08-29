@extends('layouts.public')

@section('title', '৪১৯ - সেশনের মেয়াদ শেষ | ' . ($siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী'))

@section('content')
<section class="py-20 bg-primary min-h-[60vh] flex items-center">
    <div class="container-custom text-center max-w-2xl mx-auto">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-600 mb-6 border border-amber-200 dark:border-amber-800">
            <span class="text-4xl font-extrabold font-display">419</span>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-accent-2 mb-4">
            সেশনের মেয়াদ উত্তীর্ণ হয়েছে
        </h1>
        <p class="text-neutral-2 text-base md:text-lg mb-8 leading-relaxed">
            নিরাপত্তা কারণে পেজটির মেয়াদ শেষ হয়ে গেছে। অনুগ্রহ করে পেজটি রিফ্রেশ করুন এবং পুনরায় চেষ্টা করুন।
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <button onclick="window.location.reload();" class="btn-primary inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                <span>পেজ রিফ্রেশ করুন</span>
            </button>
            <a href="{{ route('home') }}" class="btn-outline inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>প্রধান পাতা</span>
            </a>
        </div>
    </div>
</section>
@endsection
