<?php

namespace App\Transformer;

use App\Models\GiftCard;
use Illuminate\Support\Collection;

class GiftCardRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'product_id' => BaseTransformer::convertIdToString($it['product_id'] ?? null),
                'order_id' => BaseTransformer::convertIdToString($it['order_id'] ?? null),
                'face_value' => isset($it['face_value']) ? (int) $it['face_value'] : null,
                'balance' => isset($it['balance']) ? (int) $it['balance'] : null,
                'purchaser_customer_id' => BaseTransformer::convertIdToString($it['purchaser_customer_id'] ?? null),
                'recipient' => $it['recipient'] ?? [],
                'issued_at' => isset($it['issued_at']) ? (int) $it['issued_at'] : null,
                'expires_at' => isset($it['expires_at']) ? (int) $it['expires_at'] : null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(GiftCard $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'code' => $e->getCode(),
            'product_id' => BaseTransformer::convertIdToString($e->getProductId()),
            'order_id' => BaseTransformer::convertIdToString($e->getOrderId()),
            'face_value' => $e->getFaceValue(),
            'balance' => $e->getBalance(),
            'purchaser_customer_id' => BaseTransformer::convertIdToString($e->getPurchaserCustomerId()),
            'recipient' => $e->getRecipient(),
            'issued_at' => $e->getIssuedAt(),
            'expires_at' => $e->getExpiresAt(),
            'status' => $e->getStatus(),
            'redemptions' => $e->getRedemptions(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
