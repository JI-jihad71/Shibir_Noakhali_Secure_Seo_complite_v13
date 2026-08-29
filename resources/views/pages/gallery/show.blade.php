@extends('layouts.public')

@section('title', $album->display_title . ' — ফটো গ্যালারি')

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom space-y-sm">
        <a href="{{ route('gallery.index') }}" class="text-caption text-accent-1 hover:text-surface no-underline inline-flex items-center gap-1">
            &larr; গ্যালারিতে ফিরুন
        </a>
        <h1 class="font-display text-display-md text-primary font-bold">{{ $album->display_title }}</h1>
        @if($album->event_date)
            <p class="text-body-md text-surface">{{ $album->event_date->format('d F, Y') }}</p>
        @endif
        @if($album->description)
            <p class="text-body-md text-surface/80 max-w-2xl">{{ $album->description }}</p>
        @endif
    </div>
</section>

<!-- Photo Grid -->
<section class="bg-primary py-section">
    <div class="container-custom">
        <p class="text-caption text-neutral-2 mb-lg">মোট {{ $album->photos->count() }} টি ছবি</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-md" x-data="{ lightbox: null }">
            @forelse($album->photos as $photo)
                <div
                    class="relative overflow-hidden rounded-xs border border-surface cursor-pointer group"
                    @click="lightbox = '{{ storage_file_url($photo->image) }}'"
                >
                    <img
                        src="{{ storage_file_url($photo->image) }}"
                        alt="{{ $photo->caption ?: $album->display_title }}"
                        class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300"
                        loading="lazy"
                    >
                    @if($photo->caption)
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-accent/80 to-transparent px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <p class="text-[11px] text-primary font-medium leading-tight">{{ $photo->caption }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-neutral-2">
                    এই অ্যালবামে কোন ছবি নেই।
                </div>
            @endforelse

            <!-- Lightbox Overlay -->
            <div
                x-show="lightbox !== null"
                x-transition.opacity
                @click.self="lightbox = null"
                @keydown.escape.window="lightbox = null"
                class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4"
                style="display: none;"
            >
                <button @click="lightbox = null" class="absolute top-4 right-4 text-white text-2xl font-bold leading-none hover:text-accent-1">✕</button>
                <img :src="lightbox" class="max-w-full max-h-screen object-contain rounded" alt="">
            </div>
        </div>
    </div>
</section>
@endsection
