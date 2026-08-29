@extends('layouts.admin')

@section('title', 'গ্যালারি অ্যালবাম ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">ফটো গ্যালারি</h1>
            <p class="text-sm text-neutral-2">ছবি অ্যালবাম ও ইভেন্ট ফটোগ্রাফি পরিচালনা</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন অ্যালবাম তৈরি করুন</span>
        </a>
    </div>

    <!-- Albums Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($albums as $album)
            <div class="bg-primary border border-surface rounded-xs overflow-hidden flex flex-col justify-between">
                <div>
                    @if($album->cover_image)
                        <img src="{{ storage_file_url($album->cover_image) }}" alt="" class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-surface flex items-center justify-center text-accent text-sm font-semibold">
                            কভার ছবি নেই
                        </div>
                    @endif
                    <div class="p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-accent-1 bg-surface px-2 py-0.5 rounded-xs">
                                {{ $album->photos_count }} টি ছবি
                            </span>
                            @if($album->event_date)
                                <span class="text-xs text-neutral-2">{{ $album->event_date->format('d M, Y') }}</span>
                            @endif
                        </div>
                        <h3 class="font-display text-base font-bold text-accent leading-snug">{{ $album->title }}</h3>
                        @if($album->description)
                            <p class="text-xs text-neutral-2 line-clamp-2">{{ $album->description }}</p>
                        @endif
                    </div>
                </div>

                <div class="p-4 border-t border-surface flex items-center justify-between bg-neutral-1/30">
                    <a href="{{ route('admin.gallery.edit', $album->id) }}" class="text-xs font-medium text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
                        ছবি পরিচালনা ও এডিট
                    </a>
                    <form action="{{ route('admin.gallery.destroy', $album->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে সম্পূর্ণ অ্যালবাম ও ভেতরের সকল ছবি মুছে ফেলতে চান?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-accent-2 hover:bg-rose-50 px-2 py-1.5 rounded-xs font-medium">
                            মুছুন
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-primary border border-surface rounded-xs p-12 text-center text-neutral-2">
                এখনও কোন অ্যালবাম তৈরি করা হয়নি।
            </div>
        @endforelse
    </div>

    @if($albums->hasPages())
        <div class="p-4 bg-primary border border-surface rounded-xs">
            {{ $albums->links() }}
        </div>
    @endif
</div>
@endsection
