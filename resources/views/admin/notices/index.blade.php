@extends('layouts.admin')

@section('title', 'নোটিশ ও ঘোষণা ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নোটিশ ও ঘোষণা</h1>
            <p class="text-sm text-neutral-2">জরুরি ঘোষণা ও সাধারণ নোটিশ পরিচালনা করুন</p>
        </div>
        <a href="{{ route('admin.notices.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন নোটিশ যোগ করুন</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xs">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-primary border border-surface rounded-xs p-4">
        <form method="GET" action="{{ route('admin.notices.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="নোটিশ খুঁজুন..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <select name="type" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="">সকল ধরন</option>
                    <option value="important" {{ request('type') == 'important' ? 'selected' : '' }}>জরুরি নোটিশ (Important)</option>
                    <option value="regular" {{ request('type') == 'regular' ? 'selected' : '' }}>সাধারণ নোটিশ (Regular)</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="">সকল স্ট্যাটাস</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>সক্রিয় (Active)</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয় (Inactive)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-grow bg-accent text-primary text-sm py-2 px-3 rounded-xs hover:bg-[#0c3154] transition-colors">
                    ফিল্টার
                </button>
                @if(request()->hasAny(['search', 'type', 'status']) && (request('search') || request('type') || request('status')))
                    <a href="{{ route('admin.notices.index') }}" class="bg-surface text-accent text-sm py-2 px-3 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                        রিসেট
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Notices Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">ধরন</th>
                        <th class="py-3 px-4">নোটিশ শিরোনাম ও বিবরণ</th>
                        <th class="py-3 px-4">প্রকাশনার সময়</th>
                        <th class="py-3 px-4">মেয়াদ শেষ</th>
                        <th class="py-3 px-4">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($notices as $notice)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($notice->is_important)
                                    <span class="px-2.5 py-1 bg-rose-100 text-rose-700 text-xs font-bold rounded-full inline-flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                        জরুরি
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 bg-blue-50 text-accent text-xs font-medium rounded-full">
                                        সাধারণ
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-semibold text-accent leading-snug">{{ $notice->title }}</p>
                                @if($notice->content)
                                    <p class="text-xs text-neutral-2 truncate max-w-sm mt-0.5">{{ $notice->content }}</p>
                                @endif
                                @if($notice->link)
                                    <a href="{{ $notice->link }}" target="_blank" class="inline-block mt-1 text-[11px] text-accent-1 hover:underline truncate max-w-xs">
                                        🔗 {{ $notice->link }}
                                    </a>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2 whitespace-nowrap">
                                {{ $notice->publish_at ? $notice->publish_at->format('d M Y, h:i A') : 'অবিলম্বে' }}
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2 whitespace-nowrap">
                                {{ $notice->expires_at ? $notice->expires_at->format('d M Y, h:i A') : 'অনির্দিষ্ট' }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.notices.toggle', $notice) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="স্ট্যাটাস পরিবর্তন করুন" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $notice->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition-colors cursor-pointer">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $notice->is_active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                                        {{ $notice->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.notices.edit', $notice) }}" class="text-accent hover:text-accent-1 font-medium p-1 transition-colors" title="সম্পাদনা">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" class="inline" onsubmit="return confirm('এই নোটিশটি স্থায়ীভাবে মুছে ফেলবেন?')">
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
                                কোনো নোটিশ পাওয়া যায়নি। নতুন নোটিশ তৈরি করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($notices->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $notices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
