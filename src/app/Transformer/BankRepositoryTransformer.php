<?php

namespace App\Transformer;

use App\Models\Bank;
use Illuminate\Support\Collection;

class BankRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'name' => $it['name'] ?? null,
                'short_name' => $it['short_name'] ?? null,
                'logo_file_id' => BaseTransformer::convertIdToString($it['logo_file_id'] ?? null),
                'supports_installment' => (bool) ($it['supports_installment'] ?? false),
                'sort' => (int) ($it['sort'] ?? 0),
                'status' => $it['status'] ?? null,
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
                'short_name' => $it['short_name'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Bank $b): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($b->getId()),
            'code' => $b->getCode(),
            'name' => $b->getName(),
            'short_name' => $b->getShortName(),
            'logo_file_id' => BaseTransformer::convertIdToString($b->getLogoFileId()),
            'supports_installment' => $b->getSupportsInstallment(),
            'sort' => $b->getSort(),
            'status' => $b->getStatus(),
            'created_at' => $b->getCreatedAt(),
            'updated_at' => $b->getUpdatedAt(),
        ];
    }
}
