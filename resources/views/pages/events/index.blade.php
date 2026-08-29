@extends('layouts.public')

@section('title', 'কর্মসূচি ও ইভেন্ট সমূহ — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom text-center space-y-sm">
        <span class="text-caption text-accent-1 uppercase tracking-wider font-bold">ইভেন্ট ক্যালেন্ডার</span>
        <h1 class="font-display text-display-md text-primary font-bold">কর্মসূচি ও ইভেন্ট</h1>
        <p class="text-body-md text-surface max-w-2xl mx-auto">{{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ' }}র সকল শিক্ষামূলক, সামাজিক ও দাওয়াতি কার্যক্রম</p>
    </div>
</section>

<!-- Content -->
<section class="bg-primary py-section space-y-12">
    <div class="container-custom space-y-12">

        <!-- Section 1: Upcoming Events -->
        <div class="space-y-6">
            <div class="border-b border-surface pb-3">
                <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">আসন্ন আয়োজন</span>
                <h2 class="font-display text-2xl font-bold text-accent">আসন্ন ও চলমান কর্মসূচি</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
                @forelse($upcomingEvents as $event)
                    <x-card class="p-lg flex flex-col justify-between border-surface">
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

            @if($upcomingEvents->hasPages())
                <div>{{ $upcomingEvents->links() }}</div>
            @endif
        </div>

        <!-- Section 2: Past Events -->
        @if($pastEvents->count() > 0)
            <div class="space-y-6 pt-6 border-t border-surface">
                <div class="border-b border-surface pb-3">
                    <span class="text-caption text-neutral-2 font-bold uppercase tracking-wider">ইতিহাস ও স্মৃতি</span>
                    <h2 class="font-display text-2xl font-bold text-accent">বিগত কর্মসূচি সমূহ</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
                    @foreach($pastEvents as $event)
                        <div class="bg-neutral-1/30 border border-surface rounded-lg p-lg space-y-sm flex flex-col justify-between">
                            <div class="space-y-xs">
                                <span class="text-xs text-neutral-2 font-medium">
                                    {{ $event->event_date->format('d M, Y') }}
                                </span>
                                <h3 class="font-display text-base font-bold text-info">
                                    <a href="{{ route('events.show', $event->slug) }}" class="no-underline text-inherit hover:text-accent">
                                        {{ $event->display_title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-neutral-2">{{ $event->display_venue }}</p>
                            </div>
                            <div class="pt-sm border-t border-surface">
                                <a href="{{ route('events.show', $event->slug) }}" class="text-xs text-accent font-semibold hover:underline">
                                    বিবরণ দেখুন
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($pastEvents->hasPages())
                    <div>{{ $pastEvents->links() }}</div>
                @endif
            </div>
        @endif

    </div>
</section>
@endsection
