@extends('layouts.admin')

@section('title', 'শাখা ও ক্যাম্পাস ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">শাখা ও উপজেলা ব্যবস্থাপনা</h1>
            <p class="text-sm text-neutral-2">নোয়াখালী জেলা শাখার অধীনস্থ উপজেলা, পৌরসভা, কলেজ, মাদরাসা ও ক্যাম্পাস শাখাসমূহ পরিচালনা করুন</p>
        </div>
        <a href="{{ route('admin.branches.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন শাখা যোগ করুন</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xs">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-primary border border-surface rounded-xs p-4">
        <form method="GET" action="{{ route('admin.branches.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="শাখার নাম, অবস্থান বা দায়িত্বশীল..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <select name="type" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="">সকল ধরন (All Types)</option>
                    @foreach($institutionTypes as $key => $label)
                        <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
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
                    <a href="{{ route('admin.branches.index') }}" class="bg-surface text-accent text-sm py-2 px-3 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                        রিসেট
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Branches Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">ছবি</th>
                        <th class="py-3 px-4">শাখার নাম ও অবস্থান</th>
                        <th class="py-3 px-4">প্রতিষ্ঠান ধরন</th>
                        <th class="py-3 px-4">যোগাযোগ</th>
                        <th class="py-3 px-4">ক্রম</th>
                        <th class="py-3 px-4">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($branches as $branch)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4">
                                <div class="w-16 h-12 bg-surface rounded overflow-hidden border border-surface flex-shrink-0 flex items-center justify-center">
                                    @if($branch->cover_image)
                                        <img src="{{ storage_file_url($branch->cover_image) }}" alt="{{ $branch->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-xs text-neutral-2 font-bold">শাখা</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ route('branches.show', $branch->slug) }}" target="_blank" class="font-semibold text-accent hover:text-accent-1 no-underline flex items-center gap-1">
                                    <span>{{ $branch->name }}</span>
                                    <svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                                @if($branch->location)
                                    <p class="text-xs text-neutral-2 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-accent-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span>{{ $branch->location }}</span>
                                    </p>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 bg-surface text-accent text-xs font-semibold rounded-xs">
                                    {{ $branch->institution_type_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2">
                                @if($branch->contact_person_name)
                                    <div class="font-medium text-info">{{ $branch->contact_person_name }}</div>
                                @endif
                                @if($branch->contact_phone)
                                    <div>{{ $branch->contact_phone }}</div>
                                @endif
                                @if(!$branch->contact_person_name && !$branch->contact_phone)
                                    <span class="text-neutral-2/60">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold text-accent">
                                {{ $branch->display_order }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.branches.toggle', $branch) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="স্ট্যাটাস পরিবর্তন করুন" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $branch->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition-colors cursor-pointer">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $branch->is_active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
                                        {{ $branch->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.branches.edit', $branch) }}" class="text-accent hover:text-accent-1 font-medium p-1 transition-colors" title="সম্পাদনা">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.branches.destroy', $branch) }}" class="inline" onsubmit="return confirm('এই শাখাটি স্থায়ীভাবে মুছে ফেলবেন?')">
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
                            <td colspan="7" class="py-8 px-4 text-center text-neutral-2">
                                কোনো শাখা পাওয়া যায়নি। নতুন শাখা যোগ করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($branches->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $branches->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
