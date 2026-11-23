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
                        <div class="header-title">Có bài viết cần duyệt</div>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td class="body-content">
                        <p>Chào anh/chị <strong>{{ $employee_name }}</strong></p>
                        <p>Hệ thống xin thông báo:</p>

                        <p>Anh/chị @if($requester_name)[ {{ $requester_name }} ] @endif đã gửi bài viết <strong>{{ $article_title }}</strong><br>
                            chờ duyệt vào lúc {{ $submitted_at }}.
                        </p>
                        @if($note)
                            <p>Ghi chú: <em>{{ $note }}</em></p>
                        @endif

                        <p>
                            Anh/chị truy cập vào liên kết bên dưới để xem và duyệt bài<br>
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
