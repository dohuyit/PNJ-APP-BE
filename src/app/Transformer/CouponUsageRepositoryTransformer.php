<?php

namespace App\Transformer;

use App\Models\CouponUsage;
use Illuminate\Support\Collection;

class CouponUsageRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'coupon_id' => BaseTransformer::convertIdToString($it['coupon_id'] ?? null),
                'code' => $it['code'] ?? null,
                'customer_id' => BaseTransformer::convertIdToString($it['customer_id'] ?? null),
                'phone' => $it['phone'] ?? null,
                'order_id' => BaseTransformer::convertIdToString($it['order_id'] ?? null),
                'discount_amount' => isset($it['discount_amount']) ? (int) $it['discount_amount'] : null,
                'used_at' => isset($it['used_at']) ? (int) $it['used_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(CouponUsage $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'coupon_id' => BaseTransformer::convertIdToString($e->getCouponId()),
            'code' => $e->getCode(),
            'customer_id' => BaseTransformer::convertIdToString($e->getCustomerId()),
            'phone' => $e->getPhone(),
            'order_id' => BaseTransformer::convertIdToString($e->getOrderId()),
            'discount_amount' => $e->getDiscountAmount(),
            'used_at' => $e->getUsedAt(),
        ];
    }
}
