<?php

namespace App\Transformer;

use App\Models\LoyaltyTransaction;
use Illuminate\Support\Collection;

class LoyaltyTransactionRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'customer_id' => BaseTransformer::convertIdToString($it['customer_id'] ?? null),
                'type' => $it['type'] ?? null,
                'points' => (int) ($it['points'] ?? 0),
                'balance_after' => (int) ($it['balance_after'] ?? 0),
                'order_id' => BaseTransformer::convertIdToString($it['order_id'] ?? null),
                'reason' => $it['reason'] ?? null,
                'created_by' => BaseTransformer::convertIdToString($it['created_by'] ?? null),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(LoyaltyTransaction $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'customer_id' => BaseTransformer::convertIdToString($e->getCustomerId()),
            'type' => $e->getType(),
            'points' => $e->getPoints(),
            'balance_after' => $e->getBalanceAfter(),
            'order_id' => BaseTransformer::convertIdToString($e->getOrderId()),
            'reason' => $e->getReason(),
            'created_by' => BaseTransformer::convertIdToString($e->getCreatedBy()),
            'created_at' => $e->getCreatedAt(),
        ];
    }
}
