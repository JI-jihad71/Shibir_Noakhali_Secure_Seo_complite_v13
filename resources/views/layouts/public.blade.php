@php
    $siteNameBn = $siteSettings['seo_meta_title_bn'] ?? ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা');
    $siteNameEn = $siteSettings['seo_meta_title_en'] ?? ($siteSettings['org_name_en'] ?? 'Bangladesh Islami Chhatrashibir, Noakhali District South');
    $separator = $siteSettings['seo_meta_title_separator'] ?? '|';
    $defaultDesc = $siteSettings['seo_meta_description_bn'] ?? ($siteSettings['meta_description_default'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখার অফিসিয়াল ওয়েবসাইট। সংবাদ, কর্মসূচি, নেতৃত্ব ও প্রকাশনা।');
    $defaultKeywords = $siteSettings['seo_meta_keywords_bn'] ?? 'ছাত্রশিবির, নোয়াখালী, ইসলামী ছাত্রশিবির, ছাত্র আন্দোলন, নোয়াখালী দক্ষিণ';
    $canonicalBase = rtrim($siteSettings['seo_canonical_url'] ?? config('app.url'), '/');
    $currentCanonical = $canonicalBase . (request()->getPathInfo() === '/' ? '' : request()->getPathInfo());
    $robots = $siteSettings['seo_robots'] ?? 'index, follow';
    $siteLogo = $siteSettings['site_logo'] ?? null;
    $siteFavicon = $siteSettings['site_favicon'] ?? null;
    $ogImage = $siteSettings['seo_og_image'] ?? $siteLogo;

    // Theme Customizer Variables
    $themePrimary = $siteSettings['theme_primary_color'] ?? '#114575';
    $themeAccent = $siteSettings['theme_accent_color'] ?? '#00B3F1';
    $themeAccent2 = $siteSettings['theme_accent_secondary'] ?? '#E93E3F';
    $themeSurface = $siteSettings['theme_surface_color'] ?? '#F8FAFC';
    $headerStyle = $siteSettings['theme_header_style'] ?? 'glassmorphism';
    $announcementEnabled = ($siteSettings['theme_announcement_enabled'] ?? '0') == '1';
    $announcementText = app()->getLocale() == 'en' ? ($siteSettings['theme_announcement_text_en'] ?? $siteSettings['theme_announcement_text_bn'] ?? '') : ($siteSettings['theme_announcement_text_bn'] ?? '');
    $announcementLink = $siteSettings['theme_announcement_link'] ?? '';
    $announcementBtn = $siteSettings['theme_announcement_btn_text'] ?? 'বিস্তারিত';
    $announcementBg = $siteSettings['theme_announcement_bg'] ?? '#114575';
    $floatingEnabled = ($siteSettings['theme_floating_widget_enabled'] ?? '1') == '1';
    $floatingWa = $siteSettings['theme_floating_whatsapp'] ?? '';
    $floatingTg = $siteSettings['theme_floating_telegram'] ?? '';
    $backToTop = ($siteSettings['theme_back_to_top'] ?? '1') == '1';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Dynamic Title -->
    <title>
        @if(View::hasSection('title'))
            @yield('title') {{ $separator }} {{ $siteNameBn }}
        @else
            {{ $siteNameBn }}
        @endif
    </title>
    <meta name="description" content="@yield('meta_description', $defaultDesc)">
    <meta name="keywords" content="@yield('meta_keywords', $defaultKeywords)">
    <meta name="author" content="{{ $siteSettings['seo_author'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির' }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="@yield('canonical', $currentCanonical)">

    <!-- Search Engine Verifications -->
    @if(!empty($siteSettings['seo_google_verification']))
        <meta name="google-site-verification" content="{{ $siteSettings['seo_google_verification'] }}">
    @endif
    @if(!empty($siteSettings['seo_bing_verification']))
        <meta name="msvalidate.01" content="{{ $siteSettings['seo_bing_verification'] }}">
    @endif
    @if(!empty($siteSettings['seo_pinterest_verification']))
        <meta name="p:domain_verify" content="{{ $siteSettings['seo_pinterest_verification'] }}">
    @endif
    @if(!empty($siteSettings['seo_yandex_verification']))
        <meta name="yandex-verification" content="{{ $siteSettings['seo_yandex_verification'] }}">
    @endif

    <!-- Open Graph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:site_name" content="{{ $siteNameBn }}">
    <meta property="og:title" content="@yield('og_title', View::getSection('title', $siteNameBn))">
    <meta property="og:description" content="@yield('meta_description', $defaultDesc)">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ app()->getLocale() == 'bn' ? 'bn_BD' : 'en_US' }}">
    @if($ogImage && \Illuminate\Support\Facades\Storage::disk('public')->exists($ogImage))
        <meta property="og:image" content="@yield('og_image', storage_file_url($ogImage))">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="{{ $siteSettings['seo_twitter_card'] ?? 'summary_large_image' }}">
    @if(!empty($siteSettings['seo_twitter_handle']))
        <meta name="twitter:site" content="{{ $siteSettings['seo_twitter_handle'] }}">
        <meta name="twitter:creator" content="{{ $siteSettings['seo_twitter_handle'] }}">
    @endif
    <meta name="twitter:title" content="@yield('og_title', View::getSection('title', $siteNameBn))">
    <meta name="twitter:description" content="@yield('meta_description', $defaultDesc)">
    @if($ogImage && \Illuminate\Support\Facades\Storage::disk('public')->exists($ogImage))
        <meta name="twitter:image" content="@yield('og_image', storage_file_url($ogImage))">
    @endif

    <!-- Favicon & Icons -->
    @if($siteFavicon && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteFavicon))
        <link rel="icon" href="{{ storage_file_url($siteFavicon) }}">
        <link rel="apple-touch-icon" href="{{ storage_file_url($siteFavicon) }}">
    @elseif($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
        <link rel="icon" href="{{ storage_file_url($siteLogo) }}">
        <link rel="apple-touch-icon" href="{{ storage_file_url($siteLogo) }}">
    @endif

    <!-- Google Analytics 4 (GA4) -->
    @if(!empty($siteSettings['seo_google_analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['seo_google_analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $siteSettings['seo_google_analytics_id'] }}');
        </script>
    @endif

    <!-- Google Tag Manager (GTM) -->
    @if(!empty($siteSettings['seo_gtm_id']))
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','{{ $siteSettings['seo_gtm_id'] }}');</script>
    @endif

    <!-- JSON-LD Structured Data Schema -->
    @php
        $schemaOrg = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $siteNameBn,
            'alternateName' => $siteNameEn,
            'url' => config('app.url'),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $siteSettings['office_phone'] ?? '',
                'contactType' => 'Customer Support',
                'email' => $siteSettings['office_email'] ?? ''
            ],
            'sameAs' => array_values(array_filter([
                $siteSettings['facebook_url'] ?? null,
                $siteSettings['youtube_url'] ?? null,
                $siteSettings['twitter_url'] ?? null,
                $siteSettings['telegram_url'] ?? null
            ]))
        ];
        if ($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo)) {
            $schemaOrg['logo'] = storage_file_url($siteLogo);
        }

        $schemaWebSite = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteNameBn,
            'url' => config('app.url'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/news') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($schemaOrg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
    {!! json_encode($schemaWebSite, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @yield('schema_json_ld')

    <!-- Fonts & Compiled Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dynamic Theme CSS Variables & Custom CSS -->
    <style>
        :root {
            --brand-primary: {{ $themePrimary }};
            --brand-accent: {{ $themeAccent }};
            --brand-accent-2: {{ $themeAccent2 }};
            --brand-surface: {{ $themeSurface }};
        }
        @if(!empty($siteSettings['custom_css_global']))
            {!! $siteSettings['custom_css_global'] !!}
        @endif
    </style>

    <!-- Custom Head Scripts -->
    @if(!empty($siteSettings['seo_custom_head_scripts']))
        {!! $siteSettings['seo_custom_head_scripts'] !!}
    @endif
</head>
<body class="font-body text-slate-800 bg-[#F8FAFC] antialiased min-h-screen flex flex-col selection:bg-[#00B3F1]/20 selection:text-[#114575] pb-[calc(4rem+env(safe-area-inset-bottom,0px))] lg:pb-0" x-data="{
    mobileMenuOpen: false,
    showBackToTop: false
}" @scroll.window="showBackToTop = (window.pageYOffset > 300)">

    <!-- GTM NoScript Fallback -->
    @if(!empty($siteSettings['seo_gtm_id']))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $siteSettings['seo_gtm_id'] }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <!-- 1. Top Announcement Bar (Configurable from Admin Panel) -->
    @if($announcementEnabled && !empty($announcementText))
        <div class="relative z-[110] text-white py-1.5 px-3 text-xs font-medium transition-all shadow-xs" style="background-color: {{ $announcementBg }};">
            <div class="container-custom flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 truncate">
                    <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded bg-white/20 text-[10px] font-bold tracking-wider uppercase shrink-0 animate-pulse">
                        নোটিশ
                    </span>
                    <span class="truncate text-[11px] sm:text-xs">{{ $announcementText }}</span>
                </div>
                @if(!empty($announcementLink))
                    <a href="{{ $announcementLink }}" class="shrink-0 inline-flex items-center gap-1 font-bold text-white bg-white/25 hover:bg-white/35 px-2.5 py-0.5 rounded text-[11px] transition-colors no-underline">
                        <span>{{ $announcementBtn }}</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- 2. Modern Header -->
    <header class="sticky top-0 z-[100] transition-all duration-200 border-b border-slate-200/80
        @if($headerStyle === 'glassmorphism')
            bg-white/95 backdrop-blur-md shadow-xs
        @elseif($headerStyle === 'deep-navy')
            bg-[#114575] text-white border-b border-white/10 shadow-sm
        @else
            bg-white shadow-xs
        @endif
    ">
        <!-- Top Utility Bar: Clean & Minimal (All screen sizes friendly) -->
        <div class="@if($headerStyle === 'deep-navy') bg-black/25 border-b border-white/10 text-white/80 @else bg-slate-50 border-b border-slate-100 text-slate-500 @endif py-1">
            <div class="container-custom flex justify-between items-center text-xs">
                <div class="flex items-center space-x-1.5 truncate">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    <span class="font-medium text-[11px] sm:text-xs truncate">
                        {{ $siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী জেলা দক্ষিণ শাখা' }}
                    </span>
                </div>

                <!-- Language Switcher -->
                <div class="flex items-center space-x-1 font-medium shrink-0 ml-2">
                    <a href="{{ route('lang.switch', 'bn') }}" class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] {{ app()->getLocale() == 'bn' ? 'bg-[#114575] text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-200/60' }} transition-colors">
                        বাংলা
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] {{ app()->getLocale() == 'en' ? 'bg-[#114575] text-white font-bold shadow-xs' : 'text-slate-600 hover:bg-slate-200/60' }} transition-colors">
                        English
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <div class="container-custom py-2 sm:py-3 flex items-center justify-between gap-3">
            <!-- Brand Logo & Identity -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 no-underline group shrink-0 min-w-0">
                @if($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
                    <img src="{{ storage_file_url($siteLogo) }}" alt="Logo" class="h-9 sm:h-11 md:h-12 w-auto max-w-[110px] sm:max-w-[140px] object-contain transition-transform group-hover:scale-105 shrink-0">
                @else
                    <div class="w-9 sm:w-11 h-9 sm:h-11 bg-[#114575] text-white flex items-center justify-center rounded-xl font-bold text-base sm:text-lg shadow-xs transition-transform group-hover:scale-105 shrink-0">
                        <span class="font-display tracking-tight text-[#00B3F1]">বিআই</span>
                    </div>
                @endif
                <div class="flex flex-col min-w-0">
                    <span class="font-display font-bold text-sm sm:text-base md:text-xl leading-tight truncate transition-colors @if($headerStyle === 'deep-navy') text-white group-hover:text-[#00B3F1] @else text-[#114575] group-hover:text-[#00B3F1] @endif">
                        {{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির' }}
                    </span>
                    <span class="text-[10px] sm:text-xs font-medium truncate @if($headerStyle === 'deep-navy') text-white/70 @else text-slate-500 @endif">
                        {{ $siteSettings['org_short_name'] ?? 'নোয়াখালী জেলা দক্ষিণ শাখা' }}
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center space-x-1 xl:space-x-1.5 font-medium text-[14px] xl:text-[15px] @if($headerStyle === 'deep-navy') text-white/90 @else text-slate-700 @endif shrink-0">
                <a href="{{ url('/') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('/') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    মূলপাতা
                </a>
                <a href="{{ url('/about') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('about*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    পরিচিতি
                </a>
                <a href="{{ url('/leadership') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('leadership*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    {{ __('messages.nav_leadership') }}
                </a>
                <a href="{{ url('/branches') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('branches*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    {{ __('messages.nav_branches') }}
                </a>
                <a href="{{ url('/news') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('news*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    {{ __('messages.nav_news') }}
                </a>
                <a href="{{ url('/events') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('events*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    {{ __('messages.nav_events') }}
                </a>
                <a href="{{ url('/gallery') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('gallery*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    {{ __('messages.nav_gallery') }}
                </a>
                <a href="{{ url('/publications') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('publications*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    {{ __('messages.nav_publications') }}
                </a>
                <a href="{{ url('/contact') }}" class="px-2.5 py-1.5 rounded-lg transition-colors hover:text-[#00B3F1] hover:bg-slate-100/70 {{ request()->is('contact*') ? 'text-[#00B3F1] font-bold bg-slate-100/90' : '' }}">
                    {{ __('messages.nav_contact') }}
                </a>
            </nav>

            <!-- Action CTA (Tablets & Desktops) & Mobile Hamburger Toggle -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ url('/membership') }}" class="hidden md:inline-flex items-center justify-center font-body text-xs sm:text-sm text-white bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] rounded-xl py-2 px-4 sm:px-5 transition-all shadow-xs hover:shadow-md font-semibold no-underline shrink-0">
                    {{ __('messages.btn_join') }}
                </a>

                <!-- Mobile Hamburger Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="lg:hidden p-2 text-slate-700 border border-slate-200 rounded-xl hover:bg-slate-100 focus:outline-none transition-colors shrink-0" aria-label="Toggle navigation menu">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileMenuOpen" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Slide Drawer -->
        <div x-show="mobileMenuOpen" x-transition.origin.top.duration.200ms class="lg:hidden bg-white border-t border-slate-200 px-4 py-4 space-y-1 shadow-xl max-h-[75vh] overflow-y-auto" style="display:none;">
            <a href="{{ url('/') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('/') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_home') }}
            </a>
            <a href="{{ url('/about') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('about*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_about') }}
            </a>
            <a href="{{ url('/leadership') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('leadership*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_leadership') }}
            </a>
            <a href="{{ url('/branches') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('branches*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_branches') }}
            </a>
            <a href="{{ url('/news') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('news*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_news') }}
            </a>
            <a href="{{ url('/events') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('events*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_events') }}
            </a>
            <a href="{{ url('/gallery') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('gallery*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_gallery') }}
            </a>
            <a href="{{ url('/publications') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('publications*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_publications') }}
            </a>
            <a href="{{ url('/contact') }}" class="block px-3 py-2.5 rounded-lg text-sm text-slate-700 font-medium hover:bg-slate-100 {{ request()->is('contact*') ? 'bg-slate-100 text-[#00B3F1] font-bold' : '' }}">
                {{ __('messages.nav_contact') }}
            </a>
            <div class="pt-3 border-t border-slate-200">
                <a href="{{ url('/membership') }}" class="block text-center py-2.5 px-4 bg-gradient-to-r from-[#00B3F1] to-[#0284c7] text-white rounded-xl font-bold text-sm shadow-sm hover:shadow-md">
                    {{ __('messages.btn_join') }}
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- 3. Bottom Mobile App Bar (Optimized for all iPhones 6-17 & Pixel 4-8 with safe-area inset) -->
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-lg border-t border-slate-200/80 px-1 xxs:px-2 xs:px-3 sm:px-4 flex items-center justify-around text-center shadow-lg" style="height: calc(3.75rem + env(safe-area-inset-bottom, 0px)); padding-bottom: env(safe-area-inset-bottom, 0px);">
        <a href="{{ url('/') }}" class="flex flex-col items-center justify-center py-1 px-1.5 text-[10px] sm:text-[11px] {{ request()->is('/') ? 'text-[#00B3F1] font-bold' : 'text-slate-500 hover:text-slate-800' }} transition-colors">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span>মূলপাতা</span>
        </a>
        <a href="{{ url('/news') }}" class="flex flex-col items-center justify-center py-1 px-1.5 text-[10px] sm:text-[11px] {{ request()->is('news*') ? 'text-[#00B3F1] font-bold' : 'text-slate-500 hover:text-slate-800' }} transition-colors">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            <span>সংবাদ</span>
        </a>
        <a href="{{ url('/membership') }}" class="flex flex-col items-center justify-center py-1 px-1.5 text-[10px] sm:text-[11px] text-[#00B3F1] font-bold -mt-4 group">
            <div class="w-10 sm:w-11 h-10 sm:h-11 bg-gradient-to-tr from-[#00B3F1] to-[#0284c7] text-white rounded-full flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform border-2 border-white">
                <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </div>
            <span class="mt-0.5">যুক্ত হন</span>
        </a>
        <a href="{{ url('/events') }}" class="flex flex-col items-center justify-center py-1 px-1.5 text-[10px] sm:text-[11px] {{ request()->is('events*') ? 'text-[#00B3F1] font-bold' : 'text-slate-500 hover:text-slate-800' }} transition-colors">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span>কর্মসূচি</span>
        </a>
        <a href="{{ url('/contact') }}" class="flex flex-col items-center justify-center py-1 px-1.5 text-[10px] sm:text-[11px] {{ request()->is('contact*') ? 'text-[#00B3F1] font-bold' : 'text-slate-500 hover:text-slate-800' }} transition-colors">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span>যোগাযোগ</span>
        </a>
    </nav>

    <!-- 4. Floating Action Tools (Back to Top & Quick Contact) -->
    @if($backToTop)
        <button x-show="showBackToTop" x-transition @click="window.scrollTo({top: 0, behavior: 'smooth'})" type="button" class="fixed bottom-20 lg:bottom-6 right-4 sm:right-5 z-40 w-10 sm:w-11 h-10 sm:h-11 bg-[#114575] hover:bg-[#0c3358] text-white rounded-full shadow-xl flex items-center justify-center transition-all focus:outline-none" title="উপরে যান" aria-label="Back to top">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
        </button>
    @endif

    @if($floatingEnabled && (!empty($floatingWa) || !empty($floatingTg)))
        <div class="fixed bottom-20 lg:bottom-6 left-4 sm:left-5 z-40 flex flex-col gap-2">
            @if(!empty($floatingWa))
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $floatingWa) }}" target="_blank" rel="noopener noreferrer" class="w-10 sm:w-11 h-10 sm:h-11 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full shadow-xl flex items-center justify-center transition-transform hover:scale-110" title="WhatsApp বার্তা পাঠান">
                    <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                </a>
            @endif
            @if(!empty($floatingTg))
                <a href="https://t.me/{{ ltrim($floatingTg, '@') }}" target="_blank" rel="noopener noreferrer" class="w-10 sm:w-11 h-10 sm:h-11 bg-sky-500 hover:bg-sky-600 text-white rounded-full shadow-xl flex items-center justify-center transition-transform hover:scale-110" title="Telegram চ্যানেল">
                    <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.128.832.942z"/></svg>
                </a>
            @endif
        </div>
    @endif

    <!-- 5. Modern Footer -->
    <footer class="bg-[#114575] text-white pt-12 sm:pt-14 pb-8 border-t-0 mt-auto">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 lg:gap-10">
                <!-- Col 1: About Organization -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        @if($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
                            <img src="{{ storage_file_url($siteLogo) }}" alt="Logo" class="h-10 w-auto max-w-[120px] object-contain rounded-lg bg-white p-1 shadow-sm">
                        @else
                            <div class="w-10 h-10 bg-white text-[#114575] flex items-center justify-center rounded-xl font-bold text-lg shadow-sm">
                                <span class="font-display text-[#00B3F1]">বিআই</span>
                            </div>
                        @endif
                        <div>
                            <h3 class="font-display text-base sm:text-lg font-bold text-white leading-tight">
                                {{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির' }}
                            </h3>
                            <p class="text-xs text-white/75">{{ $siteSettings['org_short_name'] ?? 'নোয়াখালী জেলা দক্ষিণ শাখা' }}</p>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-white/80 leading-relaxed">
                        {{ $siteSettings['tagline_bn'] ?? 'আল্লাহর সন্তুষ্টি অর্জনের লক্ষ্যে সৎ, যোগ্য ও দেশপ্রেমিক নাগরিক তৈরি এবং ইসলামী মূল্যবোধভিত্তিক সমাজ বিনির্মাণে একনিষ্ঠ ছাত্র আন্দোলন।' }}
                    </p>

                    <!-- Social Icons -->
                    <div class="flex items-center gap-2 pt-1">
                        @if(!empty($siteSettings['facebook_url']))
                            <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 sm:w-9 h-8 sm:h-9 rounded-lg bg-white/10 hover:bg-white/20 text-white hover:text-[#00B3F1] flex items-center justify-center transition-colors shadow-xs" title="Facebook" aria-label="Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['youtube_url']))
                            <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 sm:w-9 h-8 sm:h-9 rounded-lg bg-white/10 hover:bg-white/20 text-white hover:text-[#00B3F1] flex items-center justify-center transition-colors shadow-xs" title="YouTube" aria-label="YouTube">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['twitter_url']))
                            <a href="{{ $siteSettings['twitter_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 sm:w-9 h-8 sm:h-9 rounded-lg bg-white/10 hover:bg-white/20 text-white hover:text-[#00B3F1] flex items-center justify-center transition-colors shadow-xs" title="X (Twitter)" aria-label="Twitter">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['telegram_url']))
                            <a href="{{ $siteSettings['telegram_url'] }}" target="_blank" rel="noopener noreferrer" class="w-8 sm:w-9 h-8 sm:h-9 rounded-lg bg-white/10 hover:bg-white/20 text-white hover:text-[#00B3F1] flex items-center justify-center transition-colors shadow-xs" title="Telegram" aria-label="Telegram">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.128.832.942z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="space-y-4">
                    <h4 class="font-display text-base sm:text-lg font-bold text-white border-b border-white/20 pb-2">
                        গুরুত্বপূর্ণ লিঙ্ক
                    </h4>
                    <ul class="space-y-2 text-xs sm:text-sm text-white/80 list-none p-0">
                        <li><a href="{{ url('/about') }}" class="hover:text-[#00B3F1] transition-colors">আমাদের পরিচিতি ও লক্ষ্য</a></li>
                        <li><a href="{{ url('/leadership') }}" class="hover:text-[#00B3F1] transition-colors">শাখা ও উপশাখা নেতৃত্ব</a></li>
                        <li><a href="{{ url('/branches') }}" class="hover:text-[#00B3F1] transition-colors">সকল শাখাসমূহ</a></li>
                        <li><a href="{{ url('/news') }}" class="hover:text-[#00B3F1] transition-colors">সংবাদ ও প্রেস বিজ্ঞপ্তি</a></li>
                        <li><a href="{{ url('/events') }}" class="hover:text-[#00B3F1] transition-colors">আসন্ন ও পূর্ববর্তী কর্মসূচি</a></li>
                        <li><a href="{{ url('/publications') }}" class="hover:text-[#00B3F1] transition-colors">বই ও সাময়িকী ডাউনলোড</a></li>
                    </ul>
                </div>

                <!-- Col 3: Contact Info -->
                <div class="space-y-4">
                    <h4 class="font-display text-base sm:text-lg font-bold text-white border-b border-white/20 pb-2">
                        যোগাযোগের ঠিকানা
                    </h4>
                    <div class="space-y-2.5 text-xs sm:text-sm text-white/80">
                        <p class="flex items-start gap-2">
                            <svg class="w-4 sm:w-5 h-4 sm:h-5 text-[#00B3F1] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $siteSettings['office_address_bn'] ?? 'কার্যালয়, মাইজদী কোর্ট, নোয়াখালী — ৩৮০০, বাংলাদেশ' }}</span>
                        </p>
                        @if(!empty($siteSettings['office_phone']))
                            <p class="flex items-center gap-2">
                                <svg class="w-4 sm:w-5 h-4 sm:h-5 text-[#00B3F1] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <span><a href="tel:{{ $siteSettings['office_phone'] }}" class="text-inherit hover:underline no-underline">{{ $siteSettings['office_phone'] }}</a></span>
                            </p>
                        @endif
                        @if(!empty($siteSettings['office_email']))
                            <p class="flex items-center gap-2">
                                <svg class="w-4 sm:w-5 h-4 sm:h-5 text-[#00B3F1] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span><a href="mailto:{{ $siteSettings['office_email'] }}" class="text-inherit hover:underline no-underline">{{ $siteSettings['office_email'] }}</a></span>
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Col 4: Membership CTA -->
                <div class="space-y-4">
                    <h4 class="font-display text-base sm:text-lg font-bold text-white border-b border-white/20 pb-2">
                        আমাদের সাথে যুক্ত হন
                    </h4>
                    <p class="text-xs sm:text-sm text-white/80">
                        সততা, নৈতিকতা ও জ্ঞানার্জনের কাফেলায় শামিল হতে অনলাইনে সদস্যপদের আগ্রহ জানান।
                    </p>
                    <div>
                        <a href="{{ url('/membership') }}" class="inline-flex items-center justify-center text-xs sm:text-sm text-[#114575] bg-white rounded-xl py-2.5 px-5 font-bold transition-all hover:bg-slate-100 shadow-sm">
                            সদস্যপদ আবেদন করুন &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 sm:mt-12 pt-6 border-t border-white/10 text-xs text-white/70 text-center">
                <p class="leading-relaxed">© {{ date('Y') }} {{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ' }}। সর্বস্বত্ব সংরক্ষিত।</p>
                <p class="mt-1">Developed by <a href="{{ route('dev.info') }}" class="text-[#00B3F1] hover:text-sky-300 transition-colors font-medium">MD Ziaul Islam</a></p>
            </div>
        </div>
    </footer>

    <!-- Custom Footer Scripts -->
    @if(!empty($siteSettings['seo_custom_footer_scripts']))
        {!! $siteSettings['seo_custom_footer_scripts'] !!}
    @endif
    @if(!empty($siteSettings['custom_js_global']))
        <script>
            {!! $siteSettings['custom_js_global'] !!}
        </script>
    @endif

    @stack('scripts')
</body>
</html>
