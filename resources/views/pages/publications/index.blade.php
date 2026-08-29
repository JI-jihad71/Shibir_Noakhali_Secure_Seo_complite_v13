@extends('layouts.public')

@section('title', 'পুস্তিকা ও প্রকাশনা — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom text-center space-y-sm">
        <span class="text-caption text-accent-1 uppercase tracking-wider font-bold">সাহিত্য ভান্ডার</span>
        <h1 class="font-display text-display-md text-primary font-bold">পুস্তিকা ও প্রকাশনা</h1>
        <p class="text-body-md text-surface max-w-2xl mx-auto">ইসলামী জীবনদর্শন, আদর্শ ও নৈতিক শিক্ষা বিষয়ক পুস্তিকা ও বইসমূহ বিনামূল্যে ডাউনলোড করুন</p>
    </div>
</section>

<!-- Publications Grid -->
<section class="bg-primary py-section">
    <div class="container-custom">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
            @forelse($publications as $pub)
                <x-card class="p-lg flex items-start gap-4 border-surface">
                    <!-- Cover Thumbnail -->
                    <div class="w-24 h-32 bg-surface flex-shrink-0 rounded-xs overflow-hidden border border-surface-alt shadow-sm">
                        @if($pub->cover_image)
                            <img src="{{ storage_file_url($pub->cover_image) }}" alt="{{ $pub->display_title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center gap-1 bg-accent/10">
                                <svg class="w-8 h-8 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path></svg>
                                <span class="text-accent text-[10px] font-bold">PDF</span>
                            </div>
                        @endif
                    </div>

                    <!-- Publication Details -->
                    <div class="flex flex-col justify-between flex-grow min-h-[128px] space-y-2">
                        <div class="space-y-1">
                            <h3 class="font-display text-base font-bold text-accent leading-snug">
                                {{ $pub->display_title }}
                            </h3>
                            @if($pub->display_description)
                                <p class="text-xs text-neutral-2 line-clamp-3 leading-relaxed">{{ $pub->display_description }}</p>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-surface">
                            <div class="text-[11px] text-neutral-2 space-y-0.5">
                                @if($pub->file_size)
                                    <div>{{ $pub->file_size }}</div>
                                @endif
                                <div>{{ $pub->download_count }} বার ডাউনলোড</div>
                            </div>
                            <a href="{{ route('publications.download', $pub->slug) }}" class="text-xs font-bold text-primary bg-accent px-3 py-1.5 rounded-xs hover:bg-[#0c3154] no-underline inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                ডাউনলোড
                            </a>
                        </div>
                    </div>
                </x-card>
            @empty
                <div class="col-span-full py-12 text-center text-neutral-2">
                    কোন প্রকাশনা উপলব্ধ নেই।
                </div>
            @endforelse
        </div>

        @if($publications->hasPages())
            <div class="mt-xl">
                {{ $publications->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
