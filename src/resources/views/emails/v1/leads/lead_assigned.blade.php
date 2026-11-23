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
                        <div class="header-title">Bạn được giao phụ trách yêu cầu tư vấn</div>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td class="body-content">
                        <p>Chào anh/chị <strong>{{ $employee_name }}</strong></p>
                        <p>Anh/chị @if($assigner_name)[ {{ $assigner_name }} ] @endif đã giao cho anh/chị phụ trách yêu cầu tư vấn:</p>

                        <p>
                            Khách hàng: <strong>{{ $lead_name }}</strong>@if($lead_company) · {{ $lead_company }}@endif<br>
                            Số điện thoại: <strong>{{ $lead_phone }}</strong><br>
                            @if($lead_email)Email: {{ $lead_email }}<br>@endif
                            Dịch vụ quan tâm: {{ $lead_services ?: '—' }}<br>
                            Thời gian gửi: {{ $created_at }}
                        </p>

                        <p>
                            Anh/chị truy cập vào liên kết bên dưới để xem và liên hệ khách hàng:<br>
                            <a href="{{ $lead_link }}" style="color: red; font-weight: 700; text-decoration: none;">TẠI ĐÂY</a>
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
