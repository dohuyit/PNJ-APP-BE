<?php

namespace App\Http\Requests\V1\Role;

use App\Http\Requests\BaseFormRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Validation\Rule;

class CreateRoleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => 'nullable|string|max:50|regex:/^[a-z0-9_]+$/',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:200',
            'color' => ['nullable', 'string', Rule::in(Role::COLORS)],
            'icon' => 'nullable|string|max:100',
            'permissions' => 'nullable|array',
            'permissions.*.module' => ['required', 'string', Rule::in(array_keys(Permission::getAllModule()))],
            'permissions.*.actions' => 'required|array',
            'permissions.*.actions.*' => ['string', Rule::in(array_keys(Permission::getAllAction()))],
        ];
    }

    public function messages(): array
    {
        return [
            'key.regex' => 'Mã vai trò chỉ gồm chữ thường, số và dấu gạch dưới.',
            'name.required' => 'Tên vai trò là bắt buộc',
            'name.max' => 'Tên vai trò không được vượt quá 100 ký tự.',
            'description.max' => 'Mô tả không được vượt quá 200 ký tự.',
            'color.in' => 'Màu vai trò không hợp lệ.',
            'permissions.*.module.in' => 'Module phân quyền không hợp lệ.',
            'permissions.*.actions.*.in' => 'Thao tác phân quyền không hợp lệ.',
        ];
    }
}
