<?php

namespace App\Http\Requests\V1\User;

use App\Http\Requests\BaseFormRequest;

class UpdateUserRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:60',
            'role_id' => 'nullable|string|size:24',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Họ tên là bắt buộc',
            'name.max' => 'Họ tên không được vượt quá 100 ký tự.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'position.max' => 'Chức vụ không được vượt quá 60 ký tự.',
            'role_id.size' => 'Vai trò không hợp lệ',
        ];
    }
}
