<?php

namespace App\Transformer;

use App\Models\HomeSection;
use Illuminate\Support\Collection;

class HomeSectionRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'type' => $it['type'] ?? null,
                'title' => $it['title'] ?? null,
                'sort' => (int) ($it['sort'] ?? 0),
                'status' => $it['status'] ?? null,
                'config' => (array) ($it['config'] ?? []),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(HomeSection $s): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($s->getId()),
            'type' => $s->getType(),
            'title' => $s->getTitle(),
            'sort' => $s->getSort(),
            'status' => $s->getStatus(),
            'config' => $s->getConfig(),
            'created_at' => $s->getCreatedAt(),
            'updated_at' => $s->getUpdatedAt(),
        ];
    }
}
