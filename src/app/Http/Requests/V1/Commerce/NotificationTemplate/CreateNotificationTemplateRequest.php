<?php

namespace App\Http\Requests\V1\Commerce\NotificationTemplate;

use App\Http\Requests\BaseFormRequest;

class CreateNotificationTemplateRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:100',
            'channel' => 'required|string|max:50',
            'subject' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'zns_template_id' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Mã mẫu là bắt buộc',
            'channel.required' => 'Kênh gửi là bắt buộc',
        ];
    }
}
