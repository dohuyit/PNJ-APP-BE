<?php

namespace App\Http\Requests\V1\Commerce\SizeGuide;

use App\Http\Requests\BaseFormRequest;

class CreateSizeGuideRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'content_html' => 'nullable|string',
            'image_file_ids' => 'nullable|array',
            'image_file_ids.*' => 'string|max:50',
            'size_table' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên hướng dẫn size là bắt buộc',
        ];
    }
}
