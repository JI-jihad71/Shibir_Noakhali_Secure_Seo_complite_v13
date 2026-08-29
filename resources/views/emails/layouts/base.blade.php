@php
    $mailLogo = \App\Models\SiteSetting::get('mail_branding_logo') ?: \App\Models\SiteSetting::get('site_logo');
    $primaryColor = \App\Models\SiteSetting::get('mail_branding_primary_color', '#114575');
    $accentColor = \App\Models\SiteSetting::get('mail_branding_accent_color', '#00B3F1');
    $headerTitle = \App\Models\SiteSetting::get('mail_branding_header_title') ?: \App\Models\SiteSetting::get('org_name_bn', 'বাংলাদেশ ইসলামী ছাত্রশিবির');
    $headerSubtitle = \App\Models\SiteSetting::get('mail_branding_header_subtitle') ?: \App\Models\SiteSetting::get('org_short_name', 'নোয়াখালী জেলা দক্ষিণ শাখা');
    $footerNotice = \App\Models\SiteSetting::get('mail_branding_footer_text', 'এটি একটি সিস্টেম দ্বারা প্রেরিত অফিসিয়াল ইমেইল বার্তা।');
    $copyright = \App\Models\SiteSetting::get('mail_branding_copyright') ?: ('© ' . date('Y') . ' ' . $headerTitle . '। সর্বস্বত্ব সংরক্ষিত।');
    $supportPhone = \App\Models\SiteSetting::get('mail_branding_help_phone') ?: \App\Models\SiteSetting::get('office_phone');
    $supportEmail = \App\Models\SiteSetting::get('mail_branding_support_email') ?: \App\Models\SiteSetting::get('office_email', 'info@shibir-noakhali.org.bd');
    $fbUrl = \App\Models\SiteSetting::get('mail_branding_social_facebook') ?: \App\Models\SiteSetting::get('facebook_url');
    $ytUrl = \App\Models\SiteSetting::get('mail_branding_social_youtube') ?: \App\Models\SiteSetting::get('youtube_url');
    $tgUrl = \App\Models\SiteSetting::get('mail_branding_social_telegram') ?: \App\Models\SiteSetting::get('telegram_url');
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', $headerTitle)</title>
    <style>
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
        body {
            margin: 0 !important;
            padding: 0 !important;
            background-color: #F1F5F9;
            font-family: 'SolaimanLipi', 'Hind Siliguri', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1E293B;
            line-height: 1.6;
        }
        .email-wrapper {
            width: 100%;
            background-color: #F1F5F9;
            padding: 30px 10px;
        }
        .email-card {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 16px rgba(17, 69, 117, 0.06);
        }
        .email-header {
            background-color: {{ $primaryColor }};
            padding: 30px 24px;
            text-align: center;
            border-bottom: 4px solid {{ $accentColor }};
        }
        .email-header img.logo {
            max-height: 54px;
            width: auto;
            margin-bottom: 12px;
            display: inline-block;
        }
        .email-header h1 {
            color: #FFFFFF;
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.2px;
        }
        .email-header p {
            color: #E0F2FE;
            margin: 5px 0 0 0;
            font-size: 13px;
            font-weight: 500;
        }
        .email-body {
            padding: 32px 28px;
            font-size: 15px;
            color: #334155;
            line-height: 1.7;
        }
        .btn-action {
            display: inline-block;
            background-color: {{ $primaryColor }};
            color: #FFFFFF !important;
            padding: 13px 30px;
            border-radius: 6px;
            text-decoration: none !important;
            font-weight: bold;
            font-size: 15px;
            margin: 20px 0;
            text-align: center;
            border-bottom: 2px solid {{ $accentColor }};
        }
        .quote-box {
            background-color: #F8FAFC;
            border-left: 4px solid {{ $accentColor }};
            padding: 14px 18px;
            margin: 18px 0;
            border-radius: 0 8px 8px 0;
            font-size: 14px;
            color: #475569;
        }
        .info-pill {
            display: inline-block;
            background-color: #E0F2FE;
            color: {{ $primaryColor }};
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .email-footer {
            background-color: #0B192C;
            color: #94A3B8;
            padding: 24px;
            text-align: center;
            font-size: 12px;
            line-height: 1.6;
        }
        .email-footer a {
            color: {{ $accentColor }};
            text-decoration: none;
        }
        .email-socials {
            margin: 12px 0;
        }
        .email-socials a {
            display: inline-block;
            margin: 0 6px;
            color: #CBD5E1;
            font-size: 12px;
            background-color: rgba(255, 255, 255, 0.08);
            padding: 4px 10px;
            border-radius: 4px;
        }
        .divider {
            height: 1px;
            background-color: #E2E8F0;
            margin: 24px 0;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <table class="email-card" cellpadding="0" cellspacing="0" width="100%">
            <!-- Branded Header -->
            <tr>
                <td class="email-header">
                    @if($mailLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($mailLogo))
                        <img src="{{ storage_file_url($mailLogo) }}" alt="Logo" class="logo">
                    @endif
                    <h1>{{ $headerTitle }}</h1>
                    @if($headerSubtitle)
                        <p>{{ $headerSubtitle }}</p>
                    @endif
                </td>
            </tr>

            <!-- Content Area -->
            <tr>
                <td class="email-body">
                    @yield('content')
                </td>
            </tr>

            <!-- Branded Footer -->
            <tr>
                <td class="email-footer">
                    @if($footerNotice)
                        <p style="margin: 0 0 8px 0; color: #CBD5E1; font-size: 12px;">{{ $footerNotice }}</p>
                    @endif

                    @if($fbUrl || $ytUrl || $tgUrl)
                        <div class="email-socials">
                            @if($fbUrl)<a href="{{ $fbUrl }}" target="_blank">Facebook</a>@endif
                            @if($ytUrl)<a href="{{ $ytUrl }}" target="_blank">YouTube</a>@endif
                            @if($tgUrl)<a href="{{ $tgUrl }}" target="_blank">Telegram</a>@endif
                        </div>
                    @endif

                    <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 12px; margin-top: 12px;">
                        <p style="margin: 0 0 4px 0;">
                            ওয়েবসাইট: <a href="{{ config('app.url') }}">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: config('app.url') }}</a>
                            @if($supportEmail) | ইমেইল: <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a>@endif
                            @if($supportPhone) | ফোন: {{ $supportPhone }}@endif
                        </p>
                        <p style="margin: 4px 0 0 0; color: #64748B; font-size: 11px;">
                            {{ $copyright }}
                        </p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
