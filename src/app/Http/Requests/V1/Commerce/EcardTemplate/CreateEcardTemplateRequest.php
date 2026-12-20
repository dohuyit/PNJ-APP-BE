<?php

namespace App\Http\Requests\V1\Commerce\EcardTemplate;

use App\Http\Requests\BaseFormRequest;

class CreateEcardTemplateRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'category_id' => 'nullable|string|max:50',
            'name' => 'required|string|max:300',
            'image_file_id' => 'nullable|string|max:50',
            'default_message' => 'nullable|string',
            'sms_template' => 'nullable|string',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên mẫu thiệp là bắt buộc',
        ];
    }
}
