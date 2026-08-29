@extends('layouts.admin')

@section('title', 'কর্মসূচি ও ইভেন্ট ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">কর্মসূচি ও ইভেন্ট</h1>
            <p class="text-sm text-neutral-2">জেলা ও থানা শাখার আসন্ন ও পূর্ববর্তী কর্মসূচির তালিকা</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন ইভেন্ট যোগ করুন</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-primary border border-surface rounded-xs p-4">
        <form method="GET" action="{{ route('admin.events.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="ইভেন্ট বা স্থান খুঁজুন..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <select name="filter" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="">সকল কর্মসূচি</option>
                    <option value="upcoming" {{ request('filter') == 'upcoming' ? 'selected' : '' }}>আসন্ন কর্মসূচি (Upcoming)</option>
                    <option value="past" {{ request('filter') == 'past' ? 'selected' : '' }}>বিগত কর্মসূচি (Past)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-grow bg-accent text-primary text-sm py-2 px-3 rounded-xs hover:bg-[#0c3154] transition-colors">
                    ফিল্টার
                </button>
                @if(request()->hasAny(['search', 'filter']))
                    <a href="{{ route('admin.events.index') }}" class="bg-surface text-accent text-sm py-2 px-3 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                        রিসেট
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Events Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">তারিখ ও সময়</th>
                        <th class="py-3 px-4">কর্মসূচির নাম</th>
                        <th class="py-3 px-4">স্থান / ভেন্যু</th>
                        <th class="py-3 px-4">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($events as $event)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-bold text-accent">{{ $event->event_date->format('d M, Y') }}</div>
                                <div class="text-xs text-neutral-2">{{ $event->event_time ?: 'সময় নির্ধারিত হয়নি' }}</div>
                            </td>
                            <td class="py-3 px-4 font-medium text-info">
                                <div>{{ $event->title }}</div>
                                @if($event->title_en)
                                    <div class="text-xs text-neutral-2">{{ $event->title_en }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-info">
                                {{ $event->venue }}
                            </td>
                            <td class="py-3 px-4">
                                @if($event->is_upcoming)
                                    <span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-0.5 rounded-xs font-semibold">
                                        আসন্ন
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded-xs font-semibold">
                                        সমাপ্ত
                                    </span>
                                @endif
                                @if($event->is_featured)
                                    <span class="bg-amber-100 text-amber-800 text-xs px-1.5 py-0.5 rounded-xs font-semibold ml-1">
                                        ফিচার্ড
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.events.edit', $event->id) }}" class="inline-flex text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt font-medium no-underline">
                                    এডিট
                                </a>
                                <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই ইভেন্টটি মুছে ফেলতে চান?');">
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
                            <td colspan="5" class="py-8 text-center text-neutral-2">কোন কর্মসূচি পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($events->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
