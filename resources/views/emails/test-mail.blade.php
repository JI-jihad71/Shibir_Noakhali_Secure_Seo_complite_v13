@extends('emails.layouts.base')

@section('title', 'এসএমটিপি টেস্ট ইমেইল (SMTP Test Email)')

@section('content')
<h2 style="color: #114575; margin-top: 0; font-size: 18px;">আলহামদুলিল্লাহ! টেস্ট ইমেইল সফলভাবে প্রেরিত হয়েছে।</h2>

<p>আপনার ওয়েবসাইটের SMTP মেইল কনফিগারেশন সঠিকভাবে কাজ করছে।</p>

<div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; padding: 16px; border-radius: 8px; margin: 20px 0; font-size: 13px; color: #475569;">
    <strong>সার্ভার টাইম:</strong> {{ now()->format('d M Y, h:i A') }}<br>
    <strong>প্রেরক:</strong> {{ config('mail.from.name') }} ({{ config('mail.from.address') }})<br>
    <strong>মেইলার:</strong> {{ config('mail.default') }} ({{ config('mail.mailers.smtp.host') }}:{{ config('mail.mailers.smtp.port') }})
</div>

<p style="font-size: 13px; color: #64748B;">
    এখন থেকে ওয়েবসাইটের পাসওয়ার্ড রিসেট, যোগাযোগ বার্তার উত্তর, সদস্যপদ আবেদন প্রাপ্তি স্বীকার এবং কাস্টম ইমেইলসমূহ এই কনফিগারেশন ব্যবহার করে পাঠানো হবে।
</p>
@endsection
