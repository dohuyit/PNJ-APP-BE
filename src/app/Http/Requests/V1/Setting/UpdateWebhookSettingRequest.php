<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.webhook
 */
class UpdateWebhookSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.url' => ['nullable', 'url', 'starts_with:https://'],
            'data.secret' => 'nullable|string|max:200',
            'data.enabled' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'data.required' => 'Dữ liệu cài đặt là bắt buộc',
            'data.url.starts_with' => 'Webhook phải dùng https://',
            '*.url' => 'Đường dẫn không hợp lệ',
        ];
    }
}
