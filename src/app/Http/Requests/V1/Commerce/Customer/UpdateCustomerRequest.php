<?php

namespace App\Http\Requests\V1\Commerce\Customer;

use App\Http\Requests\BaseFormRequest;

class UpdateCustomerRequest extends BaseFormRequest
{
    // shortcut: loose rules (controller uses $request->all()); upgrade when FE payload stabilizes
    public function rules(): array
    {
        return [
            'full_name' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:200',
            'phone' => 'nullable|string|max:30',
            'gender' => 'nullable|string|max:20',
            'birthday' => 'nullable|integer',
            'address' => 'nullable|string|max:500',
            'tier_code' => 'nullable|string|max:50',
            'tags' => 'nullable|array',
            'notes' => 'nullable|string|max:2000',
            'status' => 'nullable|string|max:50',
        ];
    }
}
