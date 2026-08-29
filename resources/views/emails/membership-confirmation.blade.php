@extends('emails.layouts.base')

@section('title', 'সদস্যপদ আবেদন প্রাপ্তি স্বীকার')

@section('content')
<h2 style="color: #114575; margin-top: 0; font-size: 18px;">আসসালামু আলাইকুম {{ $application->name }},</h2>

<p>আলহামদুলিল্লাহ, বাংলাদেশ ইসলামী ছাত্রশিবির নোয়াখালী জেলা শাখায় আপনার <strong>সদস্যপদ আবেদন</strong> সফলভাবে গৃহীত হয়েছে। কাফেলায় সম্পৃক্ত হওয়ার আগ্রহ প্রকাশ করায় আপনাকে আন্তরিক মোবারকবাদ।</p>

<div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; padding: 18px; border-radius: 8px; margin: 20px 0;">
    <h3 style="color: #114575; margin-top: 0; font-size: 15px; margin-bottom: 12px;">আপনার আবেদনের বিবরণ:</h3>
    <table style="width: 100%; font-size: 14px; color: #334155;" cellpadding="4" cellspacing="0">
        <tr>
            <td style="width: 120px; color: #64748B; font-weight: 500;">নাম:</td>
            <td><strong>{{ $application->name }}</strong></td>
        </tr>
        <tr>
            <td style="color: #64748B; font-weight: 500;">শিক্ষা প্রতিষ্ঠান:</td>
            <td>{{ $application->institution }}</td>
        </tr>
        @if($application->class_or_year)
        <tr>
            <td style="color: #64748B; font-weight: 500;">শ্রেণি / বর্ষ:</td>
            <td>{{ $application->class_or_year }}</td>
        </tr>
        @endif
        <tr>
            <td style="color: #64748B; font-weight: 500;">থানা / শাখা:</td>
            <td>{{ $application->thana }}</td>
        </tr>
        <tr>
            <td style="color: #64748B; font-weight: 500;">মোবাইল:</td>
            <td>{{ $application->phone }}</td>
        </tr>
    </table>
</div>

<p>আপনার এলাকার সংশ্লিষ্ট দায়িত্বশীল ভাইয়েরা দ্রুততম সময়ের মধ্যে আপনার সাথে যোগাযোগ করবেন, ইনশাআল্লাহ।</p>

<p style="font-size: 13px; color: #64748B; margin-top: 20px;">
    আল্লাহ আমাদের সবাইকে দ্বীনের পথে অবিচল রাখুন। আমিন।
</p>
@endsection
