<?php

namespace App\Transformer;

use Illuminate\Support\Collection;

class StoreRepositoryTransformer
{
    public static function getStoreList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'code' => $item['code'] ?? null,
                'name' => $item['name'] ?? null,
                'type' => $item['type'] ?? null,
                'address' => $item['address'] ?? null,
                'province_code' => $item['province_code'] ?? null,
                'ward_code' => $item['ward_code'] ?? null,
                'region_code' => $item['region_code'] ?? null,
                'phone' => $item['phone'] ?? null,
                'email' => $item['email'] ?? null,
                'opening_hours' => $item['opening_hours'] ?? [],
                'services' => $item['services'] ?? [],
                'map_url' => $item['map_url'] ?? null,
                'accept_store_order' => (bool) ($item['accept_store_order'] ?? false),
                'location' => $item['location'] ?? null,
                'status' => $item['status'] ?? null,
                'sort' => (int) ($item['sort'] ?? 0),
                'created_at' => $item['created_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function getProvinceList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = [
                'code' => $item['_id'] ?? null,
                'name' => $item['name'] ?? null,
                'store_count' => (int) ($item['store_count'] ?? 0),
            ];
        }
        return $result;
    }
}
