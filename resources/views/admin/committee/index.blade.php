@extends('layouts.admin')

@section('title', 'নেতৃত্ব ও কমিটি ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নেতৃত্ব ও কমিটি তালিকা</h1>
            <p class="text-sm text-neutral-2">জেলা, থানা ও ক্যাম্পাস শাখার দায়িত্বশীলদের তালিকা ও ক্রমবিন্যাস</p>
        </div>
        <a href="{{ route('admin.committee.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন দায়িত্বশীল যোগ করুন</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-primary border border-surface rounded-xs p-4">
        <form method="GET" action="{{ route('admin.committee.index') }}" class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.committee.index') }}" class="px-3 py-1.5 rounded-xs text-sm font-medium {{ !request('level') ? 'bg-accent text-primary' : 'bg-surface text-accent hover:bg-surface-alt' }} no-underline">
                সকল স্তর
            </a>
            <a href="{{ route('admin.committee.index', ['level' => 'district']) }}" class="px-3 py-1.5 rounded-xs text-sm font-medium {{ request('level') == 'district' ? 'bg-accent text-primary' : 'bg-surface text-accent hover:bg-surface-alt' }} no-underline">
                জেলা শাখা (District)
            </a>
            <a href="{{ route('admin.committee.index', ['level' => 'thana']) }}" class="px-3 py-1.5 rounded-xs text-sm font-medium {{ request('level') == 'thana' ? 'bg-accent text-primary' : 'bg-surface text-accent hover:bg-surface-alt' }} no-underline">
                থানা / উপজেলা শাখা (Thana)
            </a>
            <a href="{{ route('admin.committee.index', ['level' => 'ward_campus']) }}" class="px-3 py-1.5 rounded-xs text-sm font-medium {{ request('level') == 'ward_campus' ? 'bg-accent text-primary' : 'bg-surface text-accent hover:bg-surface-alt' }} no-underline">
                ওয়ার্ড / ক্যাম্পাস শাখা (Ward/Campus)
            </a>
        </form>
    </div>

    <!-- Members Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">ক্রম</th>
                        <th class="py-3 px-4">ছবি</th>
                        <th class="py-3 px-4">নাম</th>
                        <th class="py-3 px-4">দায়িত্ব / পদবী</th>
                        <th class="py-3 px-4">কমিটি স্তর ও ইউনিট</th>
                        <th class="py-3 px-4">যোগাযোগ</th>
                        <th class="py-3 px-4">দৃশ্যমানতা</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($members as $member)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4 font-bold text-accent">
                                {{ $member->display_order }}
                            </td>
                            <td class="py-3 px-4 w-12">
                                @if($member->photo)
                                    <img src="{{ storage_file_url($member->photo) }}" alt="" class="w-10 h-10 object-cover rounded-full border border-surface">
                                @else
                                    <div class="w-10 h-10 bg-accent text-primary rounded-full flex items-center justify-center font-bold text-xs">
                                        {{ mb_substr($member->name, 0, 1) }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-info">
                                <div>{{ $member->name }}</div>
                                @if($member->name_en)
                                    <div class="text-xs text-neutral-2 font-normal">{{ $member->name_en }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-accent font-medium">
                                {{ $member->position }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="bg-surface text-accent text-xs font-semibold px-2 py-0.5 rounded-xs">
                                    {{ match($member->committee_level) {
                                        'district' => 'জেলা শাখা',
                                        'thana' => 'থানা শাখা',
                                        'ward_campus' => 'ক্যাম্পাস/ওয়ার্ড',
                                        default => $member->committee_level
                                    } }}
                                </span>
                                @if($member->unit_name)
                                    <div class="text-xs text-neutral-2 mt-0.5">{{ $member->unit_name }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2">
                                <div>{{ $member->phone ?: '—' }}</div>
                                <div>{{ $member->email ?: '' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @if($member->is_visible)
                                    <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-xs text-xs font-semibold">দৃশ্যমান</span>
                                @else
                                    <span class="text-gray-500 bg-gray-100 px-2 py-0.5 rounded-xs text-xs font-semibold">লুকানো</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.committee.edit', $member->id) }}" class="inline-flex text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt font-medium no-underline">
                                    এডিট
                                </a>
                                <form action="{{ route('admin.committee.destroy', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই দায়িত্বশীলের তথ্য মুছে ফেলতে চান?');">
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
                            <td colspan="8" class="py-8 text-center text-neutral-2">কোন দায়িত্বশীলের তথ্য পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($members->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $members->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
