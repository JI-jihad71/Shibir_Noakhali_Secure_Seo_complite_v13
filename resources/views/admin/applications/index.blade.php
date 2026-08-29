@extends('layouts.admin')

@section('title', 'সদস্যপদ আবেদন সমূহ')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">সদস্যপদ আবেদন ব্যবস্থাপনা</h1>
            <p class="text-sm text-neutral-2">ওয়েবসাইট থেকে জমাকৃত সদস্যপদের আবেদন ও পর্যালোচনা</p>
        </div>
    </div>

    <!-- Status Tabs / Filter -->
    <div class="bg-primary border border-surface rounded-xs p-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.applications.index') }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ !request('status') ? 'bg-accent text-primary' : 'bg-surface text-accent hover:bg-surface-alt' }} no-underline">
                সকল ({{ $statusCounts['all'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'new']) }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ request('status') == 'new' ? 'bg-amber-500 text-primary' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }} no-underline">
                নতুন ({{ $statusCounts['new'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'reviewed']) }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ request('status') == 'reviewed' ? 'bg-blue-600 text-primary' : 'bg-blue-50 text-blue-800 hover:bg-blue-100' }} no-underline">
                পর্যালোচিত ({{ $statusCounts['reviewed'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ request('status') == 'approved' ? 'bg-emerald-600 text-primary' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }} no-underline">
                অনুমোদিত ({{ $statusCounts['approved'] }})
            </a>
            <a href="{{ route('admin.applications.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-xs text-xs font-semibold {{ request('status') == 'rejected' ? 'bg-rose-600 text-primary' : 'bg-rose-50 text-rose-800 hover:bg-rose-100' }} no-underline">
                বাতিল ({{ $statusCounts['rejected'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.applications.index') }}" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="নাম, ফোন বা শিক্ষা প্রতিষ্ঠান..." class="text-xs border-surface rounded-xs px-3 py-1.5 focus:ring-accent focus:border-accent">
            <button type="submit" class="bg-accent text-primary text-xs py-1.5 px-3 rounded-xs hover:bg-[#0c3154]">অনুসন্ধান</button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-primary border border-surface rounded-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface/60 border-b border-surface text-accent font-semibold text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">তারিখ</th>
                        <th class="py-3 px-4">আবেদনকারীর নাম</th>
                        <th class="py-3 px-4">শিক্ষা প্রতিষ্ঠান ও শ্রেণি</th>
                        <th class="py-3 px-4">থানা / উপজেলা</th>
                        <th class="py-3 px-4">মোবাইল নম্বর</th>
                        <th class="py-3 px-4">স্ট্যাটাস</th>
                        <th class="py-3 px-4 text-right">পদক্ষেপ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface text-sm">
                    @forelse($applications as $app)
                        <tr class="hover:bg-neutral-1/40 transition-colors">
                            <td class="py-3 px-4 text-xs text-neutral-2 whitespace-nowrap">
                                {{ $app->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-info">
                                {{ $app->name }}
                            </td>
                            <td class="py-3 px-4 text-info">
                                <div>{{ $app->institution }}</div>
                                @if($app->class_or_year)
                                    <div class="text-xs text-neutral-2">{{ $app->class_or_year }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="bg-surface text-accent text-xs px-2 py-0.5 rounded-xs font-medium">{{ $app->thana }}</span>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-accent">
                                {{ $app->phone }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-xs border {{ $app->status_badge_class }}">
                                    {{ $app->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.applications.show', $app->id) }}" class="inline-flex text-xs text-accent bg-surface px-2.5 py-1 rounded-xs hover:bg-surface-alt font-medium no-underline">
                                    বিস্তারিত
                                </a>
                                <form action="{{ route('admin.applications.destroy', $app->id) }}" method="POST" class="inline" onsubmit="return confirm('আপনি কি এই আবেদনটি মুছে ফেলতে চান?');">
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
                            <td colspan="7" class="py-8 text-center text-neutral-2">কোন সদস্যপদ আবেদন পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($applications->hasPages())
            <div class="p-4 border-t border-surface">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
