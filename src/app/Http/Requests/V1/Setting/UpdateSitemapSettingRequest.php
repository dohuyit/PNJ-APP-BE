<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.sitemap
 */
class UpdateSitemapSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $freq = 'in:always,hourly,daily,weekly,monthly,yearly,never';

        return [
            'data' => 'required|array',
            'data.images' => 'boolean',
            'data.types' => 'nullable|array',
            'data.types.*.collection' => 'required|string',
            'data.types.*.include' => 'boolean',
            'data.types.*.priority' => 'numeric|between:0,1',
            'data.types.*.changefreq' => $freq,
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
