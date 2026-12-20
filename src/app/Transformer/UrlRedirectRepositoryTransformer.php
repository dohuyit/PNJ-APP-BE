<?php

namespace App\Transformer;

use App\Models\UrlRedirect;
use Illuminate\Support\Collection;

class UrlRedirectRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $isActive = (bool) ($it['is_active'] ?? false);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'from_path' => $it['from_path'] ?? null,
                'to_path' => $it['to_path'] ?? null,
                'code' => (int) ($it['code'] ?? 301),
                'hit_count' => (int) ($it['hit_count'] ?? 0),
                'is_active' => $isActive,
                'status' => $isActive ? 'active' : 'inactive',
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function getFilter(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'from_path' => $it['from_path'] ?? null,
                'to_path' => $it['to_path'] ?? null,
                'code' => (int) ($it['code'] ?? 301),
            ];
        }
        return $result;
    }

    public static function convertDetail(UrlRedirect $u): array
    {
        $isActive = $u->getIsActive();
        return [
            'id' => BaseTransformer::convertIdToString($u->getId()),
            'from_path' => $u->getFromPath(),
            'to_path' => $u->getToPath(),
            'code' => $u->getCode(),
            'hit_count' => $u->getHitCount(),
            'is_active' => $isActive,
            'status' => $isActive ? 'active' : 'inactive',
            'created_at' => $u->getCreatedAt(),
            'updated_at' => $u->getUpdatedAt(),
        ];
    }
}
