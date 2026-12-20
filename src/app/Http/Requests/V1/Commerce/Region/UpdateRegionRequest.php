<?php

namespace App\Http\Requests\V1\Commerce\Region;

use App\Http\Requests\BaseFormRequest;

class UpdateRegionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'nullable|string|max:50',
            'name' => 'nullable|string|max:200',
            'province_codes' => 'nullable|array',
            'province_codes.*' => 'string|max:50',
            'banner_file_id' => 'nullable|string|max:50',
            'sort' => 'nullable|integer',
        ];
    }
}
