@extends('layouts.public')

@section('title', 'ফটো গ্যালারি — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom text-center space-y-sm">
        <span class="text-caption text-accent-1 uppercase tracking-wider font-bold">স্থিরচিত্র সংগ্রহশালা</span>
        <h1 class="font-display text-display-md text-primary font-bold">ফটো গ্যালারি</h1>
        <p class="text-body-md text-surface max-w-2xl mx-auto">{{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ' }}র সম্মেলন, সমাবেশ ও সাংগঠনিক মুহূর্তের অ্যালবাম</p>
    </div>
</section>

<!-- Albums Grid -->
<section class="bg-primary py-section">
    <div class="container-custom">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
            @forelse($albums as $album)
                <div class="bg-primary border border-surface rounded-lg overflow-hidden flex flex-col justify-between group">
                    <div>
                        <div class="h-52 bg-surface relative overflow-hidden">
                            @if($album->cover_image)
                                <img src="{{ storage_file_url($album->cover_image) }}" alt="{{ $album->display_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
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
                <div class="col-span-full py-12 text-center text-neutral-2">
                    কোন ফটো অ্যালবাম পাওয়া যায়নি।
                </div>
            @endforelse
        </div>

        @if($albums->hasPages())
            <div class="mt-xl">
                {{ $albums->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
