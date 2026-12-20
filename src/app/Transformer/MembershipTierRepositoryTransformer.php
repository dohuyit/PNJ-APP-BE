<?php

namespace App\Transformer;

use App\Models\MembershipTier;
use Illuminate\Support\Collection;

class MembershipTierRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'name' => $it['name'] ?? null,
                'min_spent' => isset($it['min_spent']) ? (int) $it['min_spent'] : null,
                'point_rate' => $it['point_rate'] ?? null,
                'benefits_html' => $it['benefits_html'] ?? null,
                'discount_pct' => $it['discount_pct'] ?? null,
                'card_file_id' => BaseTransformer::convertIdToString($it['card_file_id'] ?? null),
                'sort' => (int) ($it['sort'] ?? 0),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(MembershipTier $t): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($t->getId()),
            'code' => $t->getCode(),
            'name' => $t->getName(),
            'min_spent' => $t->getMinSpent(),
            'point_rate' => $t->getPointRate(),
            'benefits_html' => $t->getBenefitsHtml(),
            'discount_pct' => $t->getDiscountPct(),
            'card_file_id' => BaseTransformer::convertIdToString($t->getCardFileId()),
            'sort' => $t->getSort(),
            'created_at' => $t->getCreatedAt(),
            'updated_at' => $t->getUpdatedAt(),
        ];
    }
}
