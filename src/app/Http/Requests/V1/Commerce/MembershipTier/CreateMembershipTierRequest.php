<?php

namespace App\Http\Requests\V1\Commerce\MembershipTier;

use App\Http\Requests\BaseFormRequest;

class CreateMembershipTierRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code'          => 'required|string|max:50',
            'name'          => 'required|string|max:200',
            'min_spent'     => 'nullable|integer|min:0',
            'point_rate'    => 'nullable|numeric',
            'benefits_html' => 'nullable|string',
            'discount_pct'  => 'nullable|numeric',
            'card_file_id'  => 'nullable|string',
            'sort'          => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Mã hạng thẻ là bắt buộc',
            'name.required' => 'Tên hạng thẻ là bắt buộc',
        ];
    }
}
