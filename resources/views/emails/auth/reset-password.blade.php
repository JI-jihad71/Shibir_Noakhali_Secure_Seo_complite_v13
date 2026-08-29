@extends('emails.layouts.base')

@section('title', 'পাসওয়ার্ড রিসেট লিংক')

@section('content')
<h2 style="color: #114575; margin-top: 0; font-size: 18px;">আসসালামু আলাইকুম {{ $user->name }},</h2>

<p>আপনার অ্যাকাউন্ট থেকে পাসওয়ার্ড রিসেট করার জন্য একটি অনুরোধ পাওয়া গিয়েছে। পাসওয়ার্ড পরিবর্তন করতে নিচের বাটনে ক্লিক করুন:</p>

<div style="text-align: center;">
    <a href="{{ $resetUrl }}" class="btn-primary" target="_blank">পাসওয়ার্ড পরিবর্তন করুন</a>
</div>

<p style="font-size: 13px; color: #64748B;">
    এই পাসওয়ার্ড রিসেট লিংকটি আগামী <strong>{{ config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60) }} মিনিটের</strong> জন্য কার্যকর থাকবে।
</p>

<p style="font-size: 13px; color: #64748B;">
    আপনি যদি এই পাসওয়ার্ড রিসেট অনুরোধ না করে থাকেন, তবে কোনো ব্যবস্থা নেওয়ার প্রয়োজন নেই।
</p>

<div class="divider"></div>

<p style="font-size: 12px; color: #94A3B8; word-break: break-all;">
    যদি বাটন কাজ না করে, তবে নিচের লিংকটি কপি করে আপনার ব্রাউজারে পেস্ট করুন:<br>
    <a href="{{ $resetUrl }}" style="color: #114575;">{{ $resetUrl }}</a>
</p>
@endsection
