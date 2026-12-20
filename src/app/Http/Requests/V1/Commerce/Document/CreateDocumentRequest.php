<?php

namespace App\Http\Requests\V1\Commerce\Document;

use App\Http\Requests\BaseFormRequest;

class CreateDocumentRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:300',
            'group' => 'nullable|string|max:50',
            'year' => 'nullable|integer',
            'file_id' => 'nullable|string|max:50',
            'published_at' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề tài liệu là bắt buộc',
        ];
    }
}
