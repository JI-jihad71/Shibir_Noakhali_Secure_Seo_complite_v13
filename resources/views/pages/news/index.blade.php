@extends('layouts.public')

@section('title', 'সংবাদ ও প্রেস বিজ্ঞপ্তি — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom text-center space-y-sm">
        <span class="text-caption text-accent-1 uppercase tracking-wider font-bold">প্রেস কর্নার</span>
        <h1 class="font-display text-display-md text-primary font-bold">সংবাদ ও প্রেস বিজ্ঞপ্তি</h1>
        <p class="text-body-md text-surface max-w-2xl mx-auto">{{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ' }}র সকল আনুষ্ঠানিক বিবৃতি ও সাংগঠনিক সংবাদ</p>
    </div>
</section>

<!-- Filter & Search Bar -->
<section class="bg-surface/60 border-b border-surface py-4">
    <div class="container-custom">
        <form method="GET" action="{{ route('news.index') }}" class="flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Category Chips -->
            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('news.index') }}" class="px-3 py-1.5 rounded-none text-xs font-semibold {{ !request('category') ? 'bg-accent text-primary' : 'bg-primary text-accent border border-surface hover:bg-surface' }} no-underline transition-colors">
                    সকল সংবাদ
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('news.index', ['category' => $cat]) }}" class="px-3 py-1.5 rounded-none text-xs font-semibold {{ request('category') == $cat ? 'bg-accent text-primary' : 'bg-primary text-accent border border-surface hover:bg-surface' }} no-underline transition-colors">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <!-- Search input -->
            <div class="w-full md:w-72 flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="সংবাদ অনুসন্ধান..." class="w-full text-xs border border-surface rounded-none px-3 py-1.5 focus:ring-accent focus:border-accent">
                <button type="submit" class="bg-accent text-primary text-xs py-1.5 px-3 rounded-none hover:bg-[#0c3154]">
                    খুঁজুন
                </button>
            </div>
        </form>
    </div>
</section>

<!-- News Articles Grid -->
<section class="bg-primary py-section">
    <div class="container-custom">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-lg">
            @forelse($news as $article)
                <x-card class="flex flex-col justify-between group">
                    <div>
                        <div class="h-48 bg-surface relative overflow-hidden">
                            @if($article->featured_image)
                                <img src="{{ storage_file_url($article->featured_image) }}" alt="{{ $article->display_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-accent font-display text-2xl font-bold bg-surface">
                                    বিআই
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 bg-accent text-primary text-[11px] font-bold px-2 py-0.5 rounded-none">
                                {{ $article->category }}
                            </span>
                        </div>
                        <div class="p-lg space-y-xs">
                            <span class="text-caption text-neutral-2 block font-normal">
                                {{ $article->published_at ? $article->published_at->format('d F, Y') : '' }}
                            </span>
                            <h3 class="font-display text-lg font-bold text-info group-hover:text-accent transition-colors leading-snug">
                                <a href="{{ route('news.show', $article->slug) }}" class="no-underline text-inherit">
                                    {{ $article->display_title }}
                                </a>
                            </h3>
                            <p class="text-body-md text-info/75 line-clamp-3">
                                {{ $article->display_excerpt }}
                            </p>
                        </div>
                    </div>
                    <div class="p-lg pt-0">
                        <a href="{{ route('news.show', $article->slug) }}" class="text-body-md font-semibold text-accent hover:text-accent-1 inline-flex items-center gap-1 no-underline">
                            {{ __('messages.btn_read_more') }} &rarr;
                        </a>
                    </div>
                </x-card>
            @empty
                <div class="col-span-full py-12 text-center text-neutral-2">
                    কোন সংবাদ পাওয়া যায়নি।
                </div>
            @endforelse
        </div>

        @if($news->hasPages())
            <div class="mt-xl">
                {{ $news->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
