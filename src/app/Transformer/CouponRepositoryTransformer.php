<?php

namespace App\Transformer;

use App\Models\Coupon;
use Illuminate\Support\Collection;

class CouponRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'promotion_id' => BaseTransformer::convertIdToString($it['promotion_id'] ?? null),
                'type' => $it['type'] ?? null,
                'customer_id' => BaseTransformer::convertIdToString($it['customer_id'] ?? null),
                'usage_limit_total' => isset($it['usage_limit_total']) ? (int) $it['usage_limit_total'] : null,
                'usage_limit_per_customer' => isset($it['usage_limit_per_customer']) ? (int) $it['usage_limit_per_customer'] : null,
                'used_count' => (int) ($it['used_count'] ?? 0),
                'is_listed' => (bool) ($it['is_listed'] ?? false),
                'start_at' => isset($it['start_at']) ? (int) $it['start_at'] : null,
                'end_at' => isset($it['end_at']) ? (int) $it['end_at'] : null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Coupon $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'code' => $e->getCode(),
            'promotion_id' => BaseTransformer::convertIdToString($e->getPromotionId()),
            'type' => $e->getType(),
            'customer_id' => BaseTransformer::convertIdToString($e->getCustomerId()),
            'usage_limit_total' => $e->getUsageLimitTotal(),
            'usage_limit_per_customer' => $e->getUsageLimitPerCustomer(),
            'used_count' => $e->getUsedCount(),
            'is_listed' => $e->getIsListed(),
            'start_at' => $e->getStartAt(),
            'end_at' => $e->getEndAt(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
