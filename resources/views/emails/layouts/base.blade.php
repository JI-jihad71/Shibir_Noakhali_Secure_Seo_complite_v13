<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'বাংলাদেশ ইসলামী ছাত্রশিবির')</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #EEF6FF;
            font-family: 'SolaimanLipi', 'Hind Siliguri', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #212529;
            line-height: 1.6;
            -webkit-text-size-adjust: 100%;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #EEF6FF;
            padding: 30px 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #D0E7FF;
            box-shadow: 0 4px 12px rgba(17, 69, 117, 0.08);
        }
        .header {
            background-color: #114575;
            padding: 24px 30px;
            text-align: center;
            border-bottom: 4px solid #00B3F1;
        }
        .header h1 {
            color: #FFFFFF;
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.4;
        }
        .header p {
            color: #E0F2FE;
            margin: 4px 0 0 0;
            font-size: 13px;
        }
        .content {
            padding: 32px 30px;
        }
        .btn-primary {
            display: inline-block;
            background-color: #114575;
            color: #FFFFFF !important;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
            margin: 20px 0;
            text-align: center;
        }
        .btn-primary:hover {
            background-color: #082F54;
        }
        .quote-box {
            background-color: #F8FAFC;
            border-left: 4px solid #00B3F1;
            padding: 14px 18px;
            margin: 16px 0;
            border-radius: 0 8px 8px 0;
            font-size: 14px;
            color: #475569;
        }
        .footer {
            background-color: #082F54;
            color: #E0F2FE;
            padding: 24px 30px;
            text-align: center;
            font-size: 12px;
            line-height: 1.6;
        }
        .footer a {
            color: #00B3F1;
            text-decoration: none;
        }
        .divider {
            height: 1px;
            background-color: #E2E8F0;
            margin: 24px 0;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="container" cellpadding="0" cellspacing="0" width="100%">
            <!-- Header -->
            <tr>
                <td class="header">
                    <h1>বাংলাদেশ ইসলামী ছাত্রশিবির</h1>
                    <p>নোয়াখালী জেলা শাখা</p>
                </td>
            </tr>

            <!-- Body Content -->
            <tr>
                <td class="content">
                    @yield('content')
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td class="footer">
                    <p style="margin: 0 0 6px 0; font-weight: bold;">বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা শাখা</p>
                    <p style="margin: 0 0 10px 0; color: #94A3B8;">সততা, দক্ষতা ও দেশপ্রেমের সমন্বয়ে এক অনন্য কাফেলা</p>
                    <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 10px; margin-top: 10px;">
                        <p style="margin: 0; color: #94A3B8;">
                            ওয়েবসাইট: <a href="{{ config('app.url') }}">{{ config('app.url') }}</a> | ইমেইল: {{ \App\Models\SiteSetting::get('office_email', 'info@shibir-noakhali.org.bd') }}
                        </p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
