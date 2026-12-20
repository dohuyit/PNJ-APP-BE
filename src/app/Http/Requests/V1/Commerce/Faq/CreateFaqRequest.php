<?php

namespace App\Http\Requests\V1\Commerce\Faq;

use App\Http\Requests\BaseFormRequest;

class CreateFaqRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'question' => 'required|string|max:500',
            'answer_html' => 'required|string',
            'group' => 'nullable|string|max:50',
            'category_ids' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'Câu hỏi là bắt buộc',
            'answer_html.required' => 'Câu trả lời là bắt buộc',
        ];
    }
}
