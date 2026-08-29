@extends('layouts.admin')

@section('title', 'সদস্যপদ আবেদনের বিস্তারিত')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-primary p-6 rounded-xs border border-surface shadow-none">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <h1 class="font-display text-xl sm:text-2xl font-bold text-on-primary">সদস্যপদ আবেদনের বিস্তারিত</h1>
                <span class="px-2.5 py-0.5 text-xs font-bold rounded-xs border {{ $application->status_badge_class }}">
                    {{ $application->status_label }}
                </span>
            </div>
            <p class="text-xs text-neutral-2">আবেদন আইডি: #{{ $application->id }} • জমাদানের তারিখ: {{ $application->created_at->format('d M, Y h:i A') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-surface hover:bg-surface-alt text-accent transition-colors no-underline">
                &larr; তালিকায় ফিরে যান
            </a>
        </div>
    </div>

    <!-- Application Details Card -->
    <div class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        <div class="flex justify-between items-center border-b border-surface pb-4">
            <div>
                <h2 class="font-display text-xl font-bold text-info">{{ $application->name }}</h2>
                <div class="text-xs text-neutral-2 flex items-center gap-3 mt-1">
                    <span>ইমেইল: @if($application->email)<a href="mailto:{{ $application->email }}" class="text-accent underline font-semibold">{{ $application->email }}</a>@else <span class="text-neutral-400">প্রদান করা হয়নি</span> @endif</span>
                    <span>•</span>
                    <span>ফোন: <a href="tel:{{ $application->phone }}" class="text-accent font-mono font-semibold">{{ $application->phone }}</a></span>
                </div>
            </div>
            <form action="{{ route('admin.applications.destroy', $application->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই আবেদনটি মুছে ফেলতে চান?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-accent-2 hover:bg-rose-50 px-3 py-1.5 rounded-xs font-medium border border-rose-200">
                    আবেদন মুছুন
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="p-3.5 bg-surface/30 rounded-xs border border-surface">
                <span class="text-xs text-neutral-2 block mb-0.5">শিক্ষা প্রতিষ্ঠান</span>
                <span class="font-semibold text-info">{{ $application->institution }}</span>
            </div>
            <div class="p-3.5 bg-surface/30 rounded-xs border border-surface">
                <span class="text-xs text-neutral-2 block mb-0.5">শ্রেণি / শিক্ষাবর্ষ</span>
                <span class="font-semibold text-info">{{ $application->class_or_year ?: 'উল্লেখ নেই' }}</span>
            </div>
            <div class="p-3.5 bg-surface/30 rounded-xs border border-surface">
                <span class="text-xs text-neutral-2 block mb-0.5">থানা / উপজেলা</span>
                <span class="font-semibold text-info">{{ $application->thana }}</span>
            </div>
            <div class="p-3.5 bg-surface/30 rounded-xs border border-surface">
                <span class="text-xs text-neutral-2 block mb-0.5">মোবাইল নম্বর</span>
                <span class="font-semibold text-accent font-mono">{{ $application->phone }}</span>
                <a href="tel:{{ $application->phone }}" class="text-xs text-accent underline ml-2">কল করুন</a>
            </div>
        </div>

        @if($application->address)
            <div class="space-y-1">
                <h4 class="text-xs font-bold text-neutral-2 uppercase tracking-wider">বর্তমান ঠিকানা</h4>
                <p class="text-sm bg-neutral-1/30 p-3.5 rounded-xs border border-surface text-info">{{ $application->address }}</p>
            </div>
        @endif

        @if($application->message)
            <div class="space-y-1">
                <h4 class="text-xs font-bold text-neutral-2 uppercase tracking-wider">আবেদনের বার্তা / মন্তব্য</h4>
                <p class="text-sm bg-neutral-1/30 p-3.5 rounded-xs border border-surface text-info whitespace-pre-line">{{ $application->message }}</p>
            </div>
        @endif

        <!-- Internal Status & Notes Form -->
        <div class="border-t border-surface pt-6 space-y-4">
            <h3 class="font-display text-base font-bold text-accent">আবেদন পর্যালোচনা ও অভ্যন্তরীণ নোট</h3>
            <form method="POST" action="{{ route('admin.applications.status', $application->id) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-info uppercase tracking-wider">স্ট্যাটাস নির্ধারণ করুন</label>
                        <select name="status" class="w-full text-sm border-neutral-2/30 rounded-xs px-3 py-2 focus:ring-accent focus:border-accent bg-primary">
                            <option value="new" {{ $application->status == 'new' ? 'selected' : '' }}>নতুন আবেদন (New)</option>
                            <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>পর্যালোচিত (Reviewed)</option>
                            <option value="approved" {{ $application->status == 'approved' ? 'selected' : '' }}>অনুমোদিত (Approved)</option>
                            <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>বাতিল (Rejected)</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-info uppercase tracking-wider">প্রশাসনিক নোট / মন্তব্য (শুধুমাত্র অ্যাডমিন প্যানেলে সংরক্ষিত থাকবে)</label>
                    <textarea name="admin_notes" rows="3" class="w-full text-sm border-neutral-2/30 rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" placeholder="দায়িত্বশীলদের সাথে যোগাযোগ হয়েছে, ইত্যাদি...">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                </div>

                <button type="submit" class="bg-accent text-primary font-semibold text-sm py-2 px-5 rounded-xs hover:bg-on-primary transition-colors">
                    স্ট্যাটাস ও নোট সংরক্ষণ করুন
                </button>
            </form>
        </div>
    </div>

    <!-- Reply History -->
    @if($application->replies && $application->replies->isNotEmpty())
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-accent uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                <span>আবেদনকারীকে প্রেরিত ইমেইলের ইতিহাস ({{ $application->replies->count() }})</span>
            </h3>

            @foreach($application->replies as $reply)
                <div class="bg-[#F8FAFC] border-l-4 border-accent p-5 rounded-r-xs border-y border-r border-surface space-y-3">
                    <div class="flex items-center justify-between text-xs text-neutral-2">
                        <span class="font-bold text-accent flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            প্রেরক: {{ $reply->admin->name ?? 'অ্যাডমিন' }}
                        </span>
                        <span>{{ $reply->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="text-xs font-semibold text-info">
                        <strong>বিষয়:</strong> {{ $reply->subject }}
                    </div>
                    <div class="text-sm text-info whitespace-pre-line bg-primary p-3.5 rounded-xs border border-surface">
                        {{ $reply->message }}
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Follow-up / Reply Email Form (If email provided) -->
    @if($application->email)
    <div class="bg-primary border border-surface rounded-xs p-6 space-y-5">
        <h3 class="text-base font-bold text-accent pb-2 border-b border-surface flex items-center gap-2">
            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
            <span>আবেদনকারীকে ইমেইল পাঠান / সিদ্ধান্ত অবহিত করুন (Send Follow-up Email)</span>
        </h3>

        <form action="{{ route('admin.applications.reply', $application->id) }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="subject" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                        ইমেইলের বিষয় (Subject) <span class="text-accent-2">*</span>
                    </label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject', 'আপনার সদস্যপদ আবেদন সংক্রান্ত — বাংলাদেশ ইসলামী ছাত্রশিবির') }}" required class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                        একই সাথে স্ট্যাটাস পরিবর্তন করুন (ঐচ্ছিক)
                    </label>
                    <select name="status" id="status" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none bg-primary">
                        <option value="">-- বর্তমান স্ট্যাটাস অপরিবর্তিত রাখুন --</option>
                        <option value="reviewed">পর্যালোচিত (Reviewed)</option>
                        <option value="approved">অনুমোদিত (Approved)</option>
                        <option value="rejected">বাতিল (Rejected)</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="message" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                    বার্তার মূল বক্তব্য (Message Body) <span class="text-accent-2">*</span>
                </label>
                <textarea name="message" id="message" rows="6" required placeholder="আবেদনকারীকে দিকনির্দেশনা, সাক্ষাৎকারের সময় বা সিদ্ধান্ত জানান..." class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">{{ old('message') }}</textarea>
                <p class="text-[11px] text-neutral-2 mt-1">আবেদনকারী <strong class="text-accent">{{ $application->email }}</strong> ঠিকানায় স্বয়ংক্রিয় প্রাতিষ্ঠানিক ডিজাইনের ইমেইল পাবেন।</p>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-surface">
                <span class="text-xs text-neutral-2">ইমেইলটি কিউ পদ্ধতিতে ব্যাকগ্রাউন্ডে প্রেরিত হবে।</span>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-accent hover:bg-on-primary text-primary font-semibold text-sm rounded-xs transition-colors shadow-none">
                    <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    <span>ইমেইল পাঠান (Send Email)</span>
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="bg-amber-50 p-4 rounded-xs border border-amber-200 text-xs text-amber-900 flex items-center gap-2">
        <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"></path></svg>
        <span>এই আবেদনকারী আবেদনের সময় কোনো ইমেইল ঠিকানা প্রদান করেননি। যোগাযোগের জন্য প্রদত্ত ফোন নম্বরটিতে (<a href="tel:{{ $application->phone }}" class="underline font-bold">{{ $application->phone }}</a>) সরাসরি যোগাযোগ করুন।</span>
    </div>
    @endif
</div>
@endsection
