<?php

namespace App\Http\Requests\V1\Commerce\PaymentMethod;

use App\Http\Requests\BaseFormRequest;
use App\Models\PaymentMethod;

class CreatePaymentMethodRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:200',
            'description' => 'nullable|string|max:1000',
            'logo_file_id' => 'nullable|string',
            'gateway' => 'nullable|string|max:50',
            'config' => 'nullable|array',
            'min_amount' => 'nullable|integer|min:0',
            'max_amount' => 'nullable|integer|min:0',
            'allowed_fulfillment' => 'nullable|array',
            'notice_html' => 'nullable|string',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:' . PaymentMethod::STATUS_ACTIVE . ',' . PaymentMethod::STATUS_INACTIVE,
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Mã phương thức là bắt buộc',
            'name.required' => 'Tên phương thức là bắt buộc',
        ];
    }
}
