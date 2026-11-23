{{--
    Email marketing (bản tin / chiến dịch) — 1 mẫu dùng chung, bố cục theo "Email marketing" trong crm_design.html:
    nền canvas → thẻ trắng 600px bo góc → dải màu TikTok + header logo → ảnh tiêu đề → tiêu đề lớn (= chủ đề)
    → nội dung (HTML admin soạn) → chân email (mạng xã hội, công ty, văn phòng, huỷ nhận).
    Tông màu TikTok: hồng #fe2c55 (màu nhấn), xanh ngọc #25f4ee, đen #161823. Style inline + bảng để chạy trên Gmail / Outlook.
    Biến: $subject, $preheader, $body, $logo_url, $hero_url, $footer{company,brand,offices,website_url,website_label,socials}, $unsubscribe_url
--}}
<!DOCTYPE html>
<html lang="vi" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $subject }}</title>
    <style>
        body { margin: 0 !important; padding: 0 !important; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table { border-collapse: collapse !important; mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
        /* Nội dung admin soạn (HTML tự do) */
        .zd-body p { margin: 0 0 14px; }
        .zd-body h2 { margin: 22px 0 10px; font-size: 19px; line-height: 1.35; color: #161823; }
        .zd-body h3 { margin: 18px 0 8px; font-size: 16px; line-height: 1.4; color: #161823; }
        .zd-body ul, .zd-body ol { margin: 0 0 14px; padding-left: 22px; }
        .zd-body li { margin: 0 0 6px; }
        .zd-body a { color: #fe2c55; font-weight: 700; }
        .zd-body img { max-width: 100%; height: auto; border-radius: 10px; }
        .zd-body blockquote { margin: 0 0 14px; padding: 10px 16px; border-left: 4px solid #fe2c55; background: #f6f7f9; }
        @media only screen and (max-width: 620px) {
            .zd-canvas { padding: 16px 10px !important; }
            .zd-pad { padding-left: 18px !important; padding-right: 18px !important; }
            .zd-heading { font-size: 21px !important; }
            .zd-tag { display: none !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background-color:#fff0f3;">
@if($preheader)
    <div style="display:none;max-height:0;max-width:0;overflow:hidden;opacity:0;mso-hide:all;font-size:1px;line-height:1px;color:#fff0f3;">{{ $preheader }}&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;</div>
@endif

<table role="presentation" width="100%" border="0" cellpadding="0" cellspacing="0"
       style="width:100%;background-color:#fff0f3;background-image:linear-gradient(135deg,#fff0f3 0%,#e8fbfb 100%);">
    <tr>
        <td class="zd-canvas" align="center" style="padding:32px 24px;">
            <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0"><tr><td><![endif]-->
            <table role="presentation" width="100%" border="0" cellpadding="0" cellspacing="0"
                   style="width:100%;max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 6px 24px rgba(22,24,35,0.08);">

                {{-- Dải màu TikTok --}}
                <tr>
                    <td style="padding:0;height:5px;line-height:5px;font-size:0;background-color:#fe2c55;background-image:linear-gradient(90deg,#25f4ee 0%,#fe2c55 100%);">&nbsp;</td>
                </tr>

                {{-- Header: logo + nhãn chủ đề --}}
                <tr>
                    <td class="zd-pad" style="padding:18px 28px 16px;border-bottom:1px solid #ececef;">
                        <table role="presentation" width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="left" style="vertical-align:middle;">
                                    <a href="{{ $footer['website_url'] }}" target="_blank" style="text-decoration:none;">
                                        <img src="{{ $logo_url }}" alt="{{ $footer['brand'] }}" height="30" style="display:block;height:30px;width:auto;">
                                    </a>
                                </td>
                                <td class="zd-tag" align="right" style="vertical-align:middle;font:700 11px/1 Arial,Helvetica,sans-serif;letter-spacing:0.08em;text-transform:uppercase;color:#161823;">
                                    <span style="display:inline-block;padding:7px 12px;border-radius:999px;background-color:#161823;color:#ffffff;">
                                        <span style="color:#25f4ee;">&#9679;</span><span style="color:#fe2c55;">&#9679;</span>&nbsp; TikTok Shop · TMĐT
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Ảnh tiêu đề --}}
                <tr>
                    <td style="padding:0;line-height:0;font-size:0;">
                        <img src="{{ $hero_url }}" alt="{{ $subject }}" width="600" style="display:block;width:100%;max-width:600px;height:auto;">
                    </td>
                </tr>

                {{-- Tiêu đề lớn + nội dung --}}
                <tr>
                    <td class="zd-pad" style="padding:28px 28px 24px;">
                        <div style="margin:0 0 10px;font:700 12px/1 Arial,Helvetica,sans-serif;letter-spacing:0.08em;text-transform:uppercase;color:#fe2c55;">Bản tin {{ $footer['brand'] }}</div>
                        <h1 class="zd-heading" style="margin:0 0 18px;font:800 24px/1.3 Arial,Helvetica,sans-serif;color:#161823;">{{ $subject }}</h1>
                        <div style="width:48px;height:4px;margin:0 0 20px;border-radius:2px;background-color:#fe2c55;background-image:linear-gradient(90deg,#fe2c55 0%,#25f4ee 100%);font-size:0;line-height:0;">&nbsp;</div>

                        <div class="zd-body" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.65;color:#2b2d33;">
                            {!! $body !!}
                        </div>
                    </td>
                </tr>

                {{-- Chân email --}}
                <tr>
                    <td class="zd-pad" style="padding:18px 28px 24px;background-color:#f7f8fa;border-top:1px solid #ececef;font:400 12px/1.65 Arial,Helvetica,sans-serif;color:#8a8b91;">
                        @if(count($footer['socials']))
                            <div style="margin:0 0 8px;">
                                @foreach($footer['socials'] as $social)
                                    @if(!$loop->first)<span style="color:#c9cad0;"> · </span>@endif
                                    <a href="{{ $social['url'] }}" target="_blank" style="color:#161823;text-decoration:none;font-weight:700;">{{ $social['label'] }}</a>
                                @endforeach
                            </div>
                        @endif
                        <div><b style="color:#4a4c55;">{{ $footer['company'] }}</b></div>
                        @foreach($footer['offices'] as $index => $office)
                            <div>Cơ sở {{ $index + 1 }}: {{ $office }}</div>
                        @endforeach
                        <div>
                            <a href="{{ $footer['website_url'] }}" target="_blank" style="color:#fe2c55;text-decoration:none;font-weight:700;">{{ $footer['website_label'] }}</a>
                        </div>
                        <div style="margin-top:10px;">
                            Bạn nhận email này vì đã đăng ký nhận bản tin của {{ $footer['brand'] }}.
                            @if($unsubscribe_url)
                                <a href="{{ $unsubscribe_url }}" target="_blank" style="color:#8a8b91;text-decoration:underline;">Huỷ nhận email</a>
                            @endif
                        </div>
                        <div style="margin-top:2px;">&copy; {{ now()->year }} {{ $footer['brand'] }}</div>
                    </td>
                </tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td>
    </tr>
</table>
</body>
</html>
