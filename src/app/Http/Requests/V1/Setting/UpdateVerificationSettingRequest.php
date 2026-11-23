<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.verification
 */
class UpdateVerificationSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.google' => 'nullable|string|max:200',
            'data.bing' => 'nullable|string|max:200',
            'data.facebook_domain' => 'nullable|string|max:200',
            'data.zalo_domain' => 'nullable|string|max:200',
        ];
    }

    public function messages(): array
    {
        return [
            'data.required' => 'Dữ liệu cài đặt là bắt buộc',
            '*.url' => 'Đường dẫn không hợp lệ',
        ];
    }
}
