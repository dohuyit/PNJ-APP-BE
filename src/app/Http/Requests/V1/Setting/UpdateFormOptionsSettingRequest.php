<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.form_options
 */
class UpdateFormOptionsSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.services' => 'nullable|array',
            'data.services.*.value' => 'required|string|max:40',
            'data.services.*.label' => 'required|string|max:100',
            'data.services.*.short_label' => 'nullable|string|max:40',
            'data.services.*.enabled' => 'boolean',
            'data.services.*.service_id' => 'nullable|string|size:24',
            'data.budgets' => 'nullable|array',
            'data.budgets.*.value' => 'required|string|max:40',
            'data.budgets.*.label' => 'required|string|max:100',
            'data.budgets.*.enabled' => 'boolean',
            'data.timelines' => 'nullable|array',
            'data.timelines.*.value' => 'required|string|max:40',
            'data.timelines.*.label' => 'required|string|max:100',
            'data.timelines.*.enabled' => 'boolean',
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
