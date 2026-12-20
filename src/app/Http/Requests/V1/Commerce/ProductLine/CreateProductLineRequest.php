<?php

namespace App\Http\Requests\V1\Commerce\ProductLine;

use App\Http\Requests\BaseFormRequest;

class CreateProductLineRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'short_description' => 'nullable|string|max:500',
            'banner_file_id' => 'nullable|string',
            'is_featured_home' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'seo' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên dòng hàng là bắt buộc',
        ];
    }
}
