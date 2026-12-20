<?php

namespace App\Transformer;

use Illuminate\Support\Collection;

class LocationRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'name' => $it['name'] ?? null,
                'full_name' => $it['full_name'] ?? null,
                'level' => $it['level'] ?? null,
                'parent_code' => $it['parent_code'] ?? null,
                'shipping_zone' => $it['shipping_zone'] ?? null,
                'express_3h_available' => (bool) ($it['express_3h_available'] ?? false),
                'sort' => (int) ($it['sort'] ?? 0),
            ];
        }
        return $result;
    }
}
