<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা'))</title>
    <meta name="description" content="@yield('meta_description', ($siteSettings['meta_description_default'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখার অফিসিয়াল ওয়েবসাইট। সংবাদ, কর্মসূচি, নেতৃত্ব ও প্রকাশনা।'))">

    <!-- Open Graph Meta -->
    <meta property="og:title" content="@yield('title', ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা'))">
    <meta property="og:description" content="@yield('meta_description', ($siteSettings['meta_description_default'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখার অফিসিয়াল ওয়েবসাইট'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @yield('og_image')

    <!-- Favicon -->
    @php
        $siteFavicon = $siteSettings['site_favicon'] ?? null;
        $siteLogo = $siteSettings['site_logo'] ?? null;
    @endphp
    @if($siteFavicon && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteFavicon))
        <link rel="icon" href="{{ storage_file_url($siteFavicon) }}">
    @elseif($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
        <link rel="icon" href="{{ storage_file_url($siteLogo) }}">
    @endif

    <!-- Fonts & Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body text-info bg-primary antialiased min-h-screen flex flex-col selection:bg-surface selection:text-accent" x-data="{ mobileMenuOpen: false }">

    <!-- Sticky Header -->
    <header class="sticky top-0 z-[100] bg-primary border-b border-surface transition-all">
        <!-- Top Utility Bar: Language Switcher & Quick Contacts -->
        <div class="bg-surface/50 border-b border-surface py-1">
            <div class="container-custom flex justify-between items-center text-xs">
                <div class="flex items-center space-x-3 text-info/80">
                    <span class="inline-flex items-center gap-1 font-medium">
                        <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী দক্ষিণ' }}
                    </span>
                </div>

                <!-- Language Switcher -->
                <div class="flex items-center space-x-1 font-medium">
                    <a href="{{ route('lang.switch', 'bn') }}" class="px-2 py-0.5 rounded-none {{ app()->getLocale() == 'bn' ? 'bg-accent text-primary font-bold' : 'text-accent hover:bg-surface' }} transition-colors">
                        বাংলা
                    </a>
                    <span class="text-neutral-2">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-0.5 rounded-none {{ app()->getLocale() == 'en' ? 'bg-accent text-primary font-bold' : 'text-accent hover:bg-surface' }} transition-colors">
                        English
                    </a>
                    <span class="text-neutral-2">|</span>
                    <span class="px-2 py-0.5 text-neutral-2 cursor-not-allowed font-arabic" title="العربية (قريباً)">
                        العربية
                    </span>
                </div>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <div class="container-custom py-3 flex items-center justify-between">
            <!-- Brand Logo & Identity -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline group">
                @if($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
                    <img src="{{ storage_file_url($siteLogo) }}" alt="Logo" class="h-11 w-auto max-w-[140px] object-contain">
                @else
                    <div class="w-11 h-11 bg-accent text-primary flex items-center justify-center rounded-xs font-bold text-xl border border-accent">
                        <span class="font-display tracking-tight text-accent-1">বিআই</span>
                    </div>
                @endif
                <div class="flex flex-col">
                    <span class="font-display font-bold text-accent text-lg md:text-xl leading-tight group-hover:text-accent-1 transition-colors">
                        {{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির' }}
                    </span>
                    <span class="text-xs font-medium text-info/75">
                        {{ $siteSettings['org_short_name'] ?? 'নোয়াখালী জেলা দক্ষিণ শাখা' }}
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center space-x-1 xl:space-x-2 font-medium text-body-md text-info">
                <a href="{{ url('/') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('/') ? 'text-accent bg-surface font-semibold' : '' }}">
                    মূলপাতা
                </a>
                <a href="{{ url('/about') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('about*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    পরিচিতি
                </a>
                <a href="{{ url('/leadership') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('leadership*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    {{ __('messages.nav_leadership') }}
                </a>
                <a href="{{ url('/branches') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('branches*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    {{ __('messages.nav_branches') }}
                </a>
                <a href="{{ url('/news') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('news*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    {{ __('messages.nav_news') }}
                </a>
                <a href="{{ url('/events') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('events*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    {{ __('messages.nav_events') }}
                </a>
                <a href="{{ url('/gallery') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('gallery*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    {{ __('messages.nav_gallery') }}
                </a>
                <a href="{{ url('/publications') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('publications*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    {{ __('messages.nav_publications') }}
                </a>
                <a href="{{ url('/contact') }}" class="px-3 py-2 rounded-xs transition-colors hover:text-accent hover:bg-surface {{ request()->is('contact*') ? 'text-accent bg-surface font-semibold' : '' }}">
                    {{ __('messages.nav_contact') }}
                </a>
            </nav>

            <!-- Action CTA & Mobile Toggle -->
            <div class="flex items-center gap-3">
                <a href="{{ url('/membership') }}" class="hidden sm:inline-flex items-center justify-center font-body text-body-md text-primary bg-accent-1 border border-accent-1 rounded-xs py-[5px] px-[18px] min-h-[36px] transition-colors hover:bg-[#138496] no-underline font-medium">
                    {{ __('messages.btn_join') }}
                </a>

                <!-- Mobile Hamburger Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="lg:hidden p-2 text-accent border border-surface rounded-xs hover:bg-surface focus:outline-none" aria-label="Toggle navigation menu">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-show="mobileMenuOpen" x-transition.origin.top.duration.200ms class="lg:hidden bg-primary border-t border-surface px-4 py-4 space-y-2" style="display:none;">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('/') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_home') }}
            </a>
            <a href="{{ url('/about') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('about*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_about') }}
            </a>
            <a href="{{ url('/leadership') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('leadership*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_leadership') }}
            </a>
            <a href="{{ url('/branches') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('branches*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_branches') }}
            </a>
            <a href="{{ url('/news') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('news*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_news') }}
            </a>
            <a href="{{ url('/events') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('events*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_events') }}
            </a>
            <a href="{{ url('/gallery') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('gallery*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_gallery') }}
            </a>
            <a href="{{ url('/publications') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('publications*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_publications') }}
            </a>
            <a href="{{ url('/contact') }}" class="block px-3 py-2 rounded-xs text-info font-medium hover:bg-surface {{ request()->is('contact*') ? 'bg-surface text-accent font-bold' : '' }}">
                {{ __('messages.nav_contact') }}
            </a>
            <div class="pt-2 border-t border-surface">
                <a href="{{ url('/membership') }}" class="block text-center py-2 px-4 bg-accent-1 text-primary rounded-xs font-semibold hover:bg-[#138496]">
                    {{ __('messages.btn_join') }}
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-accent text-primary pt-section pb-lg border-t-0">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-xl">
                <!-- Col 1: About Organization -->
                <div class="space-y-sm">
                    <div class="flex items-center gap-3">
                        @if($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
                            <img src="{{ storage_file_url($siteLogo) }}" alt="Logo" class="h-10 w-auto max-w-[120px] object-contain rounded bg-white p-1">
                        @else
                            <div class="w-10 h-10 bg-primary text-accent flex items-center justify-center rounded-xs font-bold text-lg">
                                <span class="font-display text-accent-1">বিআই</span>
                            </div>
                        @endif
                        <div>
                            <h3 class="font-display text-lg font-bold text-primary leading-tight">
                                {{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির' }}
                            </h3>
                            <p class="text-xs text-surface">{{ $siteSettings['org_short_name'] ?? 'নোয়াখালী জেলা দক্ষিণ শাখা' }}</p>
                        </div>
                    </div>
                    <p class="text-body-md text-surface/90 leading-relaxed">
                        {{ $siteSettings['tagline_bn'] ?? 'আল্লাহর সন্তুষ্টি অর্জনের লক্ষ্যে সৎ, যোগ্য ও দেশপ্রেমিক নাগরিক তৈরি এবং ইসলামী মূল্যবোধভিত্তিক সমাজ বিনির্মাণে একনিষ্ঠ ছাত্র আন্দোলন।' }}
                    </p>

                    <!-- Social Icons -->
                    <div class="flex items-center gap-3 pt-1">
                        @if(!empty($siteSettings['facebook_url']))
                            <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-xs bg-white/10 hover:bg-white/20 text-surface hover:text-accent-1 flex items-center justify-center transition-colors" title="Facebook" aria-label="Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['youtube_url']))
                            <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-xs bg-white/10 hover:bg-white/20 text-surface hover:text-accent-1 flex items-center justify-center transition-colors" title="YouTube" aria-label="YouTube">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['twitter_url']))
                            <a href="{{ $siteSettings['twitter_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-xs bg-white/10 hover:bg-white/20 text-surface hover:text-accent-1 flex items-center justify-center transition-colors" title="X (Twitter)" aria-label="Twitter">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['telegram_url']))
                            <a href="{{ $siteSettings['telegram_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-xs bg-white/10 hover:bg-white/20 text-surface hover:text-accent-1 flex items-center justify-center transition-colors" title="Telegram" aria-label="Telegram">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.128.832.942z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="space-y-sm">
                    <h4 class="font-display text-lg font-bold text-primary border-b border-white/20 pb-2">
                        গুরুত্বপূর্ণ লিঙ্ক
                    </h4>
                    <ul class="space-y-xs text-body-md text-surface/90 list-none p-0">
                        <li><a href="{{ url('/about') }}" class="hover:text-accent-1 transition-colors">আমাদের পরিচিতি ও লক্ষ্য</a></li>
                        <li><a href="{{ url('/leadership') }}" class="hover:text-accent-1 transition-colors">শাখা ও উপশাখা নেতৃত্ব</a></li>
                        <li><a href="{{ url('/branches') }}" class="hover:text-accent-1 transition-colors">সকল শাখাসমূহ</a></li>
                        <li><a href="{{ url('/news') }}" class="hover:text-accent-1 transition-colors">সংবাদ ও প্রেস বিজ্ঞপ্তি</a></li>
                        <li><a href="{{ url('/events') }}" class="hover:text-accent-1 transition-colors">আসন্ন ও পূর্ববর্তী কর্মসূচি</a></li>
                        <li><a href="{{ url('/publications') }}" class="hover:text-accent-1 transition-colors">বই ও সাময়িকী ডাউনলোড</a></li>
                    </ul>
                </div>

                <!-- Col 3: Contact Info -->
                <div class="space-y-sm">
                    <h4 class="font-display text-lg font-bold text-primary border-b border-white/20 pb-2">
                        যোগাযোগের ঠিকানা
                    </h4>
                    <div class="space-y-xs text-body-md text-surface/90">
                        <p class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-accent-1 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $siteSettings['office_address_bn'] ?? 'কার্যালয়, মাইজদী কোর্ট, নোয়াখালী — ৩৮০০, বাংলাদেশ' }}</span>
                        </p>
                        @if(!empty($siteSettings['office_phone']))
                            <p class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-accent-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <span><a href="tel:{{ $siteSettings['office_phone'] }}" class="text-inherit hover:underline no-underline">{{ $siteSettings['office_phone'] }}</a></span>
                            </p>
                        @endif
                        @if(!empty($siteSettings['office_email']))
                            <p class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-accent-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span><a href="mailto:{{ $siteSettings['office_email'] }}" class="text-inherit hover:underline no-underline">{{ $siteSettings['office_email'] }}</a></span>
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Col 4: Membership CTA & Social -->
                <div class="space-y-sm">
                    <h4 class="font-display text-lg font-bold text-primary border-b border-white/20 pb-2">
                        আমাদের সাথে যুক্ত হন
                    </h4>
                    <p class="text-body-md text-surface/90">
                        সততা, নৈতিকতা ও জ্ঞানার্জনের কাফেলায় শামিল হতে অনলাইনে সদস্যপদের আগ্রহ জানান।
                    </p>
                    <div>
                        <a href="{{ url('/membership') }}" class="inline-flex items-center justify-center font-body text-body-md text-accent-2 bg-primary rounded-md py-[8px] px-[20px] font-semibold transition-colors hover:bg-neutral-1">
                            সদস্যপদ আবেদন করুন &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-section pt-md border-t border-white/10 text-xs text-surface/75 text-center">
                <p class="leading-relaxed">© {{ date('Y') }} {{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ' }}। সর্বস্বত্ব সংরক্ষিত।</p>
                <p class="mt-1">Developed by <a href="{{ route('dev.info') }}" class="text-green-400 hover:text-green-300 transition-colors font-medium">MD Ziaul Islam</a></p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
