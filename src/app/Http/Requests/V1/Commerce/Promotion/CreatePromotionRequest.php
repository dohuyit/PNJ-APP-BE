<?php

namespace App\Http\Requests\V1\Commerce\Promotion;

use App\Http\Requests\BaseFormRequest;

class CreatePromotionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'code' => 'nullable|string|max:50',
            'description_html' => 'nullable|string',
            'terms_url' => 'nullable|string|max:500',
            'type' => 'nullable|string|in:product_discount,gift_with_purchase,tiered_quantity,order_threshold_gift,payment_method,coupon',
            'scope' => 'nullable|array',
            'conditions' => 'nullable|array',
            'actions' => 'nullable|array',
            'badge' => 'nullable|array',
            'priority' => 'nullable|integer',
            'stackable' => 'nullable|boolean',
            'usage_limit' => 'nullable|integer',
            'start_at' => 'nullable|integer',
            'end_at' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,scheduled,running,paused,ended',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên khuyến mãi là bắt buộc',
        ];
    }
}
