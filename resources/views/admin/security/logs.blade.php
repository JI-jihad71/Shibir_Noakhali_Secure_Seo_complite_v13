@extends('layouts.admin')

@section('title', 'সিকিউরিটি অডিট ও অ্যাটাক লগ')

@section('content')
<div class="space-y-6" x-data="{ clearModalOpen: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-surface pb-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent flex items-center gap-2">
                <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <span>সিকিউরিটি অডিট ও আন-এথিক্যাল অ্যাক্টিভিটি লগ (Security Logs)</span>
            </h1>
            <p class="text-xs text-neutral-2 mt-1">
                ওয়েবসাইটে চালানো ডিরেক্টরি প্রোবিং, ব্রুট-ফোর্স, SQL ইনজেকশন, VPN ভিজিট ও সন্দেহজনক রিকোয়েস্টের বিস্তারিত রেকর্ড
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button @click="clearModalOpen = true" class="btn-outline text-xs inline-flex items-center gap-1.5 cursor-pointer text-rose-600 border-rose-300 hover:bg-rose-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                <span>পুরাতন লগ মুছুন</span>
            </button>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white border border-surface rounded-xl p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.security.logs') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="আইপি বা ইউআরএল খুঁজুন..."
                    class="w-full text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-accent"
                >
            </div>

            <div>
                <select name="event_type" class="w-full text-xs py-2 px-3 border border-surface rounded-lg">
                    <option value="">সকল ইভেন্ট ধরন</option>
                    <option value="traversal" {{ request('event_type') === 'traversal' ? 'selected' : '' }}>Directory Traversal</option>
                    <option value="probing" {{ request('event_type') === 'probing' ? 'selected' : '' }}>Probing / 404 Scanning</option>
                    <option value="brute_force" {{ request('event_type') === 'brute_force' ? 'selected' : '' }}>Admin Brute Force</option>
                    <option value="honeypot" {{ request('event_type') === 'honeypot' ? 'selected' : '' }}>Honeypot Trap</option>
                    <option value="sqli" {{ request('event_type') === 'sqli' ? 'selected' : '' }}>SQL Injection / XSS</option>
                    <option value="vpn" {{ request('event_type') === 'vpn' ? 'selected' : '' }}>VPN / Proxy Detected</option>
                    <option value="blocked_visit" {{ request('event_type') === 'blocked_visit' ? 'selected' : '' }}>Blocked IP Visit</option>
                </select>
            </div>

            <div>
                <select name="threat_level" class="w-full text-xs py-2 px-3 border border-surface rounded-lg">
                    <option value="">সকল থ্রেট লেভেল</option>
                    <option value="critical" {{ request('threat_level') === 'critical' ? 'selected' : '' }}>Critical</option>
                    <option value="high" {{ request('threat_level') === 'high' ? 'selected' : '' }}>High</option>
                    <option value="medium" {{ request('threat_level') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="low" {{ request('threat_level') === 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn-primary text-xs py-2 px-4 flex-grow">ফিল্টার করুন</button>
                @if(request()->hasAny(['search', 'event_type', 'threat_level']))
                    <a href="{{ route('admin.security.logs') }}" class="btn-ghost text-xs py-2 px-3 no-underline">রিসেট</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white border border-surface rounded-xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-surface bg-surface/50 text-neutral-2 font-semibold">
                        <th class="py-3 px-4">সময়</th>
                        <th class="py-3 px-4">আইপি অ্যাড্রেস</th>
                        <th class="py-3 px-4">ইভেন্ট ধরন</th>
                        <th class="py-3 px-4">মেথড ও ইউআরএল</th>
                        <th class="py-3 px-4">পে-লোড / বিবরণ</th>
                        <th class="py-3 px-4">মাত্রা</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 text-neutral-2 whitespace-nowrap">
                                {{ $log->created_at->format('d/m/y H:i:s') }}
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-info whitespace-nowrap">
                                <div>{{ $log->ip_address }}</div>
                                @if($log->user)
                                    <div class="text-[10px] text-accent font-sans font-normal">{{ $log->user->name }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                    @if($log->event_type === 'traversal') bg-purple-100 text-purple-800
                                    @elseif($log->event_type === 'brute_force') bg-rose-100 text-rose-800
                                    @elseif($log->event_type === 'honeypot') bg-red-100 text-red-800
                                    @elseif($log->event_type === 'vpn') bg-blue-100 text-blue-800
                                    @elseif($log->event_type === 'sqli') bg-red-100 text-red-900
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ strtoupper($log->event_type) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-info max-w-[240px]">
                                <span class="font-mono font-bold text-[10px] bg-slate-100 px-1 py-0.5 rounded">{{ $log->method }}</span>
                                <span class="text-xs break-all ml-1" title="{{ $log->url }}">{{ $log->url }}</span>
                            </td>
                            <td class="py-3 px-4 text-neutral-2 max-w-[260px]">
                                @if($log->payload)
                                    <span class="font-mono text-[11px] text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded block truncate" title="{{ $log->payload }}">
                                        {{ $log->payload }}
                                    </span>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">কোনো পে-লোড নেই</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-bold text-[11px] 
                                    @if($log->threat_level === 'critical') text-rose-600
                                    @elseif($log->threat_level === 'high') text-amber-600
                                    @elseif($log->threat_level === 'medium') text-blue-600
                                    @else text-slate-500 @endif">
                                    {{ ucfirst($log->threat_level) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                    @if($log->action_taken === 'blocked') bg-rose-50 text-rose-700 border border-rose-200
                                    @elseif($log->action_taken === 'warned') bg-amber-50 text-amber-700 border border-amber-200
                                    @else bg-slate-100 text-slate-700 @endif">
                                    {{ ucfirst($log->action_taken) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-neutral-2 text-xs">
                                কোনো সিকিউরিটি লগ পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <!-- Modal: Clear Old Logs -->
    <div x-show="clearModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" style="display: none;" x-transition>
        <div @click.outside="clearModalOpen = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-surface space-y-4">
            <div class="flex items-center justify-between border-b border-surface pb-3">
                <h3 class="font-display font-bold text-base text-accent flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span>পুরাতন সিকিউরিটি লগ মুছুন</span>
                </h3>
                <button @click="clearModalOpen = false" class="text-neutral-2 hover:text-info text-lg font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.security.logs.clear') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-info mb-1">মুছে ফেলার পরিসীমা নির্ধারণ করুন</label>
                    <select name="days" class="w-full text-xs py-2 px-3 border border-surface rounded-lg">
                        <option value="30">৩০ দিনের পূর্বের সকল লগ</option>
                        <option value="15">১৫ দিনের পূর্বের সকল লগ</option>
                        <option value="7">৭ দিনের পূর্বের সকল লগ</option>
                        <option value="0">সকল লগ সম্পূর্ণরূপে মুছুন (Clear All)</option>
                    </select>
                </div>

                <div class="pt-3 border-t border-surface flex items-center justify-end gap-2">
                    <button type="button" @click="clearModalOpen = false" class="btn-ghost text-xs py-2 px-3">বাতিল</button>
                    <button type="submit" class="btn-danger text-xs py-2 px-4">লগ মুছুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
