<?php

namespace App\Http\Requests\V1\Commerce\Bank;

use App\Http\Requests\BaseFormRequest;

class CreateBankRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:200',
            'short_name' => 'nullable|string|max:100',
            'logo_file_id' => 'nullable|string|max:50',
            'supports_installment' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Mã ngân hàng là bắt buộc',
            'name.required' => 'Tên ngân hàng là bắt buộc',
        ];
    }
}
