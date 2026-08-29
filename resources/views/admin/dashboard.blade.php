@extends('layouts.admin')

@section('title', 'ড্যাশবোর্ড')

@section('content')
<div class="space-y-6">
    <!-- Header Title -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">প্রশাসনিক ড্যাশবোর্ড</h1>
            <p class="text-sm text-neutral-2">বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা শাখা — সামগ্রিক তথ্য ও নিয়ন্ত্রণ</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.news.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-3 hover:bg-[#0c3154] transition-colors no-underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>নতুন সংবাদ</span>
            </a>
            <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent-1 rounded-xs py-2 px-3 hover:bg-[#138496] transition-colors no-underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>নতুন ইভেন্ট</span>
            </a>
        </div>
    </div>

    <!-- Stat Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Stat 1: Published News -->
        <div class="bg-primary border border-surface rounded-xs p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2 font-medium">প্রকাশিত সংবাদ</p>
                <p class="font-display text-2xl font-bold text-accent mt-1">{{ $stats['news_count'] }}</p>
                <a href="{{ route('admin.news.index') }}" class="text-xs text-accent-1 hover:underline mt-2 inline-block">সব দেখুন &rarr;</a>
            </div>
            <div class="w-12 h-12 bg-surface text-accent flex items-center justify-center rounded-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            </div>
        </div>

        <!-- Stat 2: Upcoming Events -->
        <div class="bg-primary border border-surface rounded-xs p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2 font-medium">আসন্ন কর্মসূচি</p>
                <p class="font-display text-2xl font-bold text-accent mt-1">{{ $stats['events_upcoming'] }}</p>
                <a href="{{ route('admin.events.index', ['filter' => 'upcoming']) }}" class="text-xs text-accent-1 hover:underline mt-2 inline-block">কর্মসূচি তালিকা &rarr;</a>
            </div>
            <div class="w-12 h-12 bg-surface text-accent flex items-center justify-center rounded-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>

        <!-- Stat 3: Pending Applications -->
        <div class="bg-primary border border-surface rounded-xs p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2 font-medium">নতুন সদস্য আবেদন</p>
                <p class="font-display text-2xl font-bold text-accent-1 mt-1">{{ $stats['pending_applications'] }}</p>
                <a href="{{ route('admin.applications.index', ['status' => 'new']) }}" class="text-xs text-accent-1 hover:underline mt-2 inline-block">আবেদন দেখুন &rarr;</a>
            </div>
            <div class="w-12 h-12 bg-neutral-1 text-accent-1 flex items-center justify-center rounded-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
        </div>

        <!-- Stat 4: Unread Messages -->
        <div class="bg-primary border border-surface rounded-xs p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2 font-medium">অপঠিত বার্তা</p>
                <p class="font-display text-2xl font-bold text-accent-2 mt-1">{{ $stats['unread_messages'] }}</p>
                <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="text-xs text-accent-1 hover:underline mt-2 inline-block">বার্তা পড়ুন &rarr;</a>
            </div>
            <div class="w-12 h-12 bg-rose-50 text-accent-2 flex items-center justify-center rounded-xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Membership Applications -->
        <div class="bg-primary border border-surface rounded-xs p-5 space-y-4">
            <div class="flex justify-between items-center border-b border-surface pb-3">
                <h3 class="font-display text-base font-bold text-accent">সাম্প্রতিক সদস্যপদ আবেদন</h3>
                <a href="{{ route('admin.applications.index') }}" class="text-xs text-accent hover:underline">সব আবেদন &rarr;</a>
            </div>
            @if($recent_applications->count() > 0)
                <div class="divide-y divide-surface">
                    @foreach($recent_applications as $app)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-semibold text-info">{{ $app->name }}</h4>
                                <p class="text-xs text-neutral-2">{{ $app->institution }} • {{ $app->thana }} • {{ $app->phone }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 text-[11px] font-medium rounded-xs border {{ $app->status_badge_class }}">
                                    {{ $app->status_label }}
                                </span>
                                <a href="{{ route('admin.applications.show', $app->id) }}" class="text-xs text-accent hover:underline">দেখুন</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-neutral-2 py-4 text-center">কোন আবেদন জমা পড়েনি।</p>
            @endif
        </div>

        <!-- Recent Contact Messages -->
        <div class="bg-primary border border-surface rounded-xs p-5 space-y-4">
            <div class="flex justify-between items-center border-b border-surface pb-3">
                <h3 class="font-display text-base font-bold text-accent">সাম্প্রতিক যোগাযোগ বার্তা</h3>
                <a href="{{ route('admin.messages.index') }}" class="text-xs text-accent hover:underline">সব বার্তা &rarr;</a>
            </div>
            @if($recent_messages->count() > 0)
                <div class="divide-y divide-surface">
                    @foreach($recent_messages as $msg)
                        <div class="py-3 flex items-center justify-between">
                            <div class="max-w-[70%]">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-semibold text-info">{{ $msg->name }}</h4>
                                    @if(!$msg->is_read)
                                        <span class="w-2 h-2 rounded-full bg-accent-2"></span>
                                    @endif
                                </div>
                                <p class="text-xs text-neutral-2 truncate">{{ $msg->subject ?: $msg->message }}</p>
                            </div>
                            <div>
                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                                    বিস্তারিত
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-neutral-2 py-4 text-center">কোন বার্তা পাওয়া যায়নি।</p>
            @endif
        </div>
    </div>
</div>
@endsection
