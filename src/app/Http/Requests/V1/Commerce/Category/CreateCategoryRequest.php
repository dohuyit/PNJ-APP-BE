<?php

namespace App\Http\Requests\V1\Commerce\Category;

use App\Http\Requests\BaseFormRequest;

class CreateCategoryRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'parent_id' => 'nullable|string',
            'type' => 'nullable|string|in:jewelry,watch,diamond,gift,egift,collectible',
            'audiences' => 'nullable|array',
            'icon_file_id' => 'nullable|string',
            'thumbnail_file_id' => 'nullable|string',
            'banner_file_ids' => 'nullable|array',
            'description' => 'nullable|string',
            'content_html' => 'nullable|string',
            'attribute_set_id' => 'nullable|string',
            'filter_codes' => 'nullable|array',
            'default_sort' => 'nullable|string',
            'size_guide_id' => 'nullable|string',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'is_featured' => 'nullable|boolean',
            'seo' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên danh mục là bắt buộc',
        ];
    }
}
