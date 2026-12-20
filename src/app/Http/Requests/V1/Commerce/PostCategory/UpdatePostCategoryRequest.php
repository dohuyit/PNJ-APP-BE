<?php

namespace App\Http\Requests\V1\Commerce\PostCategory;

use App\Http\Requests\BaseFormRequest;

class UpdatePostCategoryRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:200',
            'slug' => 'nullable|string|max:200',
            'parent_id' => 'nullable|string',
            'description' => 'nullable|string',
            'sort' => 'nullable|integer',
        ];
    }
}
