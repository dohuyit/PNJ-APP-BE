<?php

namespace App\Http\Requests\V1\Commerce\Brand;

use App\Http\Requests\BaseFormRequest;

class CreateBrandRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:2000',
            'group' => 'nullable|string|max:50',
            'origin' => 'nullable|string|max:50',
            'is_new_badge' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'logo_file_id' => 'nullable|string',
            'showcase_image_file_id' => 'nullable|string',
            'cover_file_ids' => 'nullable|array',
            'cover_file_ids.*' => 'nullable|string',
            'seo' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên thương hiệu là bắt buộc',
            'status.in' => 'Trạng thái không hợp lệ',
        ];
    }
}
