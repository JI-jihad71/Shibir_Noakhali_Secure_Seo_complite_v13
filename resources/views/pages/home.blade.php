@extends('layouts.public')

@section('title', __('messages.site_title'))
@section('meta_description', __('messages.hero_subtext'))

@section('content')

{{-- ============================================================ --}}
{{-- NOTICE TICKER BAR — shown if any active notices exist        --}}
{{-- ============================================================ --}}
@if($notices->isNotEmpty())
<div class="relative z-30 border-b border-slate-200/90 overflow-hidden" x-data="{ paused: false }">
    @php
        $hasImportant = $notices->where('is_important', true)->isNotEmpty();
        $tickerBg = $hasImportant ? 'bg-rose-50/90 text-rose-900 border-rose-200' : 'bg-sky-50/90 text-[#114575] border-sky-200';
        $labelBg = $hasImportant ? 'bg-gradient-to-r from-rose-600 to-rose-700 text-white' : 'bg-gradient-to-r from-[#114575] to-[#0c3358] text-white';
    @endphp
    <div class="flex items-stretch {{ $tickerBg }} min-h-[38px] sm:min-h-[40px]">
        {{-- Compact Responsive Label --}}
        <div class="shrink-0 px-2.5 sm:px-4 flex items-center {{ $labelBg }} text-[11px] sm:text-xs font-bold tracking-wide gap-1 shadow-xs">
            <svg class="w-3.5 h-3.5 animate-bounce shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
            </svg>
            <span class="hidden xs:inline">{{ $hasImportant ? 'জরুরি বিজ্ঞপ্তি' : 'নোটিশ' }}</span>
            <span class="xs:hidden">বিজ্ঞপ্তি</span>
        </div>
        {{-- Scrolling ticker --}}
        <div class="flex-1 overflow-hidden relative" @mouseenter="paused = true" @mouseleave="paused = false" @touchstart="paused = true" @touchend="setTimeout(() => paused = false, 3000)">
            <div class="flex items-center h-full py-1.5 sm:py-2">
                <div class="ticker-track flex items-center gap-6 sm:gap-8 whitespace-nowrap" :class="paused ? 'animation-paused' : ''">
                    @foreach($notices as $notice)
                        <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium shrink-0">
                            @if($notice->is_important)
                                <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0 animate-ping"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-[#00B3F1] shrink-0"></span>
                            @endif
                            @if($notice->link)
                                <a href="{{ $notice->link }}" class="hover:underline no-underline text-inherit font-semibold" target="{{ str_starts_with($notice->link, 'http') ? '_blank' : '_self' }}" rel="noopener">
                                    {{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}
                                </a>
                            @else
                                <span class="font-semibold">{{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}</span>
                            @endif
                        </span>
                        <span class="text-current/30 shrink-0">•</span>
                    @endforeach
                    {{-- Duplicate for seamless loop --}}
                    @foreach($notices as $notice)
                        <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium shrink-0">
                            @if($notice->is_important)
                                <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0 animate-ping"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-[#00B3F1] shrink-0"></span>
                            @endif
                            @if($notice->link)
                                <a href="{{ $notice->link }}" class="hover:underline no-underline text-inherit font-semibold" target="{{ str_starts_with($notice->link, 'http') ? '_blank' : '_self' }}" rel="noopener">
                                    {{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}
                                </a>
                            @else
                                <span class="font-semibold">{{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}</span>
                            @endif
                        </span>
                        <span class="text-current/30 shrink-0">•</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ============================================================ --}}
{{-- HERO: Dynamic Slider Carousel (All screen sizes optimized)   --}}
{{-- ============================================================ --}}
@if($sliders->isNotEmpty())
<section
    class="relative bg-gradient-to-br from-[#0c3358] via-[#114575] to-[#082038] overflow-hidden"
    x-data="{
        current: 0,
        total: {{ $sliders->count() }},
        autoplay: null,
        interval: 5500,
        init() {
            this.startAutoplay();
        },
        startAutoplay() {
            if (this.total > 1) {
                this.autoplay = setInterval(() => this.next(), this.interval);
            }
        },
        stopAutoplay() {
            if (this.autoplay) {
                clearInterval(this.autoplay);
            }
        },
        next() {
            this.current = (this.current + 1) % this.total;
        },
        prev() {
            this.current = (this.current - 1 + this.total) % this.total;
        },
        goTo(index) {
            this.current = index;
        },
        /* Swipe support for mobile screens */
        touchStartX: 0,
        handleTouchStart(e) { this.touchStartX = e.touches[0].clientX; },
        handleTouchEnd(e) {
            const diff = this.touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 40) { diff > 0 ? this.next() : this.prev(); }
        }
    }"
    @mouseenter="stopAutoplay()"
    @mouseleave="startAutoplay()"
    @touchstart.passive="handleTouchStart($event); stopAutoplay();"
    @touchend.passive="handleTouchEnd($event); startAutoplay();"
>
    {{-- Fluid responsive height container --}}
    <div class="relative w-full min-h-[360px] xs:min-h-[400px] sm:min-h-[440px] md:min-h-[480px] lg:min-h-[520px] xl:min-h-[560px] overflow-hidden flex items-center">
        @foreach($sliders as $index => $slide)
        <div
            x-show="current === {{ $index }}"
            x-transition:enter="transition-opacity duration-700 ease-in-out"
            x-transition:enter-start="opacity-0 scale-105"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition-opacity duration-700 ease-in-out"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0c3358] via-[#114575] to-[#082038] flex items-center"
            {{ $index === 0 ? '' : 'style=display:none' }}
        >
            @if($slide->image_path)
                <img
                    src="{{ storage_file_url($slide->image_path) }}"
                    alt="{{ $slide->display_title }}"
                    onerror="this.style.display='none'"
                    class="absolute inset-0 w-full h-full object-cover object-center"
                    {{ $index === 0 ? 'loading=eager fetchpriority=high' : 'loading=lazy' }}
                >
            @endif

            {{-- Rich Multi-stop Dark Overlay Gradient for high contrast and photo depth --}}
            <div class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-r from-[#071d33]/95 via-[#0c3358]/85 to-black/40"></div>

            {{-- Slide content --}}
            @if($slide->display_title || $slide->display_subtitle || $slide->display_button_text)
            <div class="relative z-10 w-full py-10 xs:py-12 sm:py-16 md:py-20">
                <div class="container-custom space-y-3 sm:space-y-4">
                    {{-- Organization badge --}}
                    <div class="inline-flex items-center gap-2 bg-white/15 text-sky-200 px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-md border border-white/20 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-[#00B3F1] animate-pulse"></span>
                        <span>{{ $siteSettings['org_short_name'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির' }}</span>
                    </div>

                    @if($slide->display_title)
                        <h1 class="font-display text-2xl xs:text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight max-w-3xl drop-shadow-lg text-pretty">
                            {{ $slide->display_title }}
                        </h1>
                    @endif

                    @if($slide->display_subtitle)
                        <p class="text-xs xs:text-sm sm:text-base md:text-lg text-slate-200/90 max-w-2xl leading-relaxed drop-shadow-md line-clamp-3 sm:line-clamp-none">
                            {{ $slide->display_subtitle }}
                        </p>
                    @endif

                    {{-- CTA Buttons --}}
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3.5 pt-2 sm:pt-3">
                        @if($slide->display_button_text && $slide->button_link)
                            <a href="{{ $slide->button_link }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] text-white font-bold text-xs sm:text-sm px-5 sm:px-7 py-2.5 sm:py-3 rounded-xl transition-all shadow-lg hover:shadow-xl no-underline" target="{{ str_starts_with($slide->button_link, 'http') ? '_blank' : '_self' }}">
                                <span>{{ $slide->display_button_text }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        @endif
                        <a href="{{ url('/membership') }}" class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-sm px-4 sm:px-6 py-2.5 sm:py-3 rounded-xl backdrop-blur-md border border-white/25 transition-all no-underline shadow-sm">
                            <span>{{ __('messages.btn_join') }}</span>
                        </a>
                        <a href="{{ url('/about') }}" class="inline-flex items-center gap-1.5 text-white/85 hover:text-white font-medium text-xs sm:text-sm px-3 py-2 transition-colors no-underline">
                            <span>আমাদের পরিচিতি &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Prev / Next arrows --}}
    @if($sliders->count() > 1)
    <button
        @click="prev()"
        class="hidden sm:flex absolute left-3 md:left-6 top-1/2 -translate-y-1/2 z-20 w-10 sm:w-12 h-10 sm:h-12 items-center justify-center bg-black/40 hover:bg-black/70 text-white rounded-full backdrop-blur-md transition-all focus:outline-none focus:ring-2 focus:ring-white/60 shadow-lg"
        aria-label="Previous slide"
    >
        <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
    </button>
    <button
        @click="next()"
        class="hidden sm:flex absolute right-3 md:right-6 top-1/2 -translate-y-1/2 z-20 w-10 sm:w-12 h-10 sm:h-12 items-center justify-center bg-black/40 hover:bg-black/70 text-white rounded-full backdrop-blur-md transition-all focus:outline-none focus:ring-2 focus:ring-white/60 shadow-lg"
        aria-label="Next slide"
    >
        <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
    </button>

    {{-- Indicator dots --}}
    <div class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2 bg-black/30 backdrop-blur-sm px-3 py-1.5 rounded-full">
        @foreach($sliders as $index => $slide)
        <button
            @click="goTo({{ $index }})"
            :class="current === {{ $index }} ? 'bg-[#00B3F1] w-7 sm:w-8' : 'bg-white/60 w-2.5 sm:w-3 hover:bg-white'"
            class="h-2.5 rounded-full transition-all duration-300 focus:outline-none shadow-xs"
            aria-label="Go to slide {{ $index + 1 }}"
        ></button>
        @endforeach
    </div>
    @endif
</section>

@else
{{-- ── Fallback static hero ── --}}
<section class="bg-gradient-to-br from-[#0c3358] via-[#114575] to-[#082038] text-white py-14 sm:py-20 md:py-24 relative overflow-hidden">
    <div class="container-custom text-center space-y-4 sm:space-y-6 relative z-10">
        <div class="inline-flex items-center gap-2 bg-white/10 text-sky-200 px-3.5 py-1 sm:py-1.5 rounded-full text-xs font-semibold backdrop-blur-sm border border-white/15">
            <span class="w-2 h-2 rounded-full bg-[#00B3F1] animate-pulse"></span>
            {{ __('messages.site_subtitle') }}
        </div>

        <h1 class="font-display text-2xl xs:text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight max-w-4xl mx-auto">
            {{ __('messages.hero_headline') }}
        </h1>

        <p class="text-xs sm:text-base md:text-lg text-slate-200 max-w-3xl mx-auto leading-relaxed">
            {{ __('messages.hero_subtext') }}
        </p>

        <div class="flex flex-wrap justify-center items-center gap-2.5 sm:gap-3 pt-2">
            <a href="{{ route('membership') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] text-white font-bold text-xs sm:text-base px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl transition-all shadow-lg hover:shadow-xl no-underline">
                <span>{{ __('messages.btn_join_full') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-base px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl backdrop-blur-sm border border-white/20 transition-all no-underline">
                {{ __('messages.btn_learn_more') }}
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-base px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl backdrop-blur-sm border border-white/20 transition-all no-underline">
                {{ __('messages.nav_contact') }}
            </a>
        </div>
    </div>
</section>
@endif

<!-- Section 1: Latest News & Press Releases -->
<section class="bg-[#F8FAFC] py-10 sm:py-14 md:py-16">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 sm:gap-3 mb-6 sm:mb-8 md:mb-10">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-2.5 py-0.5 rounded-full mb-1">
                    সর্বশেষ আপডেট
                </span>
                <h2 class="font-display text-xl sm:text-2xl md:text-3xl font-bold text-[#114575]">{{ __('messages.latest_news') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('messages.latest_news_subtitle') }}</p>
            </div>
            <a href="{{ route('news.index') }}" class="text-xs sm:text-sm text-[#00B3F1] hover:text-[#0284c7] font-semibold transition-colors no-underline inline-flex items-center gap-1">
                <span>{{ __('messages.btn_view_all') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($latestNews as $news)
                <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden flex flex-col justify-between shadow-xs hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                    <div>
                        <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                            @if($news->featured_image)
                                <img src="{{ storage_file_url($news->featured_image) }}" alt="{{ $news->display_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[#114575] font-display text-xl font-bold bg-slate-100">
                                    বিআই
                                </div>
                            @endif
                            <span class="absolute top-2.5 left-2.5 bg-[#114575]/90 backdrop-blur-sm text-white text-[10px] sm:text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">
                                {{ $news->category }}
                            </span>
                        </div>
                        <div class="p-4 sm:p-5 space-y-1.5 sm:space-y-2">
                            <span class="text-[11px] sm:text-xs text-slate-400 block">
                                {{ $news->published_at ? $news->published_at->format('d F, Y') : '' }}
                            </span>
                            <h3 class="font-display text-sm sm:text-base font-bold text-slate-800 group-hover:text-[#00B3F1] transition-colors leading-snug line-clamp-2">
                                <a href="{{ route('news.show', $news->slug) }}" class="no-underline text-inherit">
                                    {{ $news->display_title }}
                                </a>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $news->display_excerpt }}
                            </p>
                        </div>
                    </div>
                    <div class="p-4 sm:p-5 pt-0">
                        <a href="{{ route('news.show', $news->slug) }}" class="text-xs sm:text-sm font-semibold text-[#00B3F1] group-hover:text-[#0284c7] inline-flex items-center gap-1 no-underline">
                            <span>{{ __('messages.btn_read_more') }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                    কোন সংবাদ প্রকাশিত হয়নি।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 2: Upcoming Events & Programs -->
<section class="bg-white py-10 sm:py-14 md:py-16 border-y border-slate-200/80">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 sm:gap-3 mb-6 sm:mb-8 md:mb-10">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-2.5 py-0.5 rounded-full mb-1">
                    কর্মসূচি
                </span>
                <h2 class="font-display text-xl sm:text-2xl md:text-3xl font-bold text-[#114575]">{{ __('messages.upcoming_events') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('messages.upcoming_events_subtitle') }}</p>
            </div>
            <a href="{{ route('events.index') }}" class="text-xs sm:text-sm text-[#00B3F1] hover:text-[#0284c7] font-semibold transition-colors no-underline inline-flex items-center gap-1">
                <span>সকল কর্মসূচি</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            @forelse($upcomingEvents as $event)
                <div class="bg-slate-50/70 hover:bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 flex flex-col justify-between shadow-xs hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                    <div class="space-y-2.5 sm:space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="bg-[#114575] text-white text-[11px] sm:text-xs font-bold px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full shadow-xs">
                                {{ $event->event_date->format('d M, Y') }}
                            </span>
                            @if($event->event_time)
                                <span class="text-xs text-slate-500 font-medium">{{ $event->event_time }}</span>
                            @endif
                        </div>
                        <h3 class="font-display text-base sm:text-lg font-bold text-[#114575] leading-snug group-hover:text-[#00B3F1] transition-colors">
                            <a href="{{ route('events.show', $event->slug) }}" class="no-underline text-inherit">
                                {{ $event->display_title }}
                            </a>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 flex items-start gap-1.5">
                            <svg class="w-4 h-4 text-[#00B3F1] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $event->display_venue }}</span>
                        </p>
                        @if($event->display_description)
                            <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $event->display_description }}
                            </p>
                        @endif
                    </div>
                    <div class="pt-3 sm:pt-4 border-t border-slate-200/70 mt-3 sm:mt-4">
                        <a href="{{ route('events.show', $event->slug) }}" class="text-xs sm:text-sm font-semibold text-[#00B3F1] group-hover:text-[#0284c7] no-underline inline-flex items-center gap-1">
                            <span>বিস্তারিত জানুন</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-slate-50 rounded-2xl border border-slate-200">
                    বর্তমানে কোন নির্ধারিত আসন্ন কর্মসূচি নেই।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 3: Leadership Highlight -->
<section class="bg-[#F8FAFC] py-10 sm:py-14 md:py-16">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 sm:gap-3 mb-6 sm:mb-8 md:mb-10">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-2.5 py-0.5 rounded-full mb-1">
                    দায়িত্বশীল ফোরাম
                </span>
                <h2 class="font-display text-xl sm:text-2xl md:text-3xl font-bold text-[#114575]">{{ __('messages.leadership_highlight') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('messages.leadership_subtitle') }}</p>
            </div>
            <a href="{{ route('leadership') }}" class="text-xs sm:text-sm text-[#00B3F1] hover:text-[#0284c7] font-semibold transition-colors no-underline inline-flex items-center gap-1">
                <span>পূর্ণাঙ্গ কমিটি</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($leaders as $leader)
                <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 text-center shadow-xs hover:shadow-lg transition-all duration-300 hover:-translate-y-1 flex flex-col items-center">
                    <div class="w-20 sm:w-24 h-20 sm:h-24 rounded-full overflow-hidden border-3 border-[#00B3F1] shadow-sm mb-3">
                        @if($leader->photo)
                            <img src="{{ storage_file_url($leader->photo) }}" alt="{{ $leader->display_name }}" class="w-full h-full object-cover" loading="lazy">
                        @else
                            <div class="w-full h-full bg-[#114575] text-white flex items-center justify-center font-bold text-xl sm:text-2xl font-display">
                                {{ mb_substr($leader->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-display text-base sm:text-lg font-bold text-[#114575]">{{ $leader->display_name }}</h3>
                        <span class="inline-block bg-sky-100 text-[#0284c7] text-[11px] sm:text-xs font-bold px-2.5 sm:px-3 py-0.5 rounded-full mt-1">{{ $leader->display_position }}</span>
                        @if($leader->unit_name)
                            <p class="text-xs text-slate-500 mt-1">{{ $leader->display_unit_name }}</p>
                        @endif
                    </div>
                    @if($leader->bio)
                        <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">{{ $leader->bio }}</p>
                    @endif
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                    নেতৃত্বের তালিকা শীঘ্রই প্রকাশিত হবে।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 4: Branches & Campus Network Preview -->
<section class="bg-white py-10 sm:py-14 md:py-16 border-y border-slate-200/80">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 sm:gap-3 mb-6 sm:mb-8 md:mb-10">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-2.5 py-0.5 rounded-full mb-1">
                    উপজেলা ও ক্যাম্পাস নেটওয়ার্ক
                </span>
                <h2 class="font-display text-xl sm:text-2xl md:text-3xl font-bold text-[#114575]">{{ __('messages.branches_title') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('messages.branches_subtitle') }}</p>
            </div>
            <a href="{{ route('branches.index') }}" class="text-xs sm:text-sm text-[#00B3F1] hover:text-[#0284c7] font-semibold transition-colors no-underline inline-flex items-center gap-1">
                <span>সকল শাখাসমূহ</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            @forelse($branches as $branch)
                <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden flex flex-col justify-between shadow-xs hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                    <div>
                        <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                            @if($branch->cover_image)
                                <img src="{{ storage_file_url($branch->cover_image) }}" alt="{{ $branch->display_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-slate-100 text-[#114575] p-4 text-center">
                                    <svg class="w-8 sm:w-10 h-8 sm:h-10 text-[#114575]/40 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#114575]/70">{{ $branch->institution_type_label }}</span>
                                </div>
                            @endif
                            <span class="absolute top-2.5 left-2.5 bg-[#114575]/90 backdrop-blur-sm text-white text-[10px] sm:text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">
                                {{ $branch->institution_type_label }}
                            </span>
                        </div>
                        <div class="p-4 sm:p-5 space-y-1.5 sm:space-y-2">
                            @if($branch->display_location)
                                <span class="text-xs text-slate-500 flex items-center gap-1 font-normal">
                                    <svg class="w-3.5 h-3.5 text-[#00B3F1] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>{{ $branch->display_location }}</span>
                                </span>
                            @endif
                            <h3 class="font-display text-base sm:text-lg font-bold text-[#114575] leading-snug group-hover:text-[#00B3F1] transition-colors">
                                <a href="{{ route('branches.show', $branch->slug) }}" class="no-underline text-inherit">
                                    {{ $branch->display_name }}
                                </a>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($branch->display_description), 110) }}
                            </p>
                        </div>
                    </div>
                    <div class="p-4 sm:p-5 pt-0">
                        <a href="{{ route('branches.show', $branch->slug) }}" class="text-xs sm:text-sm font-semibold text-[#00B3F1] group-hover:text-[#0284c7] inline-flex items-center gap-1 no-underline">
                            <span>বিস্তারিত দেখুন</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-slate-50 rounded-2xl border border-slate-200">
                    শাখার তালিকা শীঘ্রই প্রকাশিত হবে।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 5: Photo Gallery Preview -->
<section class="bg-[#F8FAFC] py-10 sm:py-14 md:py-16">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 sm:gap-3 mb-6 sm:mb-8 md:mb-10">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-2.5 py-0.5 rounded-full mb-1">
                    স্থিরচিত্র সংগ্রহশালা
                </span>
                <h2 class="font-display text-xl sm:text-2xl md:text-3xl font-bold text-[#114575]">{{ __('messages.gallery_title') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('messages.gallery_subtitle') }}</p>
            </div>
            <a href="{{ route('gallery.index') }}" class="text-xs sm:text-sm text-[#00B3F1] hover:text-[#0284c7] font-semibold transition-colors no-underline inline-flex items-center gap-1">
                <span>সকল অ্যালবাম</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @forelse($albums as $album)
                <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden flex flex-col justify-between shadow-xs hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                    <div>
                        <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                            @if($album->cover_image)
                                <img src="{{ storage_file_url($album->cover_image) }}" alt="{{ $album->display_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center font-display font-bold text-[#114575] text-lg sm:text-xl bg-slate-100">
                                    বিআই গ্যালারি
                                </div>
                            @endif
                            <span class="absolute bottom-2.5 right-2.5 bg-black/70 text-white text-[11px] sm:text-xs font-bold px-2.5 py-0.5 sm:py-1 rounded-full flex items-center gap-1 backdrop-blur-sm shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#00B3F1]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $album->photos_count }} টি ছবি
                            </span>
                        </div>
                        <div class="p-4 sm:p-5 space-y-1.5 sm:space-y-2">
                            @if($album->event_date)
                                <span class="text-[11px] sm:text-xs text-slate-400 block">
                                    {{ $album->event_date->format('d F, Y') }}
                                </span>
                            @endif
                            <h3 class="font-display text-base sm:text-lg font-bold text-[#114575] leading-snug group-hover:text-[#00B3F1] transition-colors">
                                <a href="{{ route('gallery.show', $album->slug) }}" class="no-underline text-inherit">
                                    {{ $album->display_title }}
                                </a>
                            </h3>
                            @if($album->description)
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ $album->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="p-4 sm:p-5 pt-0">
                        <a href="{{ route('gallery.show', $album->slug) }}" class="text-xs sm:text-sm font-semibold text-[#00B3F1] group-hover:text-[#0284c7] no-underline inline-flex items-center gap-1">
                            <span>অ্যালবাম দেখুন</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                    কোন ফটো অ্যালবাম পাওয়া যায়নি।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 6: Publications Showcase -->
<section class="bg-white py-10 sm:py-14 md:py-16 border-y border-slate-200/80">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 sm:gap-3 mb-6 sm:mb-8 md:mb-10">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-2.5 py-0.5 rounded-full mb-1">
                    সাহিত্য ও পাঠ্যবই
                </span>
                <h2 class="font-display text-xl sm:text-2xl md:text-3xl font-bold text-[#114575]">{{ __('messages.publications_title') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('messages.publications_subtitle') }}</p>
            </div>
            <a href="{{ route('publications.index') }}" class="text-xs sm:text-sm text-[#00B3F1] hover:text-[#0284c7] font-semibold transition-colors no-underline inline-flex items-center gap-1">
                <span>সকল প্রকাশনা</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            @forelse($publications as $pub)
                <div class="bg-slate-50/70 hover:bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 flex items-start gap-3 sm:gap-4 shadow-xs hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                    <div class="w-18 sm:w-20 h-24 sm:h-28 bg-white shrink-0 rounded-xl overflow-hidden border border-slate-200 shadow-xs">
                        @if($pub->cover_image)
                            <img src="{{ storage_file_url($pub->cover_image) }}" alt="{{ $pub->display_title }}" class="w-full h-full object-cover" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-bold text-[#114575] text-xs bg-slate-100">
                                PDF
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-between flex-grow min-h-[96px] sm:min-h-[112px] space-y-2">
                        <div>
                            <h3 class="font-display text-sm sm:text-base font-bold text-[#114575] leading-snug">
                                {{ $pub->display_title }}
                            </h3>
                            @if($pub->display_description)
                                <p class="text-xs text-slate-500 line-clamp-2 mt-1">{{ $pub->display_description }}</p>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-[11px] sm:text-xs text-slate-400 font-medium">{{ $pub->file_size }}</span>
                            <a href="{{ route('publications.download', $pub->slug) }}" class="text-xs font-semibold text-white bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-lg shadow-xs hover:shadow-sm no-underline">
                                {{ __('messages.btn_download') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-slate-50 rounded-2xl border border-slate-200">
                    কোন প্রকাশনা উপলব্ধ নেই।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 7: Full Membership Call to Action Banner -->
<section class="bg-gradient-to-r from-[#114575] via-[#0c3358] to-[#114575] text-white py-12 sm:py-16">
    <div class="container-custom text-center space-y-4 sm:space-y-5 max-w-3xl">
        <h2 class="font-display text-xl xs:text-2xl sm:text-3xl md:text-4xl font-bold text-white leading-tight">
            {{ __('messages.join_banner_title') }}
        </h2>
        <p class="text-xs sm:text-sm md:text-base text-slate-200 leading-relaxed">
            {{ __('messages.join_banner_subtitle') }}
        </p>
        <div class="pt-1.5 sm:pt-2">
            <a href="{{ route('membership') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] text-white font-bold text-xs sm:text-base px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl transition-all shadow-lg hover:shadow-xl no-underline">
                <span>অনলাইনে সদস্যপদ ফরম পূরণ করুন</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</section>

<!-- Section 8: Quick Contact & Office Strip -->
<section class="bg-[#F8FAFC] py-10 sm:py-14 md:py-16">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2 sm:gap-3 mb-6 sm:mb-8 md:mb-10">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0284c7] bg-sky-100 px-2.5 py-0.5 rounded-full mb-1">
                    সরাসরি যোগাযোগ
                </span>
                <h2 class="font-display text-xl sm:text-2xl md:text-3xl font-bold text-[#114575]">{{ __('messages.contact_strip_title') }}</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('messages.contact_strip_subtitle') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="text-xs sm:text-sm text-[#00B3F1] hover:text-[#0284c7] font-semibold transition-colors no-underline inline-flex items-center gap-1">
                <span>যোগাযোগ ফরম পূরণ করুন</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <!-- Office Address Card -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 flex items-start gap-3 sm:gap-4 shadow-xs hover:shadow-md transition-all">
                <div class="w-10 sm:w-12 h-10 sm:h-12 rounded-xl bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <h3 class="font-display text-sm sm:text-base font-bold text-[#114575]">কার্যালয়ের ঠিকানা</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">{{ $contactAddress }}</p>
                </div>
            </div>

            <!-- Phone & Helpline Card -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 flex items-start gap-3 sm:gap-4 shadow-xs hover:shadow-md transition-all">
                <div class="w-10 sm:w-12 h-10 sm:h-12 rounded-xl bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </div>
                <div>
                    <h3 class="font-display text-sm sm:text-base font-bold text-[#114575]">হটলাইন ও ফোন</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1 font-mono font-medium">
                        <a href="tel:{{ $contactPhone }}" class="hover:underline text-inherit no-underline">{{ $contactPhone }}</a>
                    </p>
                </div>
            </div>

            <!-- Email & Inquiries Card -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 flex items-start gap-3 sm:gap-4 shadow-xs hover:shadow-md transition-all">
                <div class="w-10 sm:w-12 h-10 sm:h-12 rounded-xl bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-display text-sm sm:text-base font-bold text-[#114575]">ইমেইল ও অনুসন্ধান</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1">
                        <a href="mailto:{{ $contactEmail }}" class="hover:underline text-[#00B3F1] font-medium no-underline">{{ $contactEmail }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
