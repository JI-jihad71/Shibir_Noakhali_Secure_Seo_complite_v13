@extends('layouts.admin')

@section('title', 'প্রকাশনা ও বই ব্যবস্থাপনা')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">প্রকাশনা ও নির্দেশিকা</h1>
            <p class="text-sm text-neutral-2">ডাউনলোডযোগ্য পিডিএফ বই, গঠনতন্ত্র ও প্রকাশনা পরিচালনা</p>
        </div>
        <a href="{{ route('admin.publications.create') }}" class="inline-flex items-center gap-1.5 font-body text-sm text-primary bg-accent rounded-xs py-2 px-4 hover:bg-[#0c3154] transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>নতুন প্রকাশনা যোগ করুন</span>
        </a>
    </div>

    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">কভার</th>
                        <th class="py-3 px-4">শিরোনাম</th>
                        <th class="py-3 px-4">সাইজ</th>
                        <th class="py-3 px-4">ডাউনলোড সংখ্যা</th>
                        <th class="py-3 px-4">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($publications as $pub)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4 w-16">
                                @if($pub->cover_image)
                                    <img src="{{ storage_file_url($pub->cover_image) }}" alt="" class="w-10 h-14 object-cover rounded-xs border border-surface">
                                @else
                                    <div class="w-10 h-14 bg-surface rounded-xs flex items-center justify-center text-xs text-accent font-bold">
                                        PDF
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-info">
                                <div>{{ $pub->title }}</div>
                                @if($pub->title_en)
                                    <div class="text-xs text-neutral-2 font-normal">{{ $pub->title_en }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2">
                                {{ $pub->file_size ?: '—' }}
                            </td>
                            <td class="py-3 px-4 font-bold text-accent">
                                {{ $pub->download_count }} বার
                            </td>
                            <td class="py-3 px-4">
                                @if($pub->is_published)
                                    <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-xs text-xs font-semibold">প্রকাশিত</span>
                                @else
                                    <span class="text-gray-500 bg-gray-100 px-2 py-0.5 rounded-xs text-xs font-semibold">অপ্রকাশিত</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ storage_file_url($pub->file_path) }}" target="_blank" class="inline-flex text-xs text-info bg-neutral-1 px-2.5 py-1 rounded-xs hover:bg-surface font-medium no-underline">
                                    পিডিএফ দেখুন
                                </a>
                                <a href="{{ route('admin.publications.edit', $pub->id) }}" class="inline-flex text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt font-medium no-underline">
                                    এডিট
                                </a>
                                <form action="{{ route('admin.publications.destroy', $pub->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি এই প্রকাশনাটি মুছে ফেলতে চান?');">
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
                            <td colspan="6" class="py-8 text-center text-neutral-2">কোন প্রকাশনা যোগ করা হয়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($publications->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $publications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
