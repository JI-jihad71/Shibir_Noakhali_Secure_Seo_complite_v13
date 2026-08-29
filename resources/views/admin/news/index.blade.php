@extends('layouts.admin')

@section('title', 'সংবাদ ও বিজ্ঞপ্তি ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">সংবাদ ও বিজ্ঞপ্তি</h1>
            <p class="text-sm text-neutral-2">জেলা শাখার সকল প্রেস বিজ্ঞপ্তি ও সংবাদের তালিকা</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন সংবাদ তৈরি করুন</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-primary border border-surface rounded-xs p-4">
        <form method="GET" action="{{ route('admin.news.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="শিরোনাম বা বিষয়বস্তু খুঁজুন..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <select name="category" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="">সকল ক্যাটাগরি</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="">সকল স্ট্যাটাস</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>প্রকাশিত (Published)</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>খসড়া (Draft)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-grow bg-accent text-primary text-sm py-2 px-3 rounded-xs hover:bg-[#0c3154] transition-colors">
                    ফিল্টার
                </button>
                @if(request()->hasAny(['search', 'category', 'status']))
                    <a href="{{ route('admin.news.index') }}" class="bg-surface text-accent text-sm py-2 px-3 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                        রিসেট
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- News Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">ছবি</th>
                        <th class="py-3 px-4">শিরোনাম (Title)</th>
                        <th class="py-3 px-4">ক্যাটাগরি</th>
                        <th class="py-3 px-4">স্ট্যাটাস</th>
                        <th class="py-3 px-4">প্রকাশের তারিখ</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($news as $item)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4 w-16">
                                @if($item->featured_image)
                                    <img src="{{ storage_file_url($item->featured_image) }}" alt="" class="w-12 h-10 object-cover rounded-xs border border-surface">
                                @else
                                    <div class="w-12 h-10 bg-surface rounded-xs flex items-center justify-center text-xs text-accent font-bold">
                                        বিআই
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-medium text-info">
                                <div>{{ $item->title }}</div>
                                @if($item->title_en)
                                    <div class="text-xs text-neutral-2 font-normal">{{ $item->title_en }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="bg-surface text-accent text-xs font-semibold px-2 py-0.5 rounded-xs">
                                    {{ $item->category }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($item->status === 'published')
                                    <span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-0.5 rounded-xs font-semibold">
                                        প্রকাশিত
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded-xs font-semibold">
                                        খসড়া
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2">
                                {{ $item->published_at ? $item->published_at->format('d M, Y') : '—' }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('admin.news.edit', $item->id) }}" class="inline-flex text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt font-medium no-underline">
                                    এডিট
                                </a>
                                <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই সংবাদটি মুছে ফেলতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-accent-2 hover:bg-rose-50 px-2 py-1 rounded-xs font-medium">
                                        মুছুন
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-neutral-2">কোন সংবাদ পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($news->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $news->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
