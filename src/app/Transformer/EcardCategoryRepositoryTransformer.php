<?php

namespace App\Transformer;

use App\Models\EcardCategory;
use Illuminate\Support\Collection;

class EcardCategoryRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'name' => $it['name'] ?? null,
                'sort' => (int) ($it['sort'] ?? 0),
                'active_from' => isset($it['active_from']) ? (int) $it['active_from'] : null,
                'active_to' => isset($it['active_to']) ? (int) $it['active_to'] : null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(EcardCategory $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'code' => $e->getCode(),
            'name' => $e->getName(),
            'sort' => $e->getSort(),
            'active_from' => $e->getActiveFrom(),
            'active_to' => $e->getActiveTo(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
