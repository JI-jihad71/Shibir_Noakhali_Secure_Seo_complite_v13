@extends('layouts.public')

@section('title', 'বাংলাদেশ ইসলামী ছাত্রশিবির — ছাত্রশিবির নোয়াখালী দক্ষিণ')

@section('content')
<!-- Hero Section (Navy Background, AbuSayed / SolaimanLipi Display, White Text) -->
<section class="bg-accent text-primary pt-band pb-band border-b border-accent">
    <div class="container-custom text-center space-y-md">
        <span class="inline-block font-body text-caption uppercase bg-accent-1 text-primary px-3 py-1 rounded-none tracking-wider font-bold">
            ছাত্রশিবির নোয়াখালী দক্ষিণ
        </span>
        <h1 class="font-display text-display-md md:text-display-lg lg:text-display-xl text-primary font-normal leading-tight tracking-normal">
            জ্ঞান, চরিত্র ও বিপ্লবের কাফেলা
        </h1>
        <p class="font-body text-body-lg-loose text-surface max-w-2xl mx-auto">
            আল্লাহর সন্তুষ্টি অর্জনের লক্ষ্যে সৎ, দক্ষ ও দেশপ্রেমিক নাগরিক তৈরিতে কাজ করে যাচ্ছে বাংলাদেশ ইসলামী ছাত্রশিবির।
        </p>
        <div class="flex flex-wrap justify-center items-center gap-sm pt-xs">
            <x-btn-white-cta href="{{ url('/membership') }}">
                সদস্যপদ আবেদন করুন
            </x-btn-white-cta>
            <x-btn-accent href="{{ url('/about') }}">
                পরিচিতি জানুন
            </x-btn-accent>
            <x-btn-filled href="{{ url('/contact') }}">
                যোগাযোগ করুন
            </x-btn-filled>
        </div>
    </div>
</section>

<!-- Color Blocked Surface Band: Reusable Components Showcase & Breakpoint Test -->
<section class="bg-surface py-section">
    <div class="container-custom">
        <div class="text-center mb-xl">
            <h2 class="font-display text-heading text-info">
                ডিজাইন টোকেন ও কম্পোনেন্ট যাচাইকরণ
            </h2>
            <p class="font-body text-body-md text-info/80">
                ডিজাইন টোকেন ও ব্রেকপয়েন্ট অনুযায়ী কার্ড, বাটন এবং গ্রিড লেআউট
            </p>
        </div>

        <!-- 1/2/2/4/4 Responsive Grid Test -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-lg">
            <!-- Card 1: Default Card -->
            <x-card class="p-lg">
                <div class="w-10 h-10 bg-accent text-primary flex items-center justify-center rounded-xs mb-sm font-bold">
                    ১
                </div>
                <h3 class="font-display text-lg font-bold text-accent mb-xs">ডিফল্ট কার্ড</h3>
                <p class="font-body text-body-md text-info mb-md">
                    হোয়াইট ব্যাকগ্রাউন্ড, সারফেস বর্ডার এবং নো-শ্যাডো ফ্ল্যাট কালার ব্লকিং।
                </p>
                <x-btn-filled href="#">বিস্তারিত &rarr;</x-btn-filled>
            </x-card>

            <!-- Card 2: Small Accent Border Card -->
            <x-card-sm>
                <div class="w-10 h-10 bg-accent-1 text-primary flex items-center justify-center rounded-xs mb-sm font-bold">
                    ২
                </div>
                <h3 class="font-display text-lg font-bold text-accent mb-xs">অ্যাকসেন্ট বর্ডার কার্ড</h3>
                <p class="font-body text-body-md text-info mb-md">
                    সায়ান বর্ডার, ১২ পিক্সেল রেডিয়াস বিশিষ্ট কম্প্যাক্ট হাইলাইট কার্ড।
                </p>
                <x-btn-accent href="#">দেখুন &rarr;</x-btn-accent>
            </x-card-sm>

            <!-- Card 3: Link Card -->
            <x-link-card href="{{ url('/publications') }}">
                <div class="flex items-center justify-between mb-sm">
                    <span class="font-display text-lg font-bold">লিঙ্ক কার্ড প্যাটার্ন</span>
                    <span class="text-accent text-xl">&rarr;</span>
                </div>
                <p class="font-body text-body-md text-accent/80">
                    সারফেস কালার ব্যাকগ্রাউন্ড ও সাবটেল বর্ডার সহ ক্লিকেবল কন্টেইনার।
                </p>
            </x-link-card>

            <!-- Card 4: Ghost Button & Action Showcase -->
            <x-card class="p-lg">
                <div class="w-10 h-10 bg-neutral-1 text-on-primary flex items-center justify-center rounded-xs mb-sm font-bold">
                    ৪
                </div>
                <h3 class="font-display text-lg font-bold text-info mb-xs">ঘোস্ট বাটন</h3>
                <p class="font-body text-body-md text-info mb-md">
                    নিউট্রাল-১ ব্যাকগ্রাউন্ড ও ডার্ক টেক্সট সহ স্কয়ার-কর্নার বাটন।
                </p>
                <x-btn-ghost href="#">অ্যাকশন বাটন</x-btn-ghost>
            </x-card>
        </div>
    </div>
</section>

<!-- Surface Alt Alternating Rhythm Section -->
<section class="bg-surface-alt py-section">
    <div class="container-custom flex flex-col md:flex-row items-center justify-between gap-lg">
        <div class="space-y-xs">
            <h2 class="font-display text-heading text-accent">সারফেস-অল্ট অল্টারনেটিং ব্যান্ড</h2>
            <p class="font-body text-body-md text-on-primary">
                রঙের ব্লকিং ভিত্তিক গভীরতা স্তর — শ্যাডো ছাড়াই ভিজ্যুয়াল রিদম তৈরি করে।
            </p>
        </div>
        <x-btn-filled href="{{ url('/membership') }}">
            সদস্যপদ ফরম
        </x-btn-filled>
    </div>
</section>
@endsection
