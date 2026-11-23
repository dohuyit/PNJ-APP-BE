<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.seo_files
 */
class UpdateSeoFilesSettingRequest extends BaseFormRequest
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
            'data.robots_txt' => 'nullable|string|max:10000',
            'data.block_ai_bots' => 'boolean',
            'data.custom_routes' => 'boolean',
            'data.manual_urls' => 'nullable|array',
            'data.manual_urls.*.id' => 'nullable|string',
            'data.manual_urls.*.url' => 'required|string|max:300',
            'data.manual_urls.*.changefreq' => $freq,
            'data.manual_urls.*.priority' => 'numeric|between:0.1,1',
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
