<?php

namespace App\Http\Requests\V1\Commerce\InstallmentPlan;

use App\Http\Requests\BaseFormRequest;

class CreateInstallmentPlanRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'provider' => 'required|string|max:50',
            'bank_code' => 'nullable|string|max:50',
            'months' => 'nullable|array',
            'months.*' => 'integer|min:1',
            'interest_rate' => 'nullable|numeric',
            'fee_pct' => 'nullable|numeric',
            'min_order_amount' => 'nullable|integer|min:0',
            'applies_to' => 'nullable|array',
            'applies_to.*' => 'string|max:50',
            'excluded_category_ids' => 'nullable|array',
            'start_at' => 'nullable|integer',
            'end_at' => 'nullable|integer',
            'status' => 'nullable|string|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'provider.required' => 'Nhà cung cấp là bắt buộc',
        ];
    }
}
