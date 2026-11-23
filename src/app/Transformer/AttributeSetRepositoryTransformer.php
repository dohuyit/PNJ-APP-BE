<?php

namespace App\Transformer;

use App\Models\AttributeSet;
use Illuminate\Support\Collection;

class AttributeSetRepositoryTransformer
{
    public static function getAttributeSetList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'name' => $item['name'] ?? null,
                'attribute_count' => (int) ($item['attribute_count'] ?? 0),
                'sort' => (int) ($item['sort'] ?? 0),
                'created_at' => $item['created_at'] ?? null,
                'updated_at' => $item['updated_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(AttributeSet $a): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($a->getId()),
            'name' => $a->getName(),
            'attributes' => $a->getAttributes(),
            'sort' => $a->getSort(),
            'created_at' => $a->getCreatedAt(),
            'updated_at' => $a->getUpdatedAt(),
        ];
    }
}
