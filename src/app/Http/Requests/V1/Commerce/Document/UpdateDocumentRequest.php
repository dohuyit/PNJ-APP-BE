<?php

namespace App\Http\Requests\V1\Commerce\Document;

use App\Http\Requests\BaseFormRequest;

class UpdateDocumentRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:300',
            'group' => 'nullable|string|max:50',
            'year' => 'nullable|integer',
            'file_id' => 'nullable|string|max:50',
            'published_at' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
        ];
    }
}
