@extends('layouts.public')

@section('title', '৫০৩ - রক্ষণাবেক্ষণ চলছে | ' . ($siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী'))

@section('content')
<section class="py-20 bg-primary min-h-[60vh] flex items-center">
    <div class="container-custom text-center max-w-2xl mx-auto">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 mb-6 border border-blue-200 dark:border-blue-800">
            <span class="text-4xl font-extrabold font-display">503</span>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-accent-2 mb-4">
            ওয়েবসাইট রক্ষণাবেক্ষণ চলছে
        </h1>
        <p class="text-neutral-2 text-base md:text-lg mb-8 leading-relaxed">
            আমরা ওয়েবসাইটের মানোন্নয়নে কাজ করছি। সাময়িক অসুবিধার জন্য আন্তরিকভাবে দুঃখিত। অতি শীঘ্রই সাইটটি পুনরায় সচল হবে।
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <button onclick="window.location.reload();" class="btn-primary inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                <span>পুনরায় চেষ্টা করুন</span>
            </button>
        </div>
    </div>
</section>
@endsection
