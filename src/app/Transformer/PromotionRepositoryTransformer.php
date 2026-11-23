<?php

namespace App\Transformer;

use App\Models\Promotion;
use Illuminate\Support\Collection;

class PromotionRepositoryTransformer
{
    public static function getPromotionList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = self::toArray((array) $item);
        }
        return $result;
    }

    public static function convertDetail(Promotion $p): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($p->getId()),
            'name' => $p->name ?? null,
            'code' => $p->code ?? null,
            'description_html' => $p->description_html ?? null,
            'terms_url' => $p->terms_url ?? null,
            'type' => $p->type ?? null,
            'type_label' => Promotion::getAllType()[$p->type ?? ''] ?? null,
            'scope' => $p->scope ?? [],
            'conditions' => $p->conditions ?? [],
            'actions' => $p->actions ?? [],
            'badge' => $p->badge ?? [],
            'priority' => (int) ($p->priority ?? 0),
            'stackable' => (bool) ($p->stackable ?? false),
            'usage_limit' => $p->usage_limit !== null ? (int) $p->usage_limit : null,
            'used_count' => (int) ($p->used_count ?? 0),
            'start_at' => $p->start_at ?? null,
            'end_at' => $p->end_at ?? null,
            'status' => $p->status ?? null,
            'status_label' => Promotion::getAllStatus()[$p->status ?? ''] ?? null,
            'created_at' => $p->created_at ?? null,
            'updated_at' => $p->updated_at ?? null,
        ];
    }

    public static function toArray(array $item): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
            'name' => $item['name'] ?? null,
            'code' => $item['code'] ?? null,
            'type' => $item['type'] ?? null,
            'type_label' => Promotion::getAllType()[$item['type'] ?? ''] ?? null,
            'badge' => $item['badge'] ?? [],
            'priority' => (int) ($item['priority'] ?? 0),
            'stackable' => (bool) ($item['stackable'] ?? false),
            'usage_limit' => $item['usage_limit'] ?? null,
            'used_count' => (int) ($item['used_count'] ?? 0),
            'start_at' => $item['start_at'] ?? null,
            'end_at' => $item['end_at'] ?? null,
            'status' => $item['status'] ?? null,
            'status_label' => Promotion::getAllStatus()[$item['status'] ?? ''] ?? null,
            'created_at' => $item['created_at'] ?? null,
        ];
    }
}
