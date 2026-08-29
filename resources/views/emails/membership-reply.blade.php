@extends('emails.layouts.base')

@section('title', $subject)

@section('content')
<h2 style="color: #114575; margin-top: 0; font-size: 18px;">আসসালামু আলাইকুম {{ $application->name }},</h2>

<p>নোয়াখালী জেলা ইসলামী ছাত্রশিবিরের পক্ষ থেকে আপনার সদস্যপদ আবেদনের প্রেক্ষিতে এই বার্তাটি পাঠানো হলো:</p>

<div style="background-color: #EEF6FF; border: 1px solid #D0E7FF; padding: 18px; border-radius: 8px; margin: 20px 0;">
    <h3 style="color: #114575; margin-top: 0; font-size: 15px; margin-bottom: 10px;">বার্তা / সিদ্ধান্ত:</h3>
    <div style="color: #212529; font-size: 14px; white-space: pre-line;">
{!! nl2br(e($replyMessage)) !!}
    </div>
</div>

<div class="divider"></div>

<p style="font-size: 13px; color: #64748B;">
    <strong>আবেদনকারীর তথ্য:</strong> {{ $application->name }} | {{ $application->institution }} ({{ $application->thana }})
</p>

<p style="font-size: 13px; color: #64748B; margin-top: 15px;">
    যেকোনো তথ্যের জন্য আমাদের ইমেইল বা অফিশিয়াল নম্বরে যোগাযোগ করতে পারেন।
</p>
@endsection
