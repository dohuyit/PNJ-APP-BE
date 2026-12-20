<?php

namespace App\Transformer;

use App\Models\Region;
use Illuminate\Support\Collection;

class RegionRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'name' => $it['name'] ?? null,
                'province_codes' => (array) ($it['province_codes'] ?? []),
                'banner_file_id' => BaseTransformer::convertIdToString($it['banner_file_id'] ?? null),
                'sort' => (int) ($it['sort'] ?? 0),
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
                'code' => $it['code'] ?? null,
                'name' => $it['name'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Region $r): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($r->getId()),
            'code' => $r->getCode(),
            'name' => $r->getName(),
            'province_codes' => $r->getProvinceCodes(),
            'banner_file_id' => BaseTransformer::convertIdToString($r->getBannerFileId()),
            'sort' => $r->getSort(),
            'created_at' => $r->getCreatedAt(),
            'updated_at' => $r->getUpdatedAt(),
        ];
    }
}
