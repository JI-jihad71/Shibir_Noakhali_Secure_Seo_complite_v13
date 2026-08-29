@extends('layouts.public')

@section('title', __('messages.site_title'))
@section('meta_description', __('messages.hero_subtext'))

@section('content')

{{-- ============================================================ --}}
{{-- NOTICE TICKER BAR — shown if any active notices exist        --}}
{{-- ============================================================ --}}
@if($notices->isNotEmpty())
<div class="relative z-30 border-b border-surface overflow-hidden" x-data="{ paused: false }">
    {{-- Important notices: red; regular: blue --}}
    @php
        $hasImportant = $notices->where('is_important', true)->isNotEmpty();
        $tickerColor = $hasImportant
            ? 'bg-rose-50 border-rose-200 text-rose-800'
            : 'bg-[#EEF6FF] border-surface text-accent';
        $labelColor = $hasImportant ? 'bg-rose-600 text-white' : 'bg-accent text-primary';
    @endphp
    <div class="flex items-stretch {{ $tickerColor }} min-h-[38px]">
        {{-- Label --}}
        <div class="flex-shrink-0 px-4 flex items-center {{ $labelColor }} text-[11px] font-bold uppercase tracking-wider gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
            </svg>
            <span class="hidden sm:inline">{{ $hasImportant ? 'জরুরি বিজ্ঞপ্তি' : 'নোটিশ' }}</span>
            <span class="sm:hidden">📢</span>
        </div>
        {{-- Scrolling ticker --}}
        <div class="flex-1 overflow-hidden relative" @mouseenter="paused = true" @mouseleave="paused = false" @touchstart="paused = true" @touchend="setTimeout(() => paused = false, 3000)">
            <div class="flex items-center h-full py-2">
                <div class="ticker-track flex items-center gap-8 whitespace-nowrap" :class="paused ? 'animation-paused' : ''">
                    @foreach($notices as $notice)
                        <span class="inline-flex items-center gap-2 text-sm font-medium flex-shrink-0">
                            @if($notice->is_important)
                                <span class="w-2 h-2 rounded-full bg-rose-500 flex-shrink-0 animate-pulse"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-accent-1 flex-shrink-0"></span>
                            @endif
                            @if($notice->link)
                                <a href="{{ $notice->link }}" class="hover:underline no-underline text-inherit" target="{{ str_starts_with($notice->link, 'http') ? '_blank' : '_self' }}" rel="noopener">
                                    {{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}
                                </a>
                            @else
                                <span>{{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}</span>
                            @endif
                        </span>
                        <span class="text-current/30 flex-shrink-0">•</span>
                    @endforeach
                    {{-- Duplicate for seamless loop --}}
                    @foreach($notices as $notice)
                        <span class="inline-flex items-center gap-2 text-sm font-medium flex-shrink-0">
                            @if($notice->is_important)
                                <span class="w-2 h-2 rounded-full bg-rose-500 flex-shrink-0 animate-pulse"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-accent-1 flex-shrink-0"></span>
                            @endif
                            @if($notice->link)
                                <a href="{{ $notice->link }}" class="hover:underline no-underline text-inherit" target="{{ str_starts_with($notice->link, 'http') ? '_blank' : '_self' }}" rel="noopener">
                                    {{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}
                                </a>
                            @else
                                <span>{{ $notice->display_title }}{{ $notice->display_content ? ' — ' . Str::limit($notice->display_content, 80) : '' }}</span>
                            @endif
                        </span>
                        <span class="text-current/30 flex-shrink-0">•</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ============================================================ --}}
{{-- HERO: Dynamic Slider if slides exist, else static fallback   --}}
{{-- ============================================================ --}}
@if($sliders->isNotEmpty())
{{-- ── Dynamic Slider Carousel ── --}}
<section
    class="relative bg-accent overflow-hidden"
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
        /* Swipe support */
        touchStartX: 0,
        handleTouchStart(e) { this.touchStartX = e.touches[0].clientX; },
        handleTouchEnd(e) {
            const diff = this.touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) { diff > 0 ? this.next() : this.prev(); }
        }
    }"
    @mouseenter="stopAutoplay()"
    @mouseleave="startAutoplay()"
    @touchstart.passive="handleTouchStart($event); stopAutoplay();"
    @touchend.passive="handleTouchEnd($event); startAutoplay();"
>
    {{-- Fixed height container holding absolutely positioned cross-fading slides --}}
    <div class="relative w-full h-[280px] sm:h-[380px] md:h-[460px] lg:h-[540px] xl:h-[600px] overflow-hidden">
        @foreach($sliders as $index => $slide)
        <div
            x-show="current === {{ $index }}"
            x-transition:enter="transition-opacity duration-1000 ease-in-out"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-1000 ease-in-out"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 w-full h-full"
            {{ $index === 0 ? '' : 'style=display:none' }}
        >
            <img
                src="{{ storage_file_url($slide->image_path) }}"
                alt="{{ $slide->display_title ?? 'Slider image ' . ($index + 1) }}"
                class="absolute inset-0 w-full h-full object-cover"
                {{ $index === 0 ? 'loading=eager fetchpriority=high' : 'loading=lazy' }}
            >
            {{-- Dark overlay gradient for readability --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/35 to-transparent"></div>

            {{-- Slide content --}}
            @if($slide->display_title || $slide->display_subtitle || $slide->display_button_text)
            <div class="absolute inset-0 flex items-end">
                <div class="container-custom pb-10 sm:pb-14 space-y-3">
                    @if($slide->display_title)
                        <h2 class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-tight drop-shadow-lg max-w-3xl">
                            {{ $slide->display_title }}
                        </h2>
                    @endif
                    @if($slide->display_subtitle)
                        <p class="text-sm sm:text-base text-white/90 max-w-2xl leading-relaxed drop-shadow">
                            {{ $slide->display_subtitle }}
                        </p>
                    @endif
                    @if($slide->display_button_text && $slide->button_link)
                        <div class="pt-2">
                            <a href="{{ $slide->button_link }}" class="inline-flex items-center gap-2 bg-accent-1 hover:bg-[#00a0d8] text-primary font-bold text-sm px-5 py-2.5 rounded-none transition-colors no-underline shadow-lg" target="{{ str_starts_with($slide->button_link, 'http') ? '_blank' : '_self' }}">
                                {{ $slide->display_button_text }} →
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Prev / Next arrows (hidden on very small screens) --}}
    @if($sliders->count() > 1)
    <button
        @click="prev()"
        class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center bg-black/40 hover:bg-black/60 text-white rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-white/50"
        aria-label="Previous slide"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    <button
        @click="next()"
        class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center bg-black/40 hover:bg-black/60 text-white rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-white/50"
        aria-label="Next slide"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>

    {{-- Dot indicators --}}
    <div class="absolute bottom-3 sm:bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
        @foreach($sliders as $index => $slide)
        <button
            @click="goTo({{ $index }})"
            :class="current === {{ $index }} ? 'bg-white w-6' : 'bg-white/50 w-2.5'"
            class="h-2.5 rounded-full transition-all duration-300 focus:outline-none"
            aria-label="Go to slide {{ $index + 1 }}"
        ></button>
        @endforeach
    </div>
    @endif
</section>

@else
{{-- ── Fallback static hero ── --}}
<section class="bg-accent text-primary pt-section pb-band border-b border-accent relative overflow-hidden">
    <div class="container-custom text-center space-y-md relative z-10">
        <div class="inline-flex items-center gap-2 bg-accent-1 text-primary px-4 py-1 rounded-none text-caption uppercase tracking-wider font-bold">
            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
            {{ __('messages.site_subtitle') }}
        </div>

        <h1 class="font-display text-display-sm md:text-display-md lg:text-display-xl text-primary font-normal leading-tight tracking-normal">
            {{ __('messages.hero_headline') }}
        </h1>

        <p class="font-body text-body-lg-loose text-surface max-w-3xl mx-auto leading-relaxed">
            {{ __('messages.hero_subtext') }}
        </p>

        <div class="flex flex-wrap justify-center items-center gap-sm pt-xs">
            <x-btn-white-cta href="{{ route('membership') }}">
                {{ __('messages.btn_join_full') }} &rarr;
            </x-btn-white-cta>
            <x-btn-accent href="{{ route('about') }}">
                {{ __('messages.btn_learn_more') }}
            </x-btn-accent>
            <x-btn-filled href="{{ route('contact') }}">
                {{ __('messages.nav_contact') }}
            </x-btn-filled>
        </div>
    </div>
</section>
@endif

<!-- Section 1: Latest News & Press Releases -->
<section class="bg-primary py-section">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-2 mb-xl">
            <div>
                <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">সর্বশেষ আপডেট</span>
                <h2 class="font-display text-heading text-accent">{{ __('messages.latest_news') }}</h2>
                <p class="text-body-md text-neutral-2">{{ __('messages.latest_news_subtitle') }}</p>
            </div>
            <a href="{{ route('news.index') }}" class="text-body-md text-accent font-semibold hover:text-accent-1 transition-colors no-underline inline-flex items-center gap-1">
                {{ __('messages.btn_view_all') }} &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-lg">
            @forelse($latestNews as $news)
                <x-card class="flex flex-col justify-between group">
                    <div>
                        <div class="h-44 bg-surface relative overflow-hidden">
                            @if($news->featured_image)
                                <img src="{{ storage_file_url($news->featured_image) }}" alt="{{ $news->display_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-accent font-display text-xl font-bold bg-surface">
                                    বিআই
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 bg-accent text-primary text-[11px] font-bold px-2 py-0.5 rounded-none">
                                {{ $news->category }}
                            </span>
                        </div>
                        <div class="p-lg space-y-xs">
                            <span class="text-caption text-neutral-2 block font-normal">
                                {{ $news->published_at ? $news->published_at->format('d F, Y') : '' }}
                            </span>
                            <h3 class="font-display text-lg font-bold text-info group-hover:text-accent transition-colors leading-snug line-clamp-2">
                                <a href="{{ route('news.show', $news->slug) }}" class="no-underline text-inherit">
                                    {{ $news->display_title }}
                                </a>
                            </h3>
                            <p class="text-body-md text-info/75 line-clamp-3">
                                {{ $news->display_excerpt }}
                            </p>
                        </div>
                    </div>
                    <div class="p-lg pt-0">
                        <a href="{{ route('news.show', $news->slug) }}" class="text-body-md font-semibold text-accent hover:text-accent-1 inline-flex items-center gap-1 no-underline">
                            {{ __('messages.btn_read_more') }} &rarr;
                        </a>
                    </div>
                </x-card>
            @empty
                <div class="col-span-full py-8 text-center text-neutral-2">
                    কোন সংবাদ প্রকাশিত হয়নি।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 2: Upcoming Events & Programs (Surface Color-Blocked Band) -->
<section class="bg-surface py-section">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-2 mb-xl">
            <div>
                <span class="text-caption text-accent font-bold uppercase tracking-wider">কর্মসূচি</span>
                <h2 class="font-display text-heading text-accent">{{ __('messages.upcoming_events') }}</h2>
                <p class="text-body-md text-info/80">{{ __('messages.upcoming_events_subtitle') }}</p>
            </div>
            <a href="{{ route('events.index') }}" class="text-body-md text-accent font-semibold hover:text-on-primary transition-colors no-underline inline-flex items-center gap-1">
                সকল কর্মসূচি &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
            @forelse($upcomingEvents as $event)
                <x-card class="p-lg flex flex-col justify-between bg-primary border-surface">
                    <div class="space-y-sm">
                        <div class="flex items-center justify-between">
                            <span class="bg-accent text-primary text-xs font-bold px-2.5 py-1 rounded-none">
                                {{ $event->event_date->format('d M, Y') }}
                            </span>
                            @if($event->event_time)
                                <span class="text-xs text-neutral-2 font-medium">{{ $event->event_time }}</span>
                            @endif
                        </div>
                        <h3 class="font-display text-lg font-bold text-accent leading-snug">
                            <a href="{{ route('events.show', $event->slug) }}" class="no-underline text-inherit hover:text-accent-1">
                                {{ $event->display_title }}
                            </a>
                        </h3>
                        <p class="text-xs text-info/80 flex items-start gap-1.5">
                            <svg class="w-4 h-4 text-accent-1 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $event->display_venue }}</span>
                        </p>
                        @if($event->display_description)
                            <p class="text-body-md text-info/75 line-clamp-3">
                                {{ $event->display_description }}
                            </p>
                        @endif
                    </div>
                    <div class="pt-md border-t border-surface mt-sm">
                        <a href="{{ route('events.show', $event->slug) }}" class="text-body-md font-semibold text-accent hover:text-accent-1 no-underline inline-flex items-center gap-1">
                            বিস্তারিত জানুন &rarr;
                        </a>
                    </div>
                </x-card>
            @empty
                <div class="col-span-full py-8 text-center text-neutral-2">
                    বর্তমানে কোন নির্ধারিত আসন্ন কর্মসূচি নেই।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 3: Leadership Highlight -->
<section class="bg-primary py-section">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-2 mb-xl">
            <div>
                <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">দায়িত্বশীল ফোরাম</span>
                <h2 class="font-display text-heading text-accent">{{ __('messages.leadership_highlight') }}</h2>
                <p class="text-body-md text-neutral-2">{{ __('messages.leadership_subtitle') }}</p>
            </div>
            <a href="{{ route('leadership') }}" class="text-body-md text-accent font-semibold hover:text-accent-1 transition-colors no-underline inline-flex items-center gap-1">
                পূর্ণাঙ্গ কমিটি &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-lg">
            @forelse($leaders as $leader)
                <div class="bg-neutral-1/40 border border-surface rounded-lg p-lg text-center space-y-sm flex flex-col items-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden border-2 border-accent mb-2">
                        @if($leader->photo)
                            <img src="{{ storage_file_url($leader->photo) }}" alt="{{ $leader->display_name }}" class="w-full h-full object-cover" loading="lazy">
                        @else
                            <div class="w-full h-full bg-accent text-primary flex items-center justify-center font-bold text-2xl font-display">
                                {{ mb_substr($leader->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-accent">{{ $leader->display_name }}</h3>
                        <p class="text-xs font-semibold text-accent-1 mt-0.5">{{ $leader->display_position }}</p>
                        @if($leader->unit_name)
                            <p class="text-xs text-neutral-2 mt-0.5">{{ $leader->display_unit_name }}</p>
                        @endif
                    </div>
                    @if($leader->bio)
                        <p class="text-xs text-info/75 line-clamp-2">{{ $leader->bio }}</p>
                    @endif
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-neutral-2">
                    নেতৃত্বের তালিকা শীঘ্রই প্রকাশিত হবে।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 4: Branches & Campus Network Preview (Clean Light Band) -->
<section class="bg-neutral-1/70 py-section border-y border-surface">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-2 mb-xl">
            <div>
                <span class="text-caption text-accent font-bold uppercase tracking-wider">উপজেলা ও ক্যাম্পাস নেটওয়ার্ক</span>
                <h2 class="font-display text-heading text-accent">{{ __('messages.branches_title') }}</h2>
                <p class="text-body-md text-info/80">{{ __('messages.branches_subtitle') }}</p>
            </div>
            <a href="{{ route('branches.index') }}" class="text-body-md text-accent font-semibold hover:text-on-primary transition-colors no-underline inline-flex items-center gap-1">
                সকল শাখাসমূহ &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
            @forelse($branches as $branch)
                <div class="bg-primary border border-surface rounded-xs overflow-hidden flex flex-col justify-between hover:border-accent/40 transition-colors group">
                    <div>
                        <div class="h-44 bg-surface relative overflow-hidden">
                            @if($branch->cover_image)
                                <img src="{{ storage_file_url($branch->cover_image) }}" alt="{{ $branch->display_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-surface text-accent p-4 text-center">
                                    <svg class="w-10 h-10 text-accent/40 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <span class="text-xs font-bold uppercase tracking-wider text-accent/70">{{ $branch->institution_type_label }}</span>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 bg-accent text-primary text-[11px] font-bold px-2.5 py-0.5 rounded-none">
                                {{ $branch->institution_type_label }}
                            </span>
                        </div>
                        <div class="p-lg space-y-xs">
                            @if($branch->display_location)
                                <span class="text-caption text-neutral-2 flex items-center gap-1 font-normal">
                                    <svg class="w-3.5 h-3.5 text-accent-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>{{ $branch->display_location }}</span>
                                </span>
                            @endif
                            <h3 class="font-display text-lg font-bold text-accent leading-snug group-hover:text-accent-1 transition-colors">
                                <a href="{{ route('branches.show', $branch->slug) }}" class="no-underline text-inherit">
                                    {{ $branch->display_name }}
                                </a>
                            </h3>
                            <p class="text-body-md text-info/75 line-clamp-3">
                                {{ Str::limit(strip_tags($branch->display_description), 110) }}
                            </p>
                        </div>
                    </div>
                    <div class="p-lg pt-0">
                        <a href="{{ route('branches.show', $branch->slug) }}" class="text-body-md font-semibold text-accent hover:text-accent-1 inline-flex items-center gap-1 no-underline">
                            বিস্তারিত দেখুন &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-neutral-2">
                    শাখার তালিকা শীঘ্রই প্রকাশিত হবে।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 5: Photo Gallery Preview -->
<section class="bg-primary py-section">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-2 mb-xl">
            <div>
                <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">স্থিরচিত্র সংগ্রহশালা</span>
                <h2 class="font-display text-heading text-accent">{{ __('messages.gallery_title') }}</h2>
                <p class="text-body-md text-neutral-2">{{ __('messages.gallery_subtitle') }}</p>
            </div>
            <a href="{{ route('gallery.index') }}" class="text-body-md text-accent font-semibold hover:text-accent-1 transition-colors no-underline inline-flex items-center gap-1">
                সকল অ্যালবাম &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
            @forelse($albums as $album)
                <div class="bg-primary border border-surface rounded-lg overflow-hidden flex flex-col justify-between group">
                    <div>
                        <div class="h-48 bg-surface relative overflow-hidden">
                            @if($album->cover_image)
                                <img src="{{ storage_file_url($album->cover_image) }}" alt="{{ $album->display_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center font-display font-bold text-accent text-xl bg-surface">
                                    বিআই গ্যালারি
                                </div>
                            @endif
                            <span class="absolute bottom-3 right-3 bg-accent/90 text-primary text-xs font-bold px-2.5 py-1 rounded-none flex items-center gap-1.5 backdrop-blur-sm">
                                <svg class="w-3.5 h-3.5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $album->photos_count }} টি ছবি
                            </span>
                        </div>
                        <div class="p-lg space-y-xs">
                            @if($album->event_date)
                                <span class="text-caption text-neutral-2 block font-normal">
                                    {{ $album->event_date->format('d F, Y') }}
                                </span>
                            @endif
                            <h3 class="font-display text-lg font-bold text-accent leading-snug group-hover:text-accent-1 transition-colors">
                                <a href="{{ route('gallery.show', $album->slug) }}" class="no-underline text-inherit">
                                    {{ $album->display_title }}
                                </a>
                            </h3>
                            @if($album->description)
                                <p class="text-xs text-info/75 line-clamp-2">{{ $album->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="p-lg pt-0">
                        <a href="{{ route('gallery.show', $album->slug) }}" class="text-body-md font-semibold text-accent hover:text-accent-1 no-underline inline-flex items-center gap-1">
                            অ্যালবাম দেখুন &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-neutral-2">
                    কোন ফটো অ্যালবাম পাওয়া যায়নি।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 6: Publications Showcase (Surface Alt Band) -->
<section class="bg-surface-alt py-section">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-2 mb-xl">
            <div>
                <span class="text-caption text-accent font-bold uppercase tracking-wider">সাহিত্য ও পাঠ্যবই</span>
                <h2 class="font-display text-heading text-accent">{{ __('messages.publications_title') }}</h2>
                <p class="text-body-md text-on-primary">{{ __('messages.publications_subtitle') }}</p>
            </div>
            <a href="{{ route('publications.index') }}" class="text-body-md text-accent font-semibold hover:text-on-primary transition-colors no-underline inline-flex items-center gap-1">
                সকল প্রকাশনা &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
            @forelse($publications as $pub)
                <x-card class="p-lg flex items-start gap-4 bg-primary border-surface">
                    <div class="w-20 h-28 bg-surface flex-shrink-0 rounded-xs overflow-hidden border border-surface">
                        @if($pub->cover_image)
                            <img src="{{ storage_file_url($pub->cover_image) }}" alt="{{ $pub->display_title }}" class="w-full h-full object-cover" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-bold text-accent text-sm">
                                PDF
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-between flex-grow space-y-2">
                        <div>
                            <h3 class="font-display text-base font-bold text-accent leading-snug">
                                {{ $pub->display_title }}
                            </h3>
                            @if($pub->display_description)
                                <p class="text-xs text-neutral-2 line-clamp-2 mt-1">{{ $pub->display_description }}</p>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs text-neutral-2">{{ $pub->file_size }}</span>
                            <a href="{{ route('publications.download', $pub->slug) }}" class="text-xs font-semibold text-primary bg-accent px-3 py-1 rounded-xs hover:bg-[#0c3154] no-underline">
                                {{ __('messages.btn_download') }}
                            </a>
                        </div>
                    </div>
                </x-card>
            @empty
                <div class="col-span-full py-8 text-center text-neutral-2">
                    কোন প্রকাশনা উপলব্ধ নেই।
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 7: Full Membership Call to Action Banner -->
<section class="bg-accent text-primary py-band border-t border-accent">
    <div class="container-custom text-center space-y-md max-w-3xl">
        <h2 class="font-display text-display-sm text-primary font-bold">
            {{ __('messages.join_banner_title') }}
        </h2>
        <p class="font-body text-body-lg-loose text-surface">
            {{ __('messages.join_banner_subtitle') }}
        </p>
        <div class="pt-sm">
            <x-btn-white-cta href="{{ route('membership') }}">
                অনলাইনে সদস্যপদ ফরম পূরণ করুন &rarr;
            </x-btn-white-cta>
        </div>
    </div>
</section>

<!-- Section 8: Quick Contact & Office Strip -->
<section class="bg-primary py-section border-t border-surface">
    <div class="container-custom">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-2 mb-xl">
            <div>
                <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">সরাসরি যোগাযোগ</span>
                <h2 class="font-display text-heading text-accent">{{ __('messages.contact_strip_title') }}</h2>
                <p class="text-body-md text-neutral-2">{{ __('messages.contact_strip_subtitle') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="text-body-md text-accent font-semibold hover:text-accent-1 transition-colors no-underline inline-flex items-center gap-1">
                যোগাযোগ ফরম পূরণ করুন &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
            <!-- Office Address Card -->
            <div class="bg-neutral-1/50 border border-surface rounded-xs p-lg space-y-2 flex items-start gap-4">
                <div class="w-11 h-11 rounded-xs bg-accent text-primary flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <h3 class="font-display text-base font-bold text-accent">কার্যালয়ের ঠিকানা</h3>
                    <p class="text-xs text-info/80 mt-1 leading-relaxed">{{ $contactAddress }}</p>
                </div>
            </div>

            <!-- Phone & Helpline Card -->
            <div class="bg-neutral-1/50 border border-surface rounded-xs p-lg space-y-2 flex items-start gap-4">
                <div class="w-11 h-11 rounded-xs bg-accent text-primary flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </div>
                <div>
                    <h3 class="font-display text-base font-bold text-accent">হটলাইন ও ফোন</h3>
                    <p class="text-xs text-info/80 mt-1 font-mono font-medium">
                        <a href="tel:{{ $contactPhone }}" class="hover:underline text-inherit no-underline">{{ $contactPhone }}</a>
                    </p>
                </div>
            </div>

            <!-- Email & Inquiries Card -->
            <div class="bg-neutral-1/50 border border-surface rounded-xs p-lg space-y-2 flex items-start gap-4">
                <div class="w-11 h-11 rounded-xs bg-accent text-primary flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-display text-base font-bold text-accent">ইমেইল ও অনুসন্ধান</h3>
                    <p class="text-xs text-info/80 mt-1">
                        <a href="mailto:{{ $contactEmail }}" class="hover:underline text-accent font-medium no-underline">{{ $contactEmail }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
