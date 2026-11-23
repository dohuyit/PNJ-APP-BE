@extends('layout.master')
@section('body')
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8f9fa;">
    <tr>
        <td align="center" style="padding: 20px 10px;">
            <table class="email-container">
                <!-- Header -->
                <tr>
                    <td class="header">
                        <img src="{{ env('APP_URL') }}/img/logo/zeno-logo.png" alt="Zeno Digital Logo" class="logo">
                        <div class="header-title">Bài viết bị trả về chỉnh sửa</div>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td class="body-content">
                        <p>Chào anh/chị <strong>{{ $employee_name }}</strong></p>
                        <p>Hệ thống xin thông báo:</p>

                        <p>Bài viết <strong>{{ $article_title }}</strong> đã được @if($reviewer_name)[ {{ $reviewer_name }} ] @endif trả về nháp để chỉnh sửa.</p>
                        @if($note)
                            <p>Góp ý: <em>{{ $note }}</em></p>
                        @endif

                        <p>
                            Anh/chị chỉnh sửa theo góp ý rồi gửi duyệt lại<br>
                            <a href="{{ $article_link }}" style="color: red; font-weight: 700; text-decoration: none;">TẠI ĐÂY</a>
                        </p>
                        <p>Trân trọng,</p>
                        <p><strong>Đội ngũ Zeno Digital</strong></p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection
