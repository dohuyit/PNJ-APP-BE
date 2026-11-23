<?php

namespace App\Http\Requests\V1\User;

use App\Http\Requests\BaseFormRequest;

class UpdateUserProfileRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:60',
            'phone' => ['nullable', 'string', 'regex:/^0\d{9,10}$/'],
            'position' => 'nullable|string|max:60',
            'bio' => 'nullable|string|max:300',
            'avatar_id' => 'nullable|string|size:24',
            'preferences' => 'nullable|array',
            'preferences.notify_lead' => 'boolean',
            'preferences.notify_subscriber' => 'boolean',
            'preferences.calendar_howto_dismissed' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Họ tên là bắt buộc',
            'name.max' => 'Họ tên không được vượt quá 60 ký tự.',
            'phone.regex' => 'Số điện thoại không hợp lệ',
            'position.max' => 'Chức vụ không được vượt quá 60 ký tự.',
            'bio.max' => 'Giới thiệu không được vượt quá 300 ký tự.',
            'avatar_id.size' => 'Ảnh đại diện không hợp lệ',
        ];
    }
}
