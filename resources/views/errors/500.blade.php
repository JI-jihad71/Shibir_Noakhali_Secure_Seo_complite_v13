@extends('layouts.public')

@section('title', '৫০০ - সার্ভার ত্রুটি | ' . ($siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী'))

@section('content')
<section class="py-20 bg-primary min-h-[60vh] flex items-center">
    <div class="container-custom text-center max-w-2xl mx-auto">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 mb-6 border border-red-200 dark:border-red-800">
            <span class="text-4xl font-extrabold font-display">500</span>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-accent-2 mb-4">
            সার্ভারে অপ্রত্যাশিত ত্রুটি হয়েছে
        </h1>
        <p class="text-neutral-2 text-base md:text-lg mb-8 leading-relaxed">
            অনুরোধটি সম্পন্ন করার সময় অভ্যন্তরীণ সমস্যা দেখা দিয়েছে। আমাদের টেকনিক্যাল টিম বিষয়টি পর্যবেক্ষণ করছে। অনুগ্রহ করে কিছুক্ষণ পর আবার চেষ্টা করুন।
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="btn-primary inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>প্রধান পাতায় ফিরে যান</span>
            </a>
            <a href="{{ route('contact') }}" class="btn-outline inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>যোগাযোগ করুন</span>
            </a>
        </div>
    </div>
</section>
@endsection
