<?php

namespace App\Http\Requests\V1\Commerce\PostCategory;

use App\Http\Requests\BaseFormRequest;

class CreatePostCategoryRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'parent_id' => 'nullable|string',
            'description' => 'nullable|string',
            'sort' => 'nullable|integer',
            'seo' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên chuyên mục là bắt buộc',
        ];
    }
}
