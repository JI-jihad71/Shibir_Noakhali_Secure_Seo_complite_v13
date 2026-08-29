@extends('layouts.admin')

@section('title', 'নিরাপত্তা ও ফায়ারওয়াল ওভারভিউ')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-surface pb-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent flex items-center gap-2">
                <svg class="w-7 h-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span>নিরাপত্তা ও ফায়ারওয়াল ব্যবস্থাপনা (WAF & Security Center)</span>
            </h1>
            <p class="text-xs text-neutral-2 mt-1">
                ওয়েবসাইটের রিয়েলটাইম সাইবার নিরাপত্তা পর্যবেক্ষণ, ডিরেক্টরি প্রোবিং ট্র্যাকিং, আইপি ব্লকলিস্ট এবং ২-ফ্যাক্টর অথেন্টিকেশন নিয়ন্ত্রণ
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.security.blocked') }}" class="btn-outline text-xs inline-flex items-center gap-1.5 no-underline">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                <span>ব্লকড আইপি তালিকা</span>
            </a>
            <a href="{{ route('admin.security.settings') }}" class="btn-primary text-xs inline-flex items-center gap-1.5 no-underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>ফায়ারওয়াল সেটিংস</span>
            </a>
        </div>
    </div>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Metric 1: Active Blocked IPs -->
        <div class="bg-white border border-rose-100 rounded-xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-600">সক্রিয় ব্লকড আইপি</span>
                    <div class="text-3xl font-extrabold text-slate-900 mt-1 font-mono">{{ $totalBlocked }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-rose-50 flex items-center justify-between text-[11px] text-neutral-2">
                <span>অটোমেটিক ও ম্যানুয়াল ব্লক</span>
                <a href="{{ route('admin.security.blocked') }}" class="text-rose-600 font-semibold hover:underline no-underline">তালিকা দেখুন &rarr;</a>
            </div>
        </div>

        <!-- Metric 2: Today Threats Intercepted -->
        <div class="bg-white border border-amber-100 rounded-xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600">আজকের মোট প্রতিরোধ</span>
                    <div class="text-3xl font-extrabold text-slate-900 mt-1 font-mono">{{ $totalAttacksToday }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-amber-50 flex items-center justify-between text-[11px] text-neutral-2">
                <span>আজ মধ্যরাত থেকে রেকর্ডকৃত</span>
                <a href="{{ route('admin.security.logs') }}" class="text-amber-600 font-semibold hover:underline no-underline">লগ দেখুন &rarr;</a>
            </div>
        </div>

        <!-- Metric 3: Critical Threats -->
        <div class="bg-white border border-purple-100 rounded-xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-600">উচ্চমাত্রার আক্রমণ</span>
                    <div class="text-3xl font-extrabold text-slate-900 mt-1 font-mono">{{ $criticalThreatsToday }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-purple-50 text-[11px] text-neutral-2">
                <span>ব্রুট-ফোর্স, SQLi ও ট্রাভার্সাল</span>
            </div>
        </div>

        <!-- Metric 4: Firewall Defense Status -->
        <div class="bg-white border border-emerald-100 rounded-xl p-5 shadow-xs relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">ফায়ারওয়াল ও 2FA অবস্থা</span>
                    <div class="text-lg font-bold text-emerald-700 mt-1 flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>সক্রিয় ও সুরক্ষিত</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-emerald-50 flex items-center justify-between text-[11px]">
                <span class="text-neutral-2">2FA: {{ ($settings['two_factor_enabled'] ?? '0') === '1' ? 'চালু' : 'বন্ধ' }}</span>
                <span class="text-neutral-2">VPN ব্লক: {{ ($settings['vpn_detection_enabled'] ?? '0') === '1' ? 'চালু' : 'বন্ধ' }}</span>
            </div>
        </div>
    </div>

    <!-- Status Strip: Protection Rules Overview -->
    <div class="bg-white border border-surface rounded-xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
            <div class="flex items-center gap-3 p-2 bg-surface/50 rounded-lg">
                <div class="w-8 h-8 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">10x</div>
                <div>
                    <div class="font-bold text-info">ডিরেক্টরি প্রোবিং লিমিট</div>
                    <div class="text-neutral-2">১০ বার ভুল চেষ্টার পর অটো ব্লক</div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-2 bg-surface/50 rounded-lg">
                <div class="w-8 h-8 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center font-bold">5x</div>
                <div>
                    <div class="font-bold text-info">ব্রুট-ফোর্স প্রটেকশন</div>
                    <div class="text-neutral-2">৫ বার ভুল পাসওয়ার্ডে আইপি লক</div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-2 bg-surface/50 rounded-lg">
                <div class="w-8 h-8 rounded-md bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <div>
                    <div class="font-bold text-info">2FA অথেন্টিকেশন</div>
                    <div class="text-neutral-2">{{ ($settings['two_factor_enabled'] ?? '0') === '1' ? 'ইমেইল ওটিপি সক্রিয়' : 'ঐচ্ছিক / বন্ধ' }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-2 bg-surface/50 rounded-lg">
                <div class="w-8 h-8 rounded-md bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"></path></svg>
                </div>
                <div>
                    <div class="font-bold text-info">VPN ও প্রক্সি ট্র্যাকার</div>
                    <div class="text-neutral-2">{{ ($settings['vpn_detection_enabled'] ?? '0') === '1' ? 'স্বয়ংক্রিয় সনাক্তকরণ ও ব্লক' : 'ট্র্যাকিং বন্ধ' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Column: Active Blocked IPs & Recent Attack Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Col 1: Active Blocked IPs Preview (1/3 width) -->
        <div class="bg-white border border-surface rounded-xl p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-surface pb-3">
                <h2 class="font-display text-base font-bold text-accent flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>সক্রিয় ব্লকড আইপি তালিকা</span>
                </h2>
                <a href="{{ route('admin.security.blocked') }}" class="text-xs font-semibold text-rose-600 hover:underline no-underline">
                    সকল আইপি ({{ $totalBlocked }}) &rarr;
                </a>
            </div>

            @if($activeBlockedIps->isEmpty())
                <div class="text-center py-8 text-neutral-2 text-xs">
                    <svg class="w-8 h-8 text-emerald-500 mx-auto mb-2 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>বর্তমানে কোনো আইপি ব্লকড অবস্থায় নেই।</span>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($activeBlockedIps as $blocked)
                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-slate-800">{{ $blocked->ip_address }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $blocked->threat_level === 'critical' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ strtoupper($blocked->threat_level) }}
                                </span>
                            </div>
                            <p class="text-slate-600 line-clamp-1" title="{{ $blocked->reason }}">{{ $blocked->reason }}</p>
                            <div class="flex items-center justify-between pt-1 text-[11px] text-neutral-2">
                                <span>{{ $blocked->blocked_at->diffForHumans() }}</span>
                                <form method="POST" action="{{ route('admin.security.unblock', $blocked->id) }}">
                                    @csrf
                                    <button type="submit" class="text-emerald-700 hover:text-emerald-900 font-bold hover:underline">
                                        আনব্লক করুন
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Col 2: Recent Security Activity Logs (2/3 width) -->
        <div class="lg:col-span-2 bg-white border border-surface rounded-xl p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-surface pb-3">
                <h2 class="font-display text-base font-bold text-accent flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>সাম্প্রতিক আন-এথিক্যাল ও ক্ষতিকর অ্যাক্টিভিটি লগ</span>
                </h2>
                <a href="{{ route('admin.security.logs') }}" class="text-xs font-semibold text-accent hover:underline no-underline">
                    পূর্ণাঙ্গ লগ দেখুন &rarr;
                </a>
            </div>

            @if($recentLogs->isEmpty())
                <div class="text-center py-10 text-neutral-2 text-xs">
                    <svg class="w-8 h-8 text-emerald-500 mx-auto mb-2 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>কোনো ক্ষতিকর বা সন্দেহজনক আক্রমণ সনাক্ত হয়নি।</span>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-surface bg-surface/40 text-neutral-2 font-semibold">
                                <th class="py-2.5 px-3">সময়</th>
                                <th class="py-2.5 px-3">আইপি অ্যাড্রেস</th>
                                <th class="py-2.5 px-3">অ্যাটাক ধরন</th>
                                <th class="py-2.5 px-3">ইউআরএল / বিবরণ</th>
                                <th class="py-2.5 px-3">মাত্রা</th>
                                <th class="py-2.5 px-3 text-right">পদক্ষেপ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface">
                            @foreach($recentLogs as $log)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-2.5 px-3 text-neutral-2 whitespace-nowrap">
                                        {{ $log->created_at->format('H:i:s d/m') }}
                                    </td>
                                    <td class="py-2.5 px-3 font-mono font-semibold text-info whitespace-nowrap">
                                        {{ $log->ip_address }}
                                    </td>
                                    <td class="py-2.5 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                            @if($log->event_type === 'traversal') bg-purple-100 text-purple-800
                                            @elseif($log->event_type === 'brute_force') bg-rose-100 text-rose-800
                                            @elseif($log->event_type === 'honeypot') bg-red-100 text-red-800
                                            @elseif($log->event_type === 'vpn') bg-blue-100 text-blue-800
                                            @else bg-amber-100 text-amber-800 @endif">
                                            {{ strtoupper($log->event_type) }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-info max-w-[200px] truncate" title="{{ $log->url }}">
                                        {{ $log->url }}
                                    </td>
                                    <td class="py-2.5 px-3 whitespace-nowrap">
                                        <span class="font-bold text-[11px] 
                                            @if($log->threat_level === 'critical') text-rose-600
                                            @elseif($log->threat_level === 'high') text-amber-600
                                            @else text-slate-600 @endif">
                                            {{ ucfirst($log->threat_level) }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold 
                                            @if($log->action_taken === 'blocked') bg-rose-50 text-rose-700 border border-rose-200
                                            @elseif($log->action_taken === 'warned') bg-amber-50 text-amber-700 border border-amber-200
                                            @else bg-slate-100 text-slate-600 @endif">
                                            {{ ucfirst($log->action_taken) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
