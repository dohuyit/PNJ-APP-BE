<?php

namespace App\Http\Requests\V1\Commerce\PostAuthor;

use App\Http\Requests\BaseFormRequest;

class UpdatePostAuthorRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:200',
            'slug' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:200',
            'avatar_file_id' => 'nullable|string',
            'bio' => 'nullable|string',
            'role' => 'nullable|string|in:editor,contributor,admin',
            'status' => 'nullable|string|in:active,inactive',
            'social_links' => 'nullable|array',
            'sort' => 'nullable|integer',
        ];
    }
}
