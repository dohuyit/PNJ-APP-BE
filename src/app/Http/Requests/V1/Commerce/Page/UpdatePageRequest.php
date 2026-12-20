<?php

namespace App\Http\Requests\V1\Commerce\Page;

use App\Http\Requests\BaseFormRequest;

class UpdatePageRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:300',
            'slug' => 'nullable|string|max:300',
            'type' => 'nullable|string|in:about,guide,policy,service',
            'content_html' => 'nullable|string',
            'attachment_file_ids' => 'nullable|array',
            'seo' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ];
    }
}
