@extends('emails.layouts.base')

@section('title', $subject)

@section('content')
<h2 style="color: #114575; margin-top: 0; font-size: 18px;">আসসালামু আলাইকুম {{ $contactMessage->name }},</h2>

<p>নোয়াখালী জেলা ইসলামী ছাত্রশিবিরের পক্ষ থেকে আপনাকে আন্তরিক শুভেচ্ছা। আপনার বার্তার প্রেক্ষিতে আমাদের উত্তর নিচে প্রদান করা হলো:</p>

<div style="background-color: #EEF6FF; border: 1px solid #D0E7FF; padding: 18px; border-radius: 8px; margin: 20px 0;">
    <h3 style="color: #114575; margin-top: 0; font-size: 15px; margin-bottom: 10px;">উত্তর / মন্তব্য:</h3>
    <div style="color: #212529; font-size: 14px; white-space: pre-line;">
{!! nl2br(e($replyMessage)) !!}
    </div>
</div>

<div class="divider"></div>

<p style="font-size: 13px; color: #64748B; margin-bottom: 6px;"><strong>আপনার পূর্ববর্তী বার্তা:</strong></p>
<div class="quote-box">
    <strong>বিষয়:</strong> {{ $contactMessage->subject ?? 'সাধারণ অনুসন্ধান' }}<br>
    <strong>বার্তা:</strong><br>
    {!! nl2br(e($contactMessage->message)) !!}
</div>

<p style="font-size: 13px; color: #64748B; margin-top: 20px;">
    যেকোনো প্রয়োজনে নির্দ্বিধায় আমাদের সাথে পুনরায় যোগাযোগ করতে পারেন।
</p>
@endsection
