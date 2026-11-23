<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.seo_defaults
 */
class UpdateSeoDefaultsSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.site_name' => 'required|string|max:60',
            'data.title_template' => 'nullable|string|max:100',
            'data.default_description' => 'nullable|string|max:320',
            'data.default_og_image_id' => 'nullable|string|size:24',
            'data.locale' => 'nullable|string|max:10',
            'data.language' => 'nullable|string|max:10',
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
