@extends('layouts.admin')

@section('title', 'বার্তার বিবরণ ও উত্তর')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-primary p-6 rounded-xs border border-surface shadow-none">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <h1 class="font-display text-xl sm:text-2xl font-bold text-on-primary">যোগাযোগ বার্তা ও উত্তর</h1>
                @if($message->status === 'replied')
                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        উত্তর দেওয়া হয়েছে (Replied)
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                        উত্তরের অপেক্ষায় (Pending)
                    </span>
                @endif
            </div>
            <p class="text-xs text-neutral-2">প্রাপ্তির সময়: {{ $message->created_at->format('d M, Y h:i A') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-surface hover:bg-surface-alt text-accent transition-colors no-underline">
                &larr; ইনবক্সে ফিরে যান
            </a>
        </div>
    </div>

    <!-- Original Message Card -->
    <div class="bg-primary border border-surface rounded-xs p-6 space-y-5">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 border-b border-surface pb-4">
            <div>
                <h2 class="font-display text-lg font-bold text-info">{{ $message->name }}</h2>
                <div class="text-xs text-neutral-2 flex flex-wrap items-center gap-3 mt-1">
                    <span>ইমেইল: <a href="mailto:{{ $message->email }}" class="text-accent underline font-semibold">{{ $message->email }}</a></span>
                    @if($message->phone)
                        <span>•</span>
                        <span>ফোন: <a href="tel:{{ $message->phone }}" class="text-accent font-mono">{{ $message->phone }}</a></span>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.messages.toggle-read', $message->id) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-xs text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt font-medium">
                        {{ $message->is_read ? 'অপঠিত হিসেবে চিহ্নিত করুন' : 'পঠিত হিসেবে চিহ্নিত করুন' }}
                    </button>
                </form>
                <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই বার্তাটি মুছে ফেলতে চান?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-accent-2 hover:bg-rose-50 px-3 py-1.5 rounded-xs font-medium border border-rose-200">
                        মুছুন
                    </button>
                </form>
            </div>
        </div>

        @if($message->subject)
            <div class="space-y-1">
                <span class="text-xs text-neutral-2 block font-semibold uppercase tracking-wider">বিষয় (Subject)</span>
                <p class="text-base font-bold text-accent">{{ $message->subject }}</p>
            </div>
        @endif

        <div class="space-y-1">
            <span class="text-xs text-neutral-2 block font-semibold uppercase tracking-wider">মূল বার্তা / বক্তব্য</span>
            <div class="bg-neutral-1/40 p-4 rounded-xs border border-surface text-sm text-info leading-relaxed whitespace-pre-line">
                {{ $message->message }}
            </div>
        </div>
    </div>

    <!-- Conversation / Reply History -->
    @if($message->replies && $message->replies->isNotEmpty())
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-accent uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                <span>পূর্বে প্রেরিত উত্তরের ইতিহাস ({{ $message->replies->count() }})</span>
            </h3>

            @foreach($message->replies as $reply)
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

    <!-- In-Panel Email Reply Form -->
    <div class="bg-primary border border-surface rounded-xs p-6 space-y-5">
        <h3 class="text-base font-bold text-accent pb-2 border-b border-surface flex items-center gap-2">
            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
            <span>সরাসরি ইমেইলে উত্তর প্রদান করুন (Send Email Reply)</span>
        </h3>

        <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="subject" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                    ইমেইলের বিষয় (Subject) <span class="text-accent-2">*</span>
                </label>
                <input type="text" name="subject" id="subject" value="{{ old('subject', 'Re: ' . ($message->subject ?: 'আপনার বার্তার প্রেক্ষিতে উত্তর')) }}" required class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
            </div>

            <div>
                <label for="message" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                    উত্তরের মূল বক্তব্য (Reply Message) <span class="text-accent-2">*</span>
                </label>
                <textarea name="message" id="message" rows="6" required placeholder="এখানে আপনার উত্তর বা দিকনির্দেশনা লিখুন..." class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">{{ old('message') }}</textarea>
                <p class="text-[11px] text-neutral-2 mt-1">প্রাপক <strong class="text-accent">{{ $message->email }}</strong> ঠিকানায় স্বয়ংক্রিয় প্রাতিষ্ঠানিক ডিজাইনের ইমেইল পাবেন।</p>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-surface">
                <span class="text-xs text-neutral-2">ইমেইলটি কিউ পদ্ধতিতে ব্যাকগ্রাউন্ডে প্রেরিত হবে।</span>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-accent hover:bg-on-primary text-primary font-semibold text-sm rounded-xs transition-colors shadow-none">
                    <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    <span>উত্তর পাঠান (Send Reply)</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
