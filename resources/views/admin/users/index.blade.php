@extends('layouts.admin')

@section('title', 'অ্যাডমিন ইউজারস ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">অ্যাডমিন ইউজারস ব্যবস্থাপনা</h1>
            <p class="text-sm text-neutral-2">প্যানেল অ্যাডমিন ও কন্টেন্ট এডিটরদের অ্যাকাউন্ট ও অনুমতি পরিচালনা (সুপার অ্যাডমিন)</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন অ্যাডমিন তৈরি করুন</span>
        </a>
    </div>

    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">নাম</th>
                        <th class="py-3 px-4">ইমেইল ঠিকানা</th>
                        <th class="py-3 px-4">রোল / অনুমতি</th>
                        <th class="py-3 px-4">তৈরির তারিখ</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4 font-semibold text-info flex items-center gap-2">
                                <div class="w-7 h-7 bg-accent-1 text-primary rounded-full flex items-center justify-center font-bold text-xs">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                                <span>{{ $user->name }}</span>
                                @if(Auth::id() === $user->id)
                                    <span class="text-[10px] bg-neutral-1 text-on-primary px-1.5 py-0.5 rounded">(আপনি)</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-info">
                                {{ $user->email }}
                            </td>
                            <td class="py-3 px-4">
                                @if($user->isSuperAdmin())
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-xs bg-rose-100 text-rose-800 border border-rose-300">
                                        সুপার অ্যাডমিন (Super Admin)
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-xs bg-blue-100 text-blue-800 border border-blue-300">
                                        কন্টেন্ট এডিটর (Editor)
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2">
                                {{ $user->created_at->format('d M, Y') }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt font-medium no-underline">
                                    এডিট
                                </a>
                                @if(Auth::id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই অ্যাডমিন অ্যাকাউন্টটি মুছে ফেলতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-accent-2 hover:bg-rose-50 px-2 py-1 rounded-xs font-medium">
                                            মুছুন
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-neutral-2">কোন ব্যবহারকারী পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
