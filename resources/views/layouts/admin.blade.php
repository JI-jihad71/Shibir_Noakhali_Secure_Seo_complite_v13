<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'অ্যাডমিন প্যানেল') — {{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা' }}</title>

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
<body class="font-body text-info bg-[#F4F7FB] min-h-screen flex flex-col antialiased" x-data="{ sidebarOpen: false, userDropdownOpen: false }">

    <!-- Top Admin Header -->
    <header class="bg-accent text-primary sticky top-0 z-50 border-b border-accent">
        <div class="px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
            <!-- Brand & Sidebar Toggle -->
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-1.5 text-primary hover:bg-white/10 rounded-xs focus:outline-none" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 no-underline text-primary">
                    @if($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
                        <img src="{{ storage_file_url($siteLogo) }}" alt="Logo" class="h-8 w-auto max-w-[90px] object-contain rounded bg-white p-0.5">
                    @else
                        <div class="w-8 h-8 bg-primary text-accent flex items-center justify-center rounded-xs font-bold text-sm">
                            <span class="font-display text-accent-1 font-bold">বিআই</span>
                        </div>
                    @endif
                    <div>
                        <span class="font-display text-base font-bold hidden sm:inline-block">{{ $siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী দক্ষিণ' }}</span>
                        <span class="text-xs text-accent-1 ml-1 uppercase tracking-wider font-semibold">অ্যাডমিন</span>
                    </div>
                </a>
            </div>

            <!-- Header Right Menu -->
            <div class="flex items-center gap-4">
                <!-- Public Site Link -->
                <a href="{{ url('/') }}" target="_blank" class="text-xs font-medium bg-white/10 hover:bg-white/20 text-primary py-1.5 px-3 rounded-xs flex items-center gap-1.5 transition-colors no-underline">
                    <svg class="w-3.5 h-3.5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span>ওয়েবসাইট দেখুন</span>
                </a>

                <!-- User Dropdown -->
                <div class="relative" @click.outside="userDropdownOpen = false">
                    <button @click="userDropdownOpen = !userDropdownOpen" class="flex items-center gap-2 text-sm text-primary hover:text-surface transition-colors focus:outline-none">
                        <div class="w-7 h-7 bg-accent-1 text-primary rounded-full flex items-center justify-center font-bold text-xs">
                            {{ mb_substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="hidden md:inline font-medium">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded {{ Auth::user()->isSuperAdmin() ? 'bg-accent-2 text-primary' : 'bg-surface text-accent' }}">
                            {{ Auth::user()->isSuperAdmin() ? 'সুপার অ্যাডমিন' : 'এডিটর' }}
                        </span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Dropdown Content -->
                    <div x-show="userDropdownOpen" x-transition.origin.top.right class="absolute right-0 mt-2 w-48 bg-primary rounded-xs border border-surface shadow-none py-1 z-50 text-info" style="display:none;">
                        <div class="px-4 py-2 text-xs border-b border-surface text-neutral-2">
                            {{ Auth::user()->email }}
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-info hover:bg-surface transition-colors no-underline">
                            প্রোফাইল সেটিংস
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-accent-2 hover:bg-rose-50 transition-colors">
                                লগআউট
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Admin Container: Sidebar + Content -->
    <div class="flex-grow flex">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'" class="fixed md:sticky md:top-[57px] md:h-[calc(100vh-57px)] inset-y-0 left-0 z-40 w-64 bg-primary border-r border-surface transition-transform duration-200 ease-in-out flex flex-col pt-16 md:pt-0 shrink-0">
            <div class="p-4 flex-grow overflow-y-auto space-y-1">
                <!-- Nav Group: Overview -->
                <div class="text-[11px] font-bold uppercase tracking-wider text-neutral-2 px-3 py-1">
                    মেনু
                </div>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.dashboard') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>ড্যাশবোর্ড</span>
                </a>

                <a href="{{ route('admin.news.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.news.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    <span>সংবাদ ও বিজ্ঞপ্তি</span>
                </a>

                <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.events.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>কর্মসূচি ও ইভেন্ট</span>
                </a>

                <a href="{{ route('admin.committee.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.committee.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>নেতৃত্ব ও কমিটি</span>
                </a>

                <a href="{{ route('admin.branches.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.branches.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span>ক্যাম্পাস ও শাখা</span>
                </a>

                <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.gallery.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>ফটো গ্যালারি</span>
                </a>

                <a href="{{ route('admin.sliders.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.sliders.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z M9 10a1 1 0 100-2 1 1 0 000 2z M6 18l4-5 3 4 3-3 4 5H6z"></path></svg>
                    <span>হোমপেজ স্লাইডার</span>
                </a>

                <a href="{{ route('admin.notices.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.notices.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <span>নোটিশ ও ঘোষণা</span>
                </a>

                <a href="{{ route('admin.publications.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.publications.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span>প্রকাশনা ও বই</span>
                </a>

                <!-- Applications & Messages with Badges -->
                <div class="text-[11px] font-bold uppercase tracking-wider text-neutral-2 px-3 pt-3 pb-1">
                    আবেদন ও যোগাযোগ
                </div>

                <a href="{{ route('admin.applications.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.applications.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>সদস্যপদ আবেদন</span>
                    </div>
                    @php $newApps = \App\Models\MembershipApplication::where('status', 'new')->count(); @endphp
                    @if($newApps > 0)
                        <span class="px-1.5 py-0.5 text-xs font-bold rounded-full bg-accent-1 text-primary">{{ $newApps }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.messages.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.messages.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>যোগাযোগ বার্তা</span>
                    </div>
                    @php $unreadMsgs = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                    @if($unreadMsgs > 0)
                        <span class="px-1.5 py-0.5 text-xs font-bold rounded-full bg-accent-2 text-primary">{{ $unreadMsgs }}</span>
                    @endif
                </a>

                <!-- Super Admin Section -->
                @if(Auth::user()->isSuperAdmin())
                    <!-- Mail Management -->
                    <div class="text-[11px] font-bold uppercase tracking-wider text-neutral-2 px-3 pt-3 pb-1">
                        ইমেইল ও যোগাযোগ
                    </div>

                    <a href="{{ route('admin.mail.compose') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.mail.compose') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        <span>মেইল কম্পোজার</span>
                    </a>

                    <a href="{{ route('admin.mail.logs') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.mail.logs*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span>মেইল লগ</span>
                    </a>

                    <a href="{{ route('admin.settings.mail') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.settings.mail*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>মেইল সেটিংস</span>
                    </a>

                    <!-- Security & Firewall Section -->
                    <div class="text-[11px] font-bold uppercase tracking-wider text-neutral-2 px-3 pt-3 pb-1 flex items-center justify-between">
                        <span>নিরাপত্তা ও ফায়ারওয়াল</span>
                        @php $activeBlockedCount = \App\Models\SecurityBlockedIp::where('is_active', true)->count(); @endphp
                        @if($activeBlockedCount > 0)
                            <span class="px-1.5 py-0.2 text-[10px] font-bold rounded-full bg-rose-500 text-white">{{ $activeBlockedCount }}</span>
                        @endif
                    </div>

                    <a href="{{ route('admin.security.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.security.index') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>সিকিউরিটি ওভারভিউ</span>
                    </a>

                    <a href="{{ route('admin.security.blocked') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.security.blocked*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        <span>আইপি ব্লকলিস্ট</span>
                    </a>

                    <a href="{{ route('admin.security.logs') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.security.logs*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span>অ্যাক্টিভিটি ও অ্যাটাক লগ</span>
                    </a>

                    <a href="{{ route('admin.security.settings') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.security.settings*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>ফায়ারওয়াল ও 2FA সেটিংস</span>
                    </a>

                    <!-- Administration Section -->
                    <div class="text-[11px] font-bold uppercase tracking-wider text-neutral-2 px-3 pt-3 pb-1">
                        প্রশাসন (সেটিংস ও ইউজারস)
                    </div>

                    <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.settings.edit') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>সাইট সেটিংস</span>
                    </a>

                    <a href="{{ route('admin.developer.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.developer.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        <span>ডেভেলপার তথ্য</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xs font-medium text-sm transition-colors no-underline {{ request()->routeIs('admin.users.*') ? 'bg-accent text-primary font-semibold' : 'text-info hover:bg-surface hover:text-accent' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>অ্যাডমিন ইউজারস</span>
                    </a>
                @endif
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0 max-w-7xl">
            <!-- Flash Alerts -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-300 text-emerald-900 rounded-xs flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border border-rose-300 text-rose-900 rounded-xs flex items-center gap-3">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-300 text-rose-900 rounded-xs">
                    <div class="font-bold mb-1">ফর্ম জমা দিতে কিছু ত্রুটি হয়েছে:</div>
                    <ul class="list-disc list-inside text-sm space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
