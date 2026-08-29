@extends('emails.layouts.base')

@section('content')
    <h2 style="color: #0F5132; margin-top: 0; font-size: 20px;">
        অ্যাডমিন প্যানেল ২-ফ্যাক্টর লগইন ওটিপি
    </h2>

    <p style="font-size: 15px; color: #333333; line-height: 1.6;">
        আসসালামু আলাইকুম <strong>{{ $user->name }}</strong>,
    </p>

    <p style="font-size: 14px; color: #555555; line-height: 1.6;">
        আপনার অ্যাকাউন্টে অ্যাডমিন প্যানেল থেকে লগইনের অনুরোধ এসেছে। নিরাপদে লগইন সম্পন্ন করতে নিচের ৬-সংখ্যার ওটিপি কোডটি ব্যবহার করুন:
    </p>

    <!-- OTP Code Display Box -->
    <div style="background-color: #f0fdf4; border: 2px dashed #16a34a; border-radius: 8px; padding: 18px; text-align: center; margin: 25px 0;">
        <span style="font-family: monospace; font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #15803d;">
            {{ $code }}
        </span>
        <div style="font-size: 12px; color: #6b7280; margin-top: 6px;">
            (এই কোডটি আগামী ১০ মিনিটের জন্য কার্যকর থাকবে)
        </div>
    </div>

    <p style="font-size: 13px; color: #dc2626; line-height: 1.5; background: #fef2f2; padding: 10px; border-radius: 6px;">
        ⚠️ <strong>সতর্কতা:</strong> আপনি যদি এই লগইনের চেষ্টা না করে থাকেন, তবে অবিলম্বে আপনার পাসওয়ার্ড পরিবর্তন করুন অথবা সিস্টেম অ্যাডমিনিস্ট্রেটরের সাথে যোগাযোগ করুন।
    </p>

    <div style="margin-top: 25px; font-size: 13px; color: #6b7280; border-top: 1px solid #e5e7eb; pt-15px;">
        সময়: {{ now()->format('Y-m-d H:i:s') }} | আইপি: {{ request()->ip() ?? 'N/A' }}
    </div>
@endsection
