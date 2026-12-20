<?php

namespace App\Http\Requests\V1\Commerce\Collection;

use App\Http\Requests\BaseFormRequest;

class CreateCollectionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'brand_id' => 'nullable|string',
            'description' => 'nullable|string',
            'cover_file_id' => 'nullable|string',
            'banner_file_ids' => 'nullable|array',
            'launch_date' => 'nullable|integer',
            'is_wedding' => 'nullable|boolean',
            'is_new_badge' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'seo' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên bộ sưu tập là bắt buộc',
        ];
    }
}
