<?php

namespace App\Http\Requests\V1\Commerce\HomeSection;

use App\Http\Requests\BaseFormRequest;

class CreateHomeSectionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'type'   => 'required|string|max:50',
            'title'  => 'nullable|string|max:300',
            'sort'   => 'nullable|integer',
            'status' => 'nullable|string|max:50',
            'config' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Loại khối là bắt buộc',
        ];
    }
}
