<!DOCTYPE html>
<html lang="vi">
<head>
    <!-- Required meta tags always come first -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zeno Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            margin: 0 !important;
            padding: 0 !important;
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .email-footer {
            text-align: center;
            font-size: 12px;
            color: #888888;
            line-height: 1.6;
            font-family: Arial, sans-serif;
        }

        .email-footer a {
            color: #888888;
            text-decoration: none;
        }

        .email-footer a:hover {
            text-decoration: underline;
        }

        .email-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(to bottom, #e0f7fa, #ffffff);
            padding: 30px 30px 20px 30px;
            text-align: left;
        }

        .header img.logo {
            max-width: 140px;
            background-color: #fff;
        }

        .header-title {
            padding-top: 15px;
            font-size: 22px;
            font-weight: bold;
            color: #17a2b8;
            text-align: center;
            border-top: 1px solid #dee2e6;
            margin-top: 20px;
        }

        .body-content {
            padding: 20px 30px 30px 30px;
            color: #343a40;
            font-size: 16px;
            line-height: 1.6;
        }

        .body-content p {
            margin: 0 0 15px 0;
        }

        .alert-box {
            background-color: #e9f7fc;
            border-left: 5px solid #17a2b8;
            padding: 15px;
            margin: 25px 0;
            border-radius: 4px;
            color: #0c5460;
            font-weight: 500;
        }

        .cta-button-container {
            text-align: center;
            margin: 30px 0;
        }

        a.cta-button {
            display: inline-block;
            background-color: #17a2b8;
            color: #ffffff !important;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }

        .footer a {
            color: #17a2b8;
            text-decoration: none;
        }

        @media screen and (max-width: 600px) {

            .header,
            .body-content,
            .footer {
                padding: 20px !important;
            }

            .cta-button {
                width: 100%;
                padding: 12px 0 !important;
            }
        }
    </style>
    @stack('css')
</head>

<body >
<main>
    @yield('body')
</main>
@include('layout.footer')
<div style="display:none;">Generated at: {{ now()->toIso8601String() }}</div>

</body>
</html>
