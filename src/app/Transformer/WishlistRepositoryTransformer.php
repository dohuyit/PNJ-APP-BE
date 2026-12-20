<?php

namespace App\Transformer;

use App\Models\Wishlist;
use Illuminate\Support\Collection;

class WishlistRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'customer_id' => BaseTransformer::convertIdToString($it['customer_id'] ?? null),
                'product_id' => BaseTransformer::convertIdToString($it['product_id'] ?? null),
                'variant_id' => BaseTransformer::convertIdToString($it['variant_id'] ?? null),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Wishlist $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'customer_id' => BaseTransformer::convertIdToString($e->getCustomerId()),
            'product_id' => BaseTransformer::convertIdToString($e->getProductId()),
            'variant_id' => BaseTransformer::convertIdToString($e->getVariantId()),
            'created_at' => $e->getCreatedAt(),
        ];
    }
}
