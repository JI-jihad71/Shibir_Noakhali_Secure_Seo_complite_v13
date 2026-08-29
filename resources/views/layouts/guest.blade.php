<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'প্রশাসনিক প্রবেশাধিকার' }} — বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা শাখা</title>

    <!-- Google Fonts: Hind Siliguri & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    @php
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon');
        $siteLogo = \App\Models\SiteSetting::get('site_logo');
    @endphp
    @if($siteFavicon && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteFavicon))
        <link rel="icon" href="{{ storage_file_url($siteFavicon) }}">
    @elseif($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
        <link rel="icon" href="{{ storage_file_url($siteLogo) }}">
    @endif

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body text-info bg-[#F4F7FB] min-h-screen flex flex-col justify-between antialiased selection:bg-accent selection:text-white relative overflow-x-hidden">

    <!-- Background Decorative Elements -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-accent/5 blur-3xl"></div>
        <div class="absolute top-1/2 -right-40 w-96 h-96 rounded-full bg-accent-1/10 blur-3xl"></div>
        <div class="absolute -bottom-40 left-1/3 w-96 h-96 rounded-full bg-accent/5 blur-3xl"></div>
    </div>

    <!-- Top Navigation Header -->
    <header class="relative z-10 w-full px-4 sm:px-8 py-4 sm:py-6 flex items-center justify-between max-w-7xl mx-auto">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-xs font-semibold text-accent hover:text-accent-1 bg-white/80 hover:bg-white border border-surface px-3.5 py-2 rounded-xl transition-all shadow-xs group no-underline">
            <svg class="w-4 h-4 text-accent-1 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>ওয়েবসাইটে ফিরে যান</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>সুরক্ষিত পোর্টাল</span>
            </span>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="relative z-10 flex-grow flex items-center justify-center px-4 sm:px-6 py-6 sm:py-10">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 w-full px-4 py-6 text-center text-xs text-neutral-2 border-t border-surface/60 bg-white/40 backdrop-blur-xs">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px]">
            <p>© {{ date('Y') }} বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা শাখা। সর্বস্বত্ব সংরক্ষিত।</p>
            <div class="flex items-center gap-3">
                <a href="{{ url('/dev-info') }}" class="text-neutral-2 hover:text-accent transition-colors no-underline">
                    Developed by <span class="font-semibold text-accent">MD Ziaul Islam</span>
                </a>
            </div>
        </div>
    </footer>

</body>
</html>
