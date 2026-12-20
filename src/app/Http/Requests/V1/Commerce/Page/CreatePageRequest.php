<?php

namespace App\Http\Requests\V1\Commerce\Page;

use App\Http\Requests\BaseFormRequest;

class CreatePageRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:300',
            'slug' => 'nullable|string|max:300',
            'type' => 'nullable|string|in:about,guide,policy,service',
            'content_html' => 'nullable|string',
            'attachment_file_ids' => 'nullable|array',
            'seo' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề trang là bắt buộc',
        ];
    }
}
