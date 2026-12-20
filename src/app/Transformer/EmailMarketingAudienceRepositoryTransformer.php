<?php

namespace App\Transformer;

use App\Models\EmailMarketingAudience;
use Illuminate\Support\Collection;

class EmailMarketingAudienceRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'criteria' => (array) ($it['criteria'] ?? []),
                'estimated_count' => (int) ($it['estimated_count'] ?? 0),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(EmailMarketingAudience $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'name' => $e->getName(),
            'criteria' => $e->getCriteria(),
            'estimated_count' => $e->getEstimatedCount(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
