<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.platform_categories
 */
class UpdatePlatformCategoriesSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data' => 'array',
            'data.*.key' => 'required|string|max:40',
            'data.*.label' => 'required|string|max:60',
            'data.*.short_label' => 'nullable|string|max:30',
            'data.*.icon' => 'nullable|string|max:50',
            'data.*.mat_icon' => 'nullable|string|max:50',
            'data.*.color' => 'nullable|string|max:20',
            'data.*.text_color' => 'nullable|string|max:20',
            'data.*.bg' => 'nullable|string|max:20',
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
