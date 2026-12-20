<?php

namespace App\Http\Requests\V1\Commerce\Attribute;

use App\Http\Requests\BaseFormRequest;

class CreateAttributeRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:200',
            'input_type' => 'nullable|string|in:select,multiselect,number,decimal,text,boolean',
            'unit' => 'nullable|string|max:50',
            'options' => 'nullable|array',
            'is_filterable' => 'nullable|boolean',
            'is_visible_on_detail' => 'nullable|boolean',
            'is_variant_axis' => 'nullable|boolean',
            'filter_display' => 'nullable|string',
            'sort' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên thuộc tính là bắt buộc',
        ];
    }
}
