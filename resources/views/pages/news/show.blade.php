@extends('layouts.public')

@section('title', $article->meta_title ?: $article->display_title . ' — বাংলাদেশ ইসলামী ছাত্রশিবির')
@section('meta_description', $article->meta_description ?: $article->display_excerpt)

@section('og_image')
@if($article->featured_image)
    <meta property="og:image" content="{{ storage_file_url($article->featured_image) }}">
@endif
@endsection

@section('content')
<!-- Article Header -->
<section class="bg-surface py-section border-b border-surface-alt">
    <div class="container-custom max-w-4xl space-y-3">
        <div class="flex items-center gap-3 text-xs">
            <a href="{{ route('news.index', ['category' => $article->category]) }}" class="bg-accent text-primary font-bold px-2.5 py-1 rounded-none no-underline">
                {{ $article->category }}
            </a>
            <span class="text-neutral-2">
                {{ $article->published_at ? $article->published_at->format('d F, Y h:i A') : '' }}
            </span>
        </div>
        <h1 class="font-display text-2xl md:text-3xl lg:text-4xl font-bold text-accent leading-tight">
            {{ $article->display_title }}
        </h1>
    </div>
</section>

<!-- Article Content -->
<section class="bg-primary py-section">
    <div class="container-custom max-w-4xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content Area -->
            <div class="lg:col-span-2 space-y-6">
                @if($article->featured_image)
                    <div class="rounded-lg overflow-hidden border border-surface">
                        <img src="{{ storage_file_url($article->featured_image) }}" alt="{{ $article->display_title }}" class="w-full h-auto object-cover">
                    </div>
                @endif

                <div class="prose prose-blue max-w-none text-info font-body text-body-md leading-relaxed space-y-4">
                    {!! $article->display_body !!}
                </div>

                <!-- Share Buttons -->
                <div class="pt-6 border-t border-surface flex items-center gap-3">
                    <span class="text-xs font-bold text-neutral-2">শেয়ার করুন:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="text-xs font-semibold bg-[#1877F2] text-white px-3 py-1 rounded-none no-underline">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->display_title) }}" target="_blank" class="text-xs font-semibold bg-[#1DA1F2] text-white px-3 py-1 rounded-none no-underline">
                        Twitter / X
                    </a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($article->display_title . ' ' . url()->current()) }}" target="_blank" class="text-xs font-semibold bg-[#25D366] text-white px-3 py-1 rounded-none no-underline">
                        WhatsApp
                    </a>
                </div>
            </div>

            <!-- Sidebar: Recent News -->
            <div class="space-y-6">
                <div class="bg-surface/40 border border-surface rounded-lg p-6 space-y-4">
                    <h3 class="font-display text-lg font-bold text-accent border-b border-surface pb-2">
                        আরও সংবাদ
                    </h3>
                    <div class="divide-y divide-surface space-y-3">
                        @foreach($recentNews as $recent)
                            <div class="pt-3 first:pt-0 space-y-1">
                                <span class="text-[11px] text-neutral-2 block">
                                    {{ $recent->published_at ? $recent->published_at->format('d M, Y') : '' }}
                                </span>
                                <h4 class="font-display text-sm font-bold text-info hover:text-accent leading-snug">
                                    <a href="{{ route('news.show', $recent->slug) }}" class="no-underline text-inherit">
                                        {{ $recent->display_title }}
                                    </a>
                                </h4>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Membership CTA Box -->
                <div class="bg-accent text-primary rounded-lg p-6 text-center space-y-3">
                    <h4 class="font-display text-lg font-bold">ছাত্রশিবিরে যোগ দিন</h4>
                    <p class="text-xs text-surface">নৈতিক ও আদর্শিক ছাত্র আন্দোলনে শামিল হতে আজই আবেদন করুন।</p>
                    <a href="{{ route('membership') }}" class="inline-block bg-accent-1 text-primary text-xs font-bold py-2 px-4 rounded-xs hover:bg-[#138496] no-underline">
                        সদস্যপদ ফরম
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
