@extends('layouts.admin')

@section('title', 'মেইল কম্পোজার (Mail Composer)')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-primary p-6 rounded-xs border border-surface shadow-none">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold font-display text-on-primary">কাস্টম মেইল কম্পোজার</h1>
            <p class="text-xs text-neutral-2 mt-1">যেকোনো প্রাপক, আবেদনকারী অথবা যোগাযোগকারীকে সরাসরি অ্যাডমিন প্যানেল থেকে ব্র্যান্ডেড ইমেইল পাঠান।</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.mail.logs') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-surface hover:bg-surface-alt text-accent transition-colors no-underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span>প্রেরিত মেইল লগ</span>
            </a>
        </div>
    </div>

    <!-- Composer Card -->
    <div class="bg-primary p-6 rounded-xs border border-surface shadow-none" x-data="{
        selectedRecipient: '',
        toEmail: '{{ old('to_email', $prefilledEmail) }}',
        setRecipient(email) {
            this.toEmail = email;
        }
    }">
        <form action="{{ route('admin.mail.send') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Quick Picker for Contacts/Applicants -->
            @if(($contacts && $contacts->isNotEmpty()) || ($applicants && $applicants->isNotEmpty()))
            <div class="bg-[#F8FAFC] p-3.5 rounded-xs border border-surface flex flex-col sm:flex-row sm:items-center gap-3">
                <label class="text-xs font-bold text-accent whitespace-nowrap flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>দ্রুত প্রাপক নির্বাচন করুন:</span>
                </label>
                <select x-model="selectedRecipient" @change="if(selectedRecipient) setRecipient(selectedRecipient)" class="w-full text-xs rounded-xs border border-neutral-2/30 focus:border-accent py-1.5 px-2 bg-primary">
                    <option value="">-- সাম্প্রতিক যোগাযোগকারী বা আবেদনকারী থেকে বেছে নিন --</option>
                    @if($contacts->isNotEmpty())
                        <optgroup label="যোগাযোগ বার্তা প্রেরক">
                            @foreach($contacts as $contact)
                                <option value="{{ $contact->email }}">{{ $contact->name }} ({{ $contact->email }})</option>
                            @endforeach
                        </optgroup>
                    @endif
                    @if($applicants->isNotEmpty())
                        <optgroup label="সদস্যপদ আবেদনকারী">
                            @foreach($applicants as $applicant)
                                <option value="{{ $applicant->email }}">{{ $applicant->name }} ({{ $applicant->email }})</option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
            </div>
            @endif

            <!-- To Email -->
            <div>
                <label for="to_email" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                    প্রাপকের ইমেইল (To) <span class="text-accent-2">*</span>
                </label>
                <input type="email" name="to_email" id="to_email" x-model="toEmail" required placeholder="recipient@example.com" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
            </div>

            <!-- Subject -->
            <div>
                <label for="subject" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                    ইমেইলের বিষয় (Subject) <span class="text-accent-2">*</span>
                </label>
                <input type="text" name="subject" id="subject" value="{{ old('subject', $prefilledSubject) }}" required placeholder="বিষয় লিখুন..." class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
            </div>

            <!-- Body Message -->
            <div>
                <label for="message" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                    বার্তার মূল বিষয়বস্তু (Message Body) <span class="text-accent-2">*</span>
                </label>
                <textarea name="message" id="message" rows="8" required placeholder="এখানে আপনার বার্তা লিখুন..." class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">{{ old('message') }}</textarea>
                <p class="text-[11px] text-neutral-2 mt-1">বার্তাটি স্বয়ংক্রিয়ভাবে অফিসিয়াল প্রাতিষ্ঠানিক ডিজাইনের হেডার ও ফুটার সহ প্রেরিত হবে।</p>
            </div>

            <!-- Optional Attachment -->
            <div>
                <label for="attachment" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                    সংযুক্তি ফাইল (Optional Attachment)
                </label>
                <input type="file" name="attachment" id="attachment" class="w-full text-xs text-neutral-2 file:mr-4 file:py-2 file:px-4 file:rounded-xs file:border-0 file:text-xs file:font-semibold file:bg-surface file:text-accent hover:file:bg-surface-alt">
                <p class="text-[11px] text-neutral-2 mt-1">সমর্থিত ফরম্যাট: PDF, DOC, DOCX, JPG, PNG, ZIP (সর্বোচ্চ ১০ মেগাবাইট)</p>
            </div>

            <!-- Actions -->
            <div class="pt-4 border-t border-surface flex items-center justify-between">
                <span class="text-xs text-neutral-2">নিরাপত্তার স্বার্থে প্রতি মিনিটে সর্বোচ্চ ১৫টি মেইল পাঠানোর সীমা প্রযোজ্য।</span>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-accent hover:bg-on-primary text-primary font-semibold text-sm rounded-xs transition-colors shadow-none">
                    <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    <span>ইমেইল পাঠান (Send)</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
