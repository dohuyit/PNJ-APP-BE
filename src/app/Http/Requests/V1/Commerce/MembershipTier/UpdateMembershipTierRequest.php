<?php

namespace App\Http\Requests\V1\Commerce\MembershipTier;

use App\Http\Requests\BaseFormRequest;

class UpdateMembershipTierRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'code'          => 'nullable|string|max:50',
            'name'          => 'nullable|string|max:200',
            'min_spent'     => 'nullable|integer|min:0',
            'point_rate'    => 'nullable|numeric',
            'benefits_html' => 'nullable|string',
            'discount_pct'  => 'nullable|numeric',
            'card_file_id'  => 'nullable|string',
            'sort'          => 'nullable|integer',
        ];
    }
}
