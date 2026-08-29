@extends('layouts.public')

@php
    $isEn = app()->getLocale() === 'en';

    // Header section
    $headerTagline = \App\Models\SiteSetting::get($isEn ? 'about_header_tagline_en' : 'about_header_tagline_bn')
        ?: ($isEn ? 'Identity & Objectives' : 'পরিচিতি ও উদ্দেশ্য');

    $pageTitle = \App\Models\SiteSetting::get($isEn ? 'about_title_en' : 'about_title_bn')
        ?: ($isEn ? 'About Us' : 'আমাদের সম্পর্কে');

    $pageSubtitle = \App\Models\SiteSetting::get($isEn ? 'about_subtitle_en' : 'about_subtitle_bn')
        ?: ($isEn ? 'History, mission, vision, and principles of Bangladesh Islami Chhatrashibir Noakhali District' : 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণের ইতিহাস, লক্ষ্য, উদ্দেশ্য ও মূলনীতি');

    // Intro section
    $introTitle = \App\Models\SiteSetting::get($isEn ? 'about_intro_title_en' : 'about_intro_title_bn')
        ?: ($isEn ? 'Organizational Identity' : 'সংগঠনের মূল পরিচয়');

    $introBody = \App\Models\SiteSetting::get($isEn ? 'about_intro_body_en' : 'about_intro_body_bn')
        ?: ($isEn ? 'Bangladesh Islami Chhatrashibir is an ideological student organization founded on 6 February 1977 at the Central Mosque of the University of Dhaka. Our core mission is to develop moral character, foster intellectual growth, and cultivate honest, skilled, and patriotic leadership among students in the light of Islamic values.' : 'বাংলাদেশ ইসলামী ছাত্রশিবির একটি আদর্শিক ছাত্র সংগঠন। ১৯৭৭ সালের ৬ ফেব্রুয়ারি ঢাকা বিশ্ববিদ্যালয়ের কেন্দ্রীয় জামে মসজিদ থেকে এই কাফেলার ঐতিহাসিক যাত্রা শুরু হয়। ইসলামী জীবনব্যবস্থার আলোকে শিক্ষার্থীদের নৈতিক চরিত্র গঠন, মেধা বিকাশ এবং সৎ, দক্ষ ও দেশপ্রেমিক নেতৃত্ব তৈরি করাই আমাদের মূল লক্ষ্য।');

    // 5-Point Program Header
    $programTagline = \App\Models\SiteSetting::get($isEn ? 'about_program_tagline_en' : 'about_program_tagline_bn')
        ?: ($isEn ? 'Methodology' : 'কর্মপদ্ধতি');

    $programTitle = \App\Models\SiteSetting::get($isEn ? 'about_program_title_en' : 'about_program_title_bn')
        ?: ($isEn ? '5-Point Program of Chhatrashibir' : 'ছাত্রশিবিরের ৫ দফা কর্মসূচি');

    // 5 Points
    $p1Title = \App\Models\SiteSetting::get($isEn ? 'about_p1_title_en' : 'about_p1_title_bn') ?: ($isEn ? 'Dawah (Invitation)' : 'দাওয়াত');
    $p1Desc = \App\Models\SiteSetting::get($isEn ? 'about_p1_desc_en' : 'about_p1_desc_bn') ?: ($isEn ? 'Conveying the comprehensive call of Islam to the general student community in universities, colleges, and madrasahs.' : 'বিশ্ববিদ্যালয়, কলেজ ও মাদরাসার সাধারণ ছাত্রসমাজের নিকট ইসলামের পূর্ণাঙ্গ আহ্বান পৌঁছে দেওয়া।');

    $p2Title = \App\Models\SiteSetting::get($isEn ? 'about_p2_title_en' : 'about_p2_title_bn') ?: ($isEn ? 'Organization' : 'সংগঠন');
    $p2Desc = \App\Models\SiteSetting::get($isEn ? 'about_p2_desc_en' : 'about_p2_desc_bn') ?: ($isEn ? 'Organizing those students who respond to this call within a disciplined organizational structure.' : 'যে সকল ছাত্র এই আহ্বানে সাড়া দেয়, তাদেরকে সংগঠনের সুশৃঙ্খল কাঠামোর মধ্যে সংগঠিত করা।');

    $p3Title = \App\Models\SiteSetting::get($isEn ? 'about_p3_title_en' : 'about_p3_title_bn') ?: ($isEn ? 'Training & Development' : 'প্রশিক্ষণ');
    $p3Desc = \App\Models\SiteSetting::get($isEn ? 'about_p3_desc_en' : 'about_p3_desc_bn') ?: ($isEn ? 'Arranging appropriate training for organized students to acquire Islamic knowledge, build character, and nurture intellect.' : 'সংগঠিত ছাত্রদের মধ্যে ইসলামী জ্ঞান অর্জন, চরিত্র গঠন এবং মেধার বিকাশ সাধনের লক্ষ্যে উপযুক্ত প্রশিক্ষণের ব্যবস্থা করা।');

    $p4Title = \App\Models\SiteSetting::get($isEn ? 'about_p4_title_en' : 'about_p4_title_bn') ?: ($isEn ? 'Islamic Education Movement & Student Welfare' : 'ইসলামী শিক্ষা আন্দোলন ও ছাত্র সমস্যা');
    $p4Desc = \App\Models\SiteSetting::get($isEn ? 'about_p4_desc_en' : 'about_p4_desc_bn') ?: ($isEn ? 'Leading movements for a value-based Islamic education system and advocating for students’ legitimate rights and welfare.' : 'নৈতিক মূল্যবোধভিত্তিক ইসলামী শিক্ষা ব্যবস্থা প্রবর্তনের আন্দোলন এবং শিক্ষার্থীদের ন্যায্য অধিকার ও সমস্যা সমাধানে নেতৃত্ব প্রদান।');

    $p5Title = \App\Models\SiteSetting::get($isEn ? 'about_p5_title_en' : 'about_p5_title_bn') ?: ($isEn ? 'Building an Ideal Society' : 'ইসলামী সমাজ বিনির্মাণ');
    $p5Desc = \App\Models\SiteSetting::get($isEn ? 'about_p5_desc_en' : 'about_p5_desc_bn') ?: ($isEn ? 'Contributing to the establishment of an exploitation-free and prosperous society based on divine laws and righteous governance.' : 'মানব রচিত মতবাদের ব্যর্থতা দূর করে আল্লাহর আইন ও সৎ লোকের শাসন প্রতিষ্ঠার মাধ্যমে একটি শোষণমুক্ত ও কল্যাণময় সমাজ গঠনে ভূমিকা রাখা।');

    // District Tradition & Activities
    $districtTitle = \App\Models\SiteSetting::get($isEn ? 'about_district_title_en' : 'about_district_title_bn')
        ?: ($isEn ? 'Traditions and Activities of Noakhali District Unit' : 'ছাত্রশিবির নোয়াখালী দক্ষিণের ঐতিহ্য ও কার্যক্রম');

    $districtBody = \App\Models\SiteSetting::get($isEn ? 'about_district_body_en' : 'about_district_body_bn')
        ?: ($isEn ? 'Islami Chhatrashibir is relentlessly working for the moral and intellectual nurturing of young students across all upazilas, thanas, municipalities, and university/college campuses in Noakhali district. In major institutions like NSTU, Noakhali Govt. College, and Maijdee Govt. College, creating leadership combining intellect and morality is our pledge.' : 'ছাত্রশিবির নোয়াখালী দক্ষিণের আওতাধীন সকল উপজেলা, থানা, পৌরসভা এবং বিশ্ববিদ্যালয়-কলেজ ক্যাম্পাসগুলোতে ইসলামী ছাত্রশিবির তরুণ শিক্ষার্থীদের নৈতিক ও বুদ্ধিবৃত্তিক পরিচর্যায় নিরলস কাজ করে যাচ্ছে। নোয়াখালী বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয় (নোবিপ্রবি), নোয়াখালী সরকারি কলেজ, মাইজদী সরকারি কলেজসহ সকল শিক্ষাপ্রতিষ্ঠানে মেধা ও নৈতিকতার সংমিশ্রণে নেতৃত্ব তৈরি আমাদের অঙ্গীকার।');

    // Mission & Vision
    $missionTitle = \App\Models\SiteSetting::get($isEn ? 'about_mission_title_en' : 'about_mission_title_bn')
        ?: ($isEn ? 'Our Mission (লক্ষ্য)' : 'আমাদের লক্ষ্য (Mission)');

    $missionDesc = \App\Models\SiteSetting::get($isEn ? 'about_mission_desc_en' : 'about_mission_desc_bn')
        ?: ($isEn ? 'To build the character and intellect of students based on Islamic values, and to produce skilled, honest, and patriotic leadership to serve humanity.' : 'ইসলামী মূল্যবোধের আলোকে শিক্ষার্থীদের নৈতিক চরিত্র ও মেধা বিকাশ করা এবং মানবতার সেবায় দক্ষ, সৎ ও দেশপ্রেমিক নেতৃত্ব তৈরি করা।');

    $visionTitle = \App\Models\SiteSetting::get($isEn ? 'about_vision_title_en' : 'about_vision_title_bn')
        ?: ($isEn ? 'Our Vision (দৃষ্টিভঙ্গি)' : 'আমাদের দৃষ্টিভঙ্গি (Vision)');

    $visionDesc = \App\Models\SiteSetting::get($isEn ? 'about_vision_desc_en' : 'about_vision_desc_bn')
        ?: ($isEn ? 'To establish a just, corruption-free, and prosperous Bangladesh where divine principles and the rule of righteous people prevail — creating a model for future generations.' : 'একটি ন্যায়বিচারভিত্তিক, দুর্নীতিমুক্ত ও সমৃদ্ধ বাংলাদেশ গড়ে তোলা, যেখানে আল্লাহর বিধান ও সৎ মানুষের শাসন প্রতিষ্ঠিত থাকবে — ভবিষ্যৎ প্রজন্মের জন্য একটি আদর্শ রাষ্ট্র গড়াই আমাদের দৃষ্টিভঙ্গি।');
@endphp

@section('title', $pageTitle . ' — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-br from-[#0c3358] via-[#114575] to-[#082038] text-white py-14 sm:py-20 relative overflow-hidden">
    <div class="container-custom text-center space-y-3 relative z-10">
        <span class="inline-block bg-white/10 text-sky-200 px-3.5 py-1 rounded-full text-xs font-semibold backdrop-blur-sm border border-white/15 uppercase tracking-wider">
            {{ $headerTagline }}
        </span>
        <h1 class="font-display text-3xl sm:text-4xl md:text-5xl font-bold text-white leading-tight">
            {{ $pageTitle }}
        </h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl mx-auto leading-relaxed">
            {{ $pageSubtitle }}
        </p>
    </div>
</section>

<!-- Content Body -->
<section class="bg-[#F8FAFC] py-12 sm:py-16">
    <div class="container-custom max-w-4xl space-y-10">
        <!-- Intro Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs hover:shadow-md transition-all">
            <h2 class="font-display text-2xl font-bold text-[#114575] flex items-center gap-2">
                <span class="w-2.5 h-6 bg-[#00B3F1] rounded-full inline-block"></span>
                <span>{{ $introTitle }}</span>
            </h2>
            <div class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                {{ $introBody }}
            </div>
        </div>

        <!-- Mission & Vision Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Mission -->
            <div class="bg-gradient-to-br from-[#114575] to-[#0c3358] text-white rounded-2xl p-7 space-y-4 shadow-md hover:shadow-lg transition-all relative overflow-hidden">
                <div class="flex items-center gap-3 relative z-10">
                    <div class="w-11 h-11 bg-white/15 rounded-xl flex items-center justify-center shrink-0 shadow-inner">
                        <svg class="w-6 h-6 text-[#00B3F1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-white">{{ $missionTitle }}</h3>
                </div>
                <div class="text-sm text-slate-200 leading-relaxed whitespace-pre-line relative z-10">
                    {{ $missionDesc }}
                </div>
            </div>

            <!-- Vision -->
            <div class="bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white rounded-2xl p-7 space-y-4 shadow-md hover:shadow-lg transition-all relative overflow-hidden">
                <div class="flex items-center gap-3 relative z-10">
                    <div class="w-11 h-11 bg-white/20 rounded-xl flex items-center justify-center shrink-0 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-white">{{ $visionTitle }}</h3>
                </div>
                <div class="text-sm text-white/95 leading-relaxed whitespace-pre-line relative z-10">
                    {{ $visionDesc }}
                </div>
            </div>
        </div>

        <!-- 5-Point Program (৫ দফা কর্মসূচি) -->
        <div class="space-y-6">
            <div class="text-center">
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-3 py-1 rounded-full mb-1.5">{{ $programTagline }}</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#114575]">{{ $programTitle }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 space-y-2.5 shadow-xs hover:shadow-md transition-all">
                    <div class="w-9 h-9 bg-[#114575] text-white rounded-xl flex items-center justify-center font-bold text-sm shadow-xs">১</div>
                    <h3 class="font-display text-lg font-bold text-[#114575]">{{ $p1Title }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $p1Desc }}</p>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 space-y-2.5 shadow-xs hover:shadow-md transition-all">
                    <div class="w-9 h-9 bg-[#114575] text-white rounded-xl flex items-center justify-center font-bold text-sm shadow-xs">২</div>
                    <h3 class="font-display text-lg font-bold text-[#114575]">{{ $p2Title }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $p2Desc }}</p>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 space-y-2.5 shadow-xs hover:shadow-md transition-all">
                    <div class="w-9 h-9 bg-[#114575] text-white rounded-xl flex items-center justify-center font-bold text-sm shadow-xs">৩</div>
                    <h3 class="font-display text-lg font-bold text-[#114575]">{{ $p3Title }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $p3Desc }}</p>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 space-y-2.5 shadow-xs hover:shadow-md transition-all">
                    <div class="w-9 h-9 bg-[#114575] text-white rounded-xl flex items-center justify-center font-bold text-sm shadow-xs">৪</div>
                    <h3 class="font-display text-lg font-bold text-[#114575]">{{ $p4Title }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $p4Desc }}</p>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 space-y-2.5 shadow-xs hover:shadow-md transition-all md:col-span-2">
                    <div class="w-9 h-9 bg-[#114575] text-white rounded-xl flex items-center justify-center font-bold text-sm shadow-xs">৫</div>
                    <h3 class="font-display text-lg font-bold text-[#114575]">{{ $p5Title }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $p5Desc }}</p>
                </div>
            </div>
        </div>

        <!-- District Context (ছাত্রশিবির নোয়াখালী দক্ষিণের ভূমিকা) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs hover:shadow-md transition-all">
            <h2 class="font-display text-2xl font-bold text-[#114575] flex items-center gap-2">
                <span class="w-2.5 h-6 bg-[#00B3F1] rounded-full inline-block"></span>
                <span>{{ $districtTitle }}</span>
            </h2>
            <div class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                {{ $districtBody }}
            </div>
        </div>
    </div>
</section>
@endsection
