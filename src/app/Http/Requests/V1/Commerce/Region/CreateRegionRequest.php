<?php

namespace App\Http\Requests\V1\Commerce\Region;

use App\Http\Requests\BaseFormRequest;

class CreateRegionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:200',
            'province_codes' => 'nullable|array',
            'province_codes.*' => 'string|max:50',
            'banner_file_id' => 'nullable|string|max:50',
            'sort' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Mã vùng là bắt buộc',
            'name.required' => 'Tên vùng là bắt buộc',
        ];
    }
}
