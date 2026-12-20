<?php

namespace App\Transformer;

use App\Models\InstallmentPlan;
use Illuminate\Support\Collection;

class InstallmentPlanRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'provider' => $it['provider'] ?? null,
                'bank_code' => $it['bank_code'] ?? null,
                'months' => (array) ($it['months'] ?? []),
                'interest_rate' => $it['interest_rate'] ?? null,
                'fee_pct' => $it['fee_pct'] ?? null,
                'min_order_amount' => isset($it['min_order_amount']) ? (int) $it['min_order_amount'] : null,
                'applies_to' => (array) ($it['applies_to'] ?? []),
                'excluded_category_ids' => BaseTransformer::convertListObjectIdToString((array) ($it['excluded_category_ids'] ?? [])),
                'start_at' => isset($it['start_at']) ? (int) $it['start_at'] : null,
                'end_at' => isset($it['end_at']) ? (int) $it['end_at'] : null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(InstallmentPlan $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'provider' => $e->getProvider(),
            'bank_code' => $e->getBankCode(),
            'months' => $e->getMonths(),
            'interest_rate' => $e->getInterestRate(),
            'fee_pct' => $e->getFeePct(),
            'min_order_amount' => $e->getMinOrderAmount(),
            'applies_to' => $e->getAppliesTo(),
            'excluded_category_ids' => BaseTransformer::convertListObjectIdToString($e->getExcludedCategoryIds()),
            'start_at' => $e->getStartAt(),
            'end_at' => $e->getEndAt(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
