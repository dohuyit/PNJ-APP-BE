<?php

namespace App\Http\Requests\V1\Commerce\Faq;

use App\Http\Requests\BaseFormRequest;

class UpdateFaqRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'question' => 'nullable|string|max:500',
            'answer_html' => 'nullable|string',
            'group' => 'nullable|string|max:50',
            'category_ids' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ];
    }
}
