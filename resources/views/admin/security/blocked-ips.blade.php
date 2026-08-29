@extends('layouts.admin')

@section('title', 'আইপি ব্লকলিস্ট ও ম্যানেজমেন্ট')

@section('content')
<div class="space-y-6" x-data="{ manualBlockOpen: false, whitelistOpen: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-surface pb-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent flex items-center gap-2">
                <svg class="w-7 h-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                </svg>
                <span>আইপি ব্লকলিস্ট ও নিয়ন্ত্রণ (IP Blacklist & Whitelist)</span>
            </h1>
            <p class="text-xs text-neutral-2 mt-1">
                অননুমোদিত চেষ্টা, হ্যাকিং স্ক্যানিং বা ব্রুট-ফোর্সের কারণে ব্লক হওয়া আইপি তালিকা এবং ম্যানুয়াল ব্লক/আনব্লক ব্যবস্থাপনা
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button @click="manualBlockOpen = true" class="btn-danger text-xs inline-flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>নতুন আইপি ব্লক করুন</span>
            </button>
            <button @click="whitelistOpen = true" class="btn-outline text-xs inline-flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span>হোয়াইটলিস্ট আইপি যুক্ত করুন</span>
            </button>
        </div>
    </div>

    <!-- Whitelisted Safe IPs Bar -->
    @if($whitelistedIps->isNotEmpty())
        <div class="bg-emerald-50/60 border border-emerald-200 rounded-xl p-4 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>সুরক্ষিত হোয়াইটলিস্টেড আইপি (নিরাপদ তালিকা):</span>
                </h3>
                <span class="text-[11px] text-emerald-700">মোট {{ $whitelistedIps->count() }}টি আইপি</span>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach($whitelistedIps as $wIp)
                    <div class="inline-flex items-center gap-2 bg-white border border-emerald-300 rounded-lg px-2.5 py-1 text-xs text-emerald-950 font-mono shadow-xs">
                        <span class="font-bold">{{ $wIp->ip_address }}</span>
                        @if($wIp->label)
                            <span class="text-[10px] text-neutral-2 font-sans font-normal">({{ $wIp->label }})</span>
                        @endif
                        <form method="POST" action="{{ route('admin.security.whitelist.remove', $wIp->id) }}" class="inline" onsubmit="return confirm('এই আইপিটি হোয়াইটলিস্ট থেকে সরাতে চান?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 ml-1 font-bold">×</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Search & Filter Controls -->
    <div class="bg-white border border-surface rounded-xl p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.security.blocked') }}" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-grow w-full">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="আইপি অ্যাড্রেস বা ব্লকের কারণ দিয়ে খুঁজুন..."
                    class="w-full text-xs py-2 px-3 pl-8 border border-surface rounded-lg focus:ring-1 focus:ring-accent"
                >
                <svg class="w-4 h-4 text-neutral-2 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <select name="status" class="text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-accent">
                    <option value="">সকল স্ট্যাটাস</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>শুধু সক্রিয় ব্লকড</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>ইতিমধ্যে আনব্লকড</option>
                </select>

                <button type="submit" class="btn-primary text-xs py-2 px-4 whitespace-nowrap">
                    ফিল্টার
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.security.blocked') }}" class="btn-ghost text-xs py-2 px-3 no-underline">
                        রিসেট
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Blocked IPs Table -->
    <div class="bg-white border border-surface rounded-xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-surface bg-surface/50 text-neutral-2 font-semibold">
                        <th class="py-3 px-4">আইপি অ্যাড্রেস</th>
                        <th class="py-3 px-4">ব্লক করার কারণ</th>
                        <th class="py-3 px-4">থ্রেট মাত্রা</th>
                        <th class="py-3 px-4">ব্লক করেছেন</th>
                        <th class="py-3 px-4">ব্লকের সময়</th>
                        <th class="py-3 px-4">মেয়াদ উত্তীর্ণ</th>
                        <th class="py-3 px-4">অবস্থা</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface">
                    @forelse($blockedIps as $item)
                        <tr class="hover:bg-slate-50 transition-colors {{ !$item->is_active ? 'opacity-60 bg-slate-50/50' : '' }}">
                            <td class="py-3 px-4 font-mono font-bold text-info whitespace-nowrap">
                                {{ $item->ip_address }}
                            </td>
                            <td class="py-3 px-4 text-info max-w-[280px]">
                                <span class="line-clamp-2" title="{{ $item->reason }}">{{ $item->reason }}</span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                    @if($item->threat_level === 'critical') bg-rose-100 text-rose-800
                                    @elseif($item->threat_level === 'high') bg-amber-100 text-amber-800
                                    @else bg-slate-100 text-slate-800 @endif">
                                    {{ strtoupper($item->threat_level) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-neutral-2">
                                {{ $item->blocked_by }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-neutral-2">
                                {{ $item->blocked_at ? $item->blocked_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-neutral-2">
                                {{ $item->expires_at ? $item->expires_at->format('d/m/Y H:i') : 'স্থায়ী (Permanent)' }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($item->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                        ব্লকড
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600">
                                        আনব্লকড
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                @if($item->is_active)
                                    <form method="POST" action="{{ route('admin.security.unblock', $item->id) }}" class="inline" onsubmit="return confirm('আইপি {{ $item->ip_address }} আনব্লক করতে চান?');">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 text-xs font-semibold rounded bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-300 transition-colors">
                                            আনব্লক করুন
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('admin.security.blocked.destroy', $item->id) }}" class="inline" onsubmit="return confirm('এই রেকর্ডটি ডিলিট করতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 text-xs text-rose-500 hover:text-rose-700" title="রেকর্ড মুছে ফেলুন">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-10 text-neutral-2 text-xs">
                                কোনো ব্লকড আইপি পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($blockedIps->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $blockedIps->links() }}
            </div>
        @endif
    </div>

    <!-- Modal 1: Manual Block IP -->
    <div x-show="manualBlockOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" style="display: none;" x-transition>
        <div @click.outside="manualBlockOpen = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-surface space-y-4">
            <div class="flex items-center justify-between border-b border-surface pb-3">
                <h3 class="font-display font-bold text-base text-accent flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                    <span>ম্যানুয়ালি আইপি ব্লক করুন</span>
                </h3>
                <button @click="manualBlockOpen = false" class="text-neutral-2 hover:text-info text-lg font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.security.block') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-info mb-1">আইপি অ্যাড্রেস (IP Address) *</label>
                    <input type="text" name="ip_address" placeholder="e.g. 192.168.1.100 or 103.145.12.1" required class="w-full text-xs font-mono py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-rose-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-info mb-1">ব্লক করার কারণ (Reason) *</label>
                    <input type="text" name="reason" placeholder="e.g. ক্ষতিকর স্ক্যানিং এবং ডিরেক্টরি প্রোবিং" required class="w-full text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-rose-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-info mb-1">থ্রেট লেভেল</label>
                        <select name="threat_level" class="w-full text-xs py-2 px-3 border border-surface rounded-lg">
                            <option value="critical">Critical (সর্বোচ্চ)</option>
                            <option value="high" selected>High (উচ্চ)</option>
                            <option value="medium">Medium (মাঝারি)</option>
                            <option value="low">Low (সাধারণ)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-info mb-1">স্থায়িত্ব (ঘণ্টা)</label>
                        <select name="duration_hours" class="w-full text-xs py-2 px-3 border border-surface rounded-lg">
                            <option value="24" selected>২৪ ঘণ্টা</option>
                            <option value="72">৩ দিন (৭২ ঘণ্টা)</option>
                            <option value="168">৭ দিন</option>
                            <option value="720">৩০ দিন</option>
                            <option value="0">স্থায়ী (Permanent)</option>
                        </select>
                    </div>
                </div>

                <div class="pt-3 border-t border-surface flex items-center justify-end gap-2">
                    <button type="button" @click="manualBlockOpen = false" class="btn-ghost text-xs py-2 px-3">বাতিল</button>
                    <button type="submit" class="btn-danger text-xs py-2 px-4">আইপি ব্লক নিশ্চিত করুন</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Add Whitelist IP -->
    <div x-show="whitelistOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" style="display: none;" x-transition>
        <div @click.outside="whitelistOpen = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-surface space-y-4">
            <div class="flex items-center justify-between border-b border-surface pb-3">
                <h3 class="font-display font-bold text-base text-accent flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span>হোয়াইটলিস্টে নিরাপদ আইপি যুক্ত করুন</span>
                </h3>
                <button @click="whitelistOpen = false" class="text-neutral-2 hover:text-info text-lg font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.security.whitelist.add') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-info mb-1">আইপি অ্যাড্রেস (IP Address) *</label>
                    <input type="text" name="ip_address" placeholder="e.g. 103.204.80.12" required class="w-full text-xs font-mono py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-info mb-1">লেবেল / পরিচিতি (ঐচ্ছিক)</label>
                    <input type="text" name="label" placeholder="e.g. জেলা অফিস আইপি বা অ্যাডমিন হোম নেটওয়ার্ক" class="w-full text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-emerald-500">
                </div>

                <p class="text-[11px] text-neutral-2 leading-relaxed">
                    💡 <strong>নোট:</strong> হোয়াইটলিস্টে যুক্ত থাকা আইপি ফায়ারওয়াল দ্বারা কখনোই ব্লক হবে না।
                </p>

                <div class="pt-3 border-t border-surface flex items-center justify-end gap-2">
                    <button type="button" @click="whitelistOpen = false" class="btn-ghost text-xs py-2 px-3">বাতিল</button>
                    <button type="submit" class="btn-primary text-xs py-2 px-4">হোয়াইটলিস্টে যুক্ত করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
