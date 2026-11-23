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
                        <div class="header-title">Lead chưa được liên hệ trong SLA {{ $sla_hours }}h</div>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td class="body-content">
                        <p>Chào anh/chị <strong>{{ $employee_name }}</strong></p>
                        <p>Hệ thống xin thông báo:</p>

                        <p>
                            Yêu cầu tư vấn của khách hàng <strong>{{ $lead_name }}</strong>@if($lead_company) · {{ $lead_company }}@endif
                            (SĐT: <strong>{{ $lead_phone }}</strong>) gửi lúc {{ $created_at }}
                            đã quá {{ $sla_hours }} giờ nhưng chưa được liên hệ.
                        </p>

                        <p>
                            @if($is_assignee)
                                Anh/chị đang phụ trách lead này, vui lòng liên hệ khách hàng sớm nhất:<br>
                            @else
                                Lead chưa có người phụ trách, vui lòng giao người xử lý:<br>
                            @endif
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
