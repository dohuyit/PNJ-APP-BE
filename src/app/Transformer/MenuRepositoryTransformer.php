<?php

namespace App\Transformer;

use App\Models\Menu;
use Illuminate\Support\Collection;

class MenuRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'location' => $it['location'] ?? null,
                'items' => $it['items'] ?? [],
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Menu $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'location' => $e->getLocation(),
            'items' => $e->getItems(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
