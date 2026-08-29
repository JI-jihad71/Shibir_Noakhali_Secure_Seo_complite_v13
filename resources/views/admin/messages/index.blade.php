@extends('layouts.admin')

@section('title', 'যোগাযোগ বার্তা সমূহ')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">যোগাযোগ বার্তা ইনবক্স</h1>
            <p class="text-sm text-neutral-2">ওয়েবসাইটের যোগাযোগ ফরম থেকে আসা মেসেজ ও বার্তা</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-primary border border-surface rounded-xs p-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.messages.index') }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ !request('filter') ? 'bg-accent text-primary' : 'bg-surface text-accent hover:bg-surface-alt' }} no-underline">
                সকল বার্তা
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ request('filter') == 'unread' ? 'bg-accent-2 text-primary' : 'bg-rose-50 text-accent-2 hover:bg-rose-100' }} no-underline">
                অপঠিত বার্তা ({{ $unreadCount }})
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'read']) }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ request('filter') == 'read' ? 'bg-accent text-primary' : 'bg-surface text-accent hover:bg-surface-alt' }} no-underline">
                পঠিত বার্তা
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">অবস্থা</th>
                        <th class="py-3 px-4">প্রেরকের নাম</th>
                        <th class="py-3 px-4">ইমেইল ও ফোন</th>
                        <th class="py-3 px-4">বিষয় / মেসেজের সারসংক্ষেপ</th>
                        <th class="py-3 px-4">তারিখ</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($messages as $msg)
                        <tr class="hover:bg-neutral-1/40 transition-colors {{ !$msg->is_read ? 'bg-surface/20 font-medium' : '' }}">
                            <td class="py-3 px-4 w-12 text-center">
                                @if(!$msg->is_read)
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-accent-2" title="নতুন / অপঠিত"></span>
                                @else
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-gray-300" title="পঠিত"></span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-info">
                                <div class="flex items-center gap-2">
                                    <span>{{ $msg->name }}</span>
                                    @if($msg->status === 'replied')
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded bg-emerald-100 text-emerald-800">উত্তর দেওয়া হয়েছে</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2">
                                <div>{{ $msg->email }}</div>
                                <div>{{ $msg->phone ?: '' }}</div>
                            </td>
                            <td class="py-3 px-4 text-info max-w-xs truncate">
                                <span class="font-semibold text-accent">{{ $msg->subject ?: 'বিষয়বিহীন বার্তা' }}:</span>
                                <span class="text-neutral-2">{{ Str::limit($msg->message, 60) }}</span>
                            </td>
                            <td class="py-3 px-4 text-xs text-neutral-2 whitespace-nowrap">
                                {{ $msg->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="inline-flex text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt font-medium no-underline">
                                    পড়ুন
                                </a>
                                <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই বার্তাটি মুছে ফেলতে চান?');">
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
                            <td colspan="6" class="py-8 text-center text-neutral-2">কোন বার্তা পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
