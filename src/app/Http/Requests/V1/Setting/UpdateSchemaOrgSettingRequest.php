<?php

namespace App\Http\Requests\V1\Setting;

use App\Http\Requests\BaseFormRequest;

/**
 * Body: { "data": { ... } } — cài đặt settings.schema_org
 */
class UpdateSchemaOrgSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.name' => 'required|string|max:80',
            'data.alternate_name' => 'nullable|array',
            'data.legal_name' => 'nullable|string|max:120',
            'data.url' => 'nullable|url',
            'data.description' => 'nullable|string|max:600',
            'data.founding_date' => 'nullable|string|max:10',
            'data.founding_location' => 'nullable|string|max:100',
            'data.founder' => 'nullable|string|max:60',
            'data.founder_title' => 'nullable|string|max:60',
            'data.employees' => 'nullable|string|max:20',
            'data.tax_id' => 'nullable|string|max:20',
            'data.duns' => 'nullable|string|max:12',
            'data.license' => 'nullable|string|max:100',
            'data.copyright' => 'nullable|string|max:150',
            'data.logo_id' => 'nullable|string|size:24',
            'data.price_range' => 'nullable|string|max:10',
            'data.same_as' => 'nullable|array',
            'data.same_as.*' => 'url',
            'data.knows_about' => 'nullable|array',
            'data.awards' => 'nullable|array',
            'data.services' => 'nullable|array',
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
