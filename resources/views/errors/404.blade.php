@extends('layouts.public')

@section('title', '৪০৪ - পৃষ্ঠাটি পাওয়া যায়নি | ' . ($siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী'))

@section('content')
<section class="py-20 bg-primary min-h-[60vh] flex items-center">
    <div class="container-custom text-center max-w-2xl mx-auto">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-accent-1/10 text-accent-1 mb-6 border border-accent-1/20">
            <span class="text-4xl font-extrabold font-display">404</span>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-accent-2 mb-4">
            পৃষ্ঠাটি খুঁজে পাওয়া যায়নি
        </h1>
        <p class="text-neutral-2 text-base md:text-lg mb-8 leading-relaxed">
            আপনি যে পৃষ্ঠাটি খুঁজছেন তা মুছে ফেলা হয়েছে, স্থানান্তরিত হয়েছে অথবা লিঙ্কটি ভুল। অনুগ্রহ করে প্রধান পাতায় ফিরে যান।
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
