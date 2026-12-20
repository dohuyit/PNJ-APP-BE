<?php

namespace App\Http\Requests\V1\Commerce\EcardCategory;

use App\Http\Requests\BaseFormRequest;

class CreateEcardCategoryRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'nullable|string|max:100',
            'name' => 'required|string|max:300',
            'sort' => 'nullable|integer',
            'active_from' => 'nullable|integer',
            'active_to' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên chủ đề thiệp là bắt buộc',
        ];
    }
}
