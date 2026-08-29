@extends('layouts.admin')

@section('title', 'মেইল লগ (Mail Logs)')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-primary p-6 rounded-xs border border-surface shadow-none">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold font-display text-on-primary">আউটগোয়িং মেইল লগ</h1>
            <p class="text-xs text-neutral-2 mt-1">সিস্টেম থেকে প্রেরিত সমস্ত ইমেইল, পাসওয়ার্ড রিসেট, বার্তা উত্তর এবং তাদের ডেলিভারি স্ট্যাটাস পর্যবেক্ষণ করুন।</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.mail.compose') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-accent hover:bg-on-primary text-primary transition-colors no-underline">
                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                <span>নতুন মেইল কম্পোজ</span>
            </a>
            @if($logs->isNotEmpty())
            <form action="{{ route('admin.mail.logs.clear') }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে সকল মেইল লগ মুছে ফেলতে চান?');">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-accent-2 transition-colors border border-rose-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span>লগ পরিষ্কার করুন</span>
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-primary p-4 rounded-xs border border-surface shadow-none flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2">মোট মেইল</p>
                <p class="text-xl font-bold font-display text-accent mt-0.5">{{ $stats['total'] }}</p>
            </div>
            <div class="w-8 h-8 rounded-full bg-surface flex items-center justify-center text-accent">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
        </div>
        <div class="bg-primary p-4 rounded-xs border border-surface shadow-none flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2">সফলভাবে প্রেরিত</p>
                <p class="text-xl font-bold font-display text-emerald-600 mt-0.5">{{ $stats['sent'] }}</p>
            </div>
            <div class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
        </div>
        <div class="bg-primary p-4 rounded-xs border border-surface shadow-none flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2">কিউতে অপেক্ষারত</p>
                <p class="text-xl font-bold font-display text-sky-600 mt-0.5">{{ $stats['queued'] }}</p>
            </div>
            <div class="w-8 h-8 rounded-full bg-sky-50 flex items-center justify-center text-sky-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <div class="bg-primary p-4 rounded-xs border border-surface shadow-none flex items-center justify-between">
            <div>
                <p class="text-xs text-neutral-2">ব্যর্থ হয়েছে</p>
                <p class="text-xl font-bold font-display text-rose-600 mt-0.5">{{ $stats['failed'] }}</p>
            </div>
            <div class="w-8 h-8 rounded-full bg-rose-50 flex items-center justify-center text-rose-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-primary p-4 rounded-xs border border-surface shadow-none">
        <form method="GET" action="{{ route('admin.mail.logs') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="ইমেইল বা বিষয় দিয়ে খুঁজুন..." class="w-full text-xs px-3 py-2 rounded-xs border border-neutral-2/30 focus:border-accent outline-none">
            </div>
            <div>
                <select name="type" class="w-full text-xs px-3 py-2 rounded-xs border border-neutral-2/30 focus:border-accent outline-none bg-primary">
                    <option value="">-- সকল ধরনের মেইল (All Types) --</option>
                    <option value="password-reset" {{ request('type') === 'password-reset' ? 'selected' : '' }}>পাসওয়ার্ড রিসেট (Password Reset)</option>
                    <option value="contact-reply" {{ request('type') === 'contact-reply' ? 'selected' : '' }}>যোগাযোগ বার্তা উত্তর (Contact Reply)</option>
                    <option value="membership-confirmation" {{ request('type') === 'membership-confirmation' ? 'selected' : '' }}>সদস্যপদ স্বীকৃতি (Membership Confirm)</option>
                    <option value="membership-reply" {{ request('type') === 'membership-reply' ? 'selected' : '' }}>সদস্যপদ উত্তর (Membership Reply)</option>
                    <option value="custom" {{ request('type') === 'custom' ? 'selected' : '' }}>কাস্টম মেইল (Custom Composer)</option>
                    <option value="test" {{ request('type') === 'test' ? 'selected' : '' }}>টেস্ট ইমেইল (SMTP Test)</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3 py-2 rounded-xs border border-neutral-2/30 focus:border-accent outline-none bg-primary">
                    <option value="">-- সকল স্ট্যাটাস (All Status) --</option>
                    <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent (প্রেরিত)</option>
                    <option value="queued" {{ request('status') === 'queued' ? 'selected' : '' }}>Queued (কিউতে)</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed (ব্যর্থ)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="w-full py-2 px-3 bg-accent hover:bg-on-primary text-primary text-xs font-semibold rounded-xs transition-colors">ফিল্টার প্রয়োগ</button>
                @if(request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.mail.logs') }}" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-info text-xs font-semibold rounded-xs transition-colors text-center no-underline">রিসেট</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-primary rounded-xs border border-surface shadow-none overflow-hidden">
        @if($logs->isEmpty())
            <div class="p-12 text-center text-neutral-2">
                <svg class="w-12 h-12 mx-auto mb-3 text-neutral-2/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <p class="font-medium text-sm">কোনো মেইল লগ পাওয়া যায়নি।</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F8FAFC] border-b border-surface text-neutral-2 uppercase font-semibold">
                        <tr>
                            <th class="py-3 px-4">প্রাপকের ঠিকানা (To)</th>
                            <th class="py-3 px-4">বিষয় (Subject)</th>
                            <th class="py-3 px-4">ধরন (Type)</th>
                            <th class="py-3 px-4">স্ট্যাটাস (Status)</th>
                            <th class="py-3 px-4">সময় (Date/Time)</th>
                            <th class="py-3 px-4 text-right">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface">
                        @foreach($logs as $log)
                        <tr class="hover:bg-neutral-1/50 transition-colors">
                            <td class="py-3 px-4 font-semibold text-info">
                                {{ $log->to_address }}
                            </td>
                            <td class="py-3 px-4 text-info max-w-xs truncate" title="{{ $log->subject }}">
                                {{ $log->subject }}
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $typeBadge = match($log->type) {
                                        'password-reset' => ['bg' => 'bg-purple-100 text-purple-800', 'label' => 'পাসওয়ার্ড রিসেট'],
                                        'contact-reply' => ['bg' => 'bg-blue-100 text-blue-800', 'label' => 'বার্তা উত্তর'],
                                        'membership-confirmation' => ['bg' => 'bg-emerald-100 text-emerald-800', 'label' => 'সদস্যপদ স্বীকার'],
                                        'membership-reply' => ['bg' => 'bg-teal-100 text-teal-800', 'label' => 'সদস্যপদ উত্তর'],
                                        'custom' => ['bg' => 'bg-sky-100 text-sky-800', 'label' => 'কাস্টম মেইল'],
                                        'test' => ['bg' => 'bg-amber-100 text-amber-800', 'label' => 'টেস্ট ইমেইল'],
                                        default => ['bg' => 'bg-gray-100 text-gray-800', 'label' => $log->type],
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $typeBadge['bg'] }}">
                                    {{ $typeBadge['label'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($log->status === 'sent')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Sent
                                    </span>
                                @elseif($log->status === 'queued')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-sky-100 text-sky-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-600"></span> Queued
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-100 text-rose-800" title="{{ $log->error_message }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Failed
                                    </span>
                                    @if($log->error_message)
                                        <p class="text-[10px] text-rose-600 mt-0.5 max-w-xs truncate" title="{{ $log->error_message }}">{{ $log->error_message }}</p>
                                    @endif
                                @endif
                            </td>
                            <td class="py-3 px-4 text-neutral-2 whitespace-nowrap">
                                {{ $log->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                @if($log->status !== 'sent')
                                <form action="{{ route('admin.mail.logs.retry', $log) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 bg-accent text-primary text-[11px] font-semibold rounded-xs hover:bg-[#0c3154] transition-colors" title="পুনরায় পাঠান (Retry send)">
                                        পুনরায় পাঠান
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.mail.logs.destroy', $log) }}" method="POST" class="inline" onsubmit="return confirm('এই লগটি মুছে ফেলতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-neutral-2 hover:text-accent-2 transition-colors align-middle" title="মুছে ফেলুন">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-surface">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
