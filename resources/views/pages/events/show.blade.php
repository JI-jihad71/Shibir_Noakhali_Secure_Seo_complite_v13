@extends('layouts.public')

@section('title', $event->display_title . ' — কর্মসূচি বিবরণ')
@section('meta_description', Str::limit(strip_tags($event->display_description), 150))

@section('content')
<!-- Page Header -->
<section class="bg-surface py-section border-b border-surface-alt">
    <div class="container-custom max-w-4xl space-y-3">
        <div class="flex items-center gap-3 text-xs">
            <span class="bg-accent text-primary font-bold px-2.5 py-1 rounded-none">
                {{ $event->is_upcoming ? 'আসন্ন কর্মসূচি' : 'সমাপ্ত কর্মসূচি' }}
            </span>
            <span class="text-neutral-2 font-medium">
                {{ $event->event_date->format('d F, Y') }} {{ $event->event_time ? '• ' . $event->event_time : '' }}
            </span>
        </div>
        <h1 class="font-display text-2xl md:text-3xl lg:text-4xl font-bold text-accent leading-tight">
            {{ $event->display_title }}
        </h1>
    </div>
</section>

<!-- Content -->
<section class="bg-primary py-section">
    <div class="container-custom max-w-4xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Event Body -->
            <div class="lg:col-span-2 space-y-6">
                @if($event->image)
                    <div class="rounded-lg overflow-hidden border border-surface">
                        <img src="{{ storage_file_url($event->image) }}" alt="{{ $event->display_title }}" class="w-full h-auto object-cover">
                    </div>
                @endif

                <div class="bg-surface/30 border border-surface rounded-lg p-6 space-y-4">
                    <h3 class="font-display text-lg font-bold text-accent border-b border-surface pb-2">কর্মসূচির সময়সূচি ও স্থান</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-neutral-2 block font-semibold">তারিখ</span>
                            <span class="font-bold text-accent">{{ $event->event_date->format('d F, Y') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-neutral-2 block font-semibold">সময়</span>
                            <span class="font-bold text-accent">{{ $event->event_time ?: 'সময় নির্ধারিত হয়নি' }}</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-xs text-neutral-2 block font-semibold">স্থান / ভেন্যু</span>
                            <span class="font-bold text-info">{{ $event->display_venue }}</span>
                        </div>
                    </div>
                </div>

                @if($event->display_description)
                    <div class="space-y-3">
                        <h3 class="font-display text-xl font-bold text-accent">কর্মসূচির বিস্তারিত বিবরণ</h3>
                        <div class="text-info font-body text-body-md leading-relaxed whitespace-pre-line">
                            {{ $event->display_description }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="bg-surface/40 border border-surface rounded-lg p-6 space-y-4">
                    <h3 class="font-display text-lg font-bold text-accent border-b border-surface pb-2">অন্যান্য কর্মসূচি</h3>
                    <div class="divide-y divide-surface space-y-3">
                        @foreach($otherEvents as $other)
                            <div class="pt-3 first:pt-0 space-y-1">
                                <span class="text-[11px] text-neutral-2 block">
                                    {{ $other->event_date->format('d M, Y') }}
                                </span>
                                <h4 class="font-display text-sm font-bold text-info hover:text-accent leading-snug">
                                    <a href="{{ route('events.show', $other->slug) }}" class="no-underline text-inherit">
                                        {{ $other->display_title }}
                                    </a>
                                </h4>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-accent text-primary rounded-lg p-6 text-center space-y-3">
                    <h4 class="font-display text-lg font-bold">যোগাযোগ ও তথ্য</h4>
                    <p class="text-xs text-surface">কর্মসূচিতে অংশগ্রহণ বা বিস্তারিত তথ্যের জন্য জেলা কার্যালয়ে যোগাযোগ করুন।</p>
                    <a href="{{ route('contact') }}" class="inline-block bg-accent-1 text-primary text-xs font-bold py-2 px-4 rounded-xs hover:bg-[#138496] no-underline">
                        যোগাযোগ করুন
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
