@extends('layouts.public')

@section('title', '৪০৩ - অননুমোদিত প্রবেশাধিকার | ' . ($siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী'))

@section('content')
<section class="py-20 bg-primary min-h-[60vh] flex items-center">
    <div class="container-custom text-center max-w-2xl mx-auto">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 mb-6 border border-red-200 dark:border-red-800">
            <span class="text-4xl font-extrabold font-display">403</span>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-accent-2 mb-4">
            অননুমোদিত প্রবেশাধিকার
        </h1>
        <p class="text-neutral-2 text-base md:text-lg mb-8 leading-relaxed">
            এই অংশে প্রবেশের জন্য আপনার প্রয়োজনীয় অনুমতি নেই। নিরাপত্তা জনিত কারণে অনুরোধটি প্রত্যাখ্যান করা হয়েছে।
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>প্রধান পাতায় ফিরে যান</span>
            </a>
            <a href="{{ route('login') }}" class="btn-outline inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                <span>অ্যাডমিন লগইন</span>
            </a>
        </div>
    </div>
</section>
@endsection
