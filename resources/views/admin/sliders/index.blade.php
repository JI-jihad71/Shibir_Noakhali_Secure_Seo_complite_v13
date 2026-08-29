@extends('layouts.admin')

@section('title', 'হোমপেজ স্লাইডার ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">হোমপেজ স্লাইডার</h1>
            <p class="text-sm text-neutral-2">হোমপেজের মূল ব্যানার স্লাইডার ছবি ও বার্তা পরিচালনা করুন</p>
        </div>
        <a href="{{ route('admin.sliders.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন স্লাইড যোগ করুন</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xs">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-primary border border-surface rounded-xs p-4">
        <form method="GET" action="{{ route('admin.sliders.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <select name="status" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="">সকল স্ট্যাটাস</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>সক্রিয় (Active)</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয় (Inactive)</option>
                </select>
            </div>
            <div></div>
            <div class="flex gap-2">
                <button type="submit" class="flex-grow bg-accent text-primary text-sm py-2 px-3 rounded-xs hover:bg-[#0c3154] transition-colors">
                    ফিল্টার
                </button>
                @if(request()->has('status') && request('status') !== '')
                    <a href="{{ route('admin.sliders.index') }}" class="bg-surface text-accent text-sm py-2 px-3 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                        রিসেট
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Sliders Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">ছবি</th>
                        <th class="py-3 px-4">শিরোনাম ও সাবটাইটেল</th>
                        <th class="py-3 px-4">ক্রম</th>
                        <th class="py-3 px-4">সময়সীমা</th>
                        <th class="py-3 px-4">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($sliders as $slider)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4">
                                <div class="w-20 h-12 bg-surface rounded overflow-hidden border border-surface flex-shrink-0">
                                    <img src="{{ storage_file_url($slider->image_path) }}" alt="{{ $slider->title ?? 'Slide' }}" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-semibold text-accent leading-snug">{{ $slider->title ?: '— (শিরোনামহীন)' }}</p>
                                @if($slider->subtitle)
                                    <p class="text-xs text-neutral-2 truncate max-w-xs">{{ $slider->subtitle }}</p>
                                @endif
                                @if($slider->button_text)
                                    <span class="inline-block mt-1 text-[11px] text-accent-1 font-medium bg-surface/50 px-2 py-0.5 rounded">বাটন: {{ $slider->button_text }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold text-accent">
                                {{ $slider->display_order }}
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2">
                                @if($slider->start_date || $slider->end_date)
                                    <div>{{ $slider->start_date ? $slider->start_date->format('d M Y') : 'শুরু থেকে' }}</div>
                                    <div>{{ $slider->end_date ? $slider->end_date->format('d M Y') : 'অনির্দিষ্ট' }}</div>
                                @else
                                    <span class="text-info/70">সব সময়</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <form method="POST" action="{{ route('admin.sliders.toggle', $slider) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="স্ট্যাটাস পরিবর্তন করুন" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $slider->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition-colors cursor-pointer">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $slider->is_active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                                        {{ $slider->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.sliders.edit', $slider) }}" class="text-accent hover:text-accent-1 font-medium p-1 transition-colors" title="সম্পাদনা">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.sliders.destroy', $slider) }}" class="inline" onsubmit="return confirm('এই স্লাইডটি স্থায়ীভাবে মুছে ফেলবেন?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium p-1 transition-colors" title="মুছে ফেলুন">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-4 text-center text-neutral-2">
                                কোনো স্লাইড পাওয়া যায়নি। নতুন স্লাইড যোগ করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sliders->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $sliders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
