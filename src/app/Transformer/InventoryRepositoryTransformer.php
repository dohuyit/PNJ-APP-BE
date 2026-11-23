<?php

namespace App\Transformer;

use Illuminate\Support\Collection;

class InventoryRepositoryTransformer
{
    public static function getInventoryList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $product = $it['product'] ?? null;
            $store = $it['store'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'sku' => $it['sku'] ?? null,
                'product' => $product ? [
                    'id' => BaseTransformer::convertIdToString($product['_id'] ?? null),
                    'name' => $product['name'] ?? null,
                    'code' => $product['code'] ?? null,
                ] : null,
                'store' => $store ? [
                    'id' => BaseTransformer::convertIdToString($store['_id'] ?? null),
                    'name' => $store['name'] ?? null,
                    'code' => $store['code'] ?? null,
                ] : null,
                'province_code' => $it['province_code'] ?? null,
                'qty_on_hand' => (int) ($it['qty_on_hand'] ?? 0),
                'qty_reserved' => (int) ($it['qty_reserved'] ?? 0),
                'available' => (int) ($it['available'] ?? 0),
                'synced_from' => $it['synced_from'] ?? null,
                'updated_at' => $it['updated_at'] ?? null,
            ];
        }
        return $result;
    }
}
