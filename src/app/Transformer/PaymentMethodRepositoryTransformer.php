<?php

namespace App\Transformer;

use App\Models\PaymentMethod;
use Illuminate\Support\Collection;

class PaymentMethodRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'name' => $it['name'] ?? null,
                'description' => $it['description'] ?? null,
                'logo_file_id' => BaseTransformer::convertIdToString($it['logo_file_id'] ?? null),
                'gateway' => $it['gateway'] ?? null,
                'min_amount' => isset($it['min_amount']) ? (int) $it['min_amount'] : null,
                'max_amount' => isset($it['max_amount']) ? (int) $it['max_amount'] : null,
                'allowed_fulfillment' => (array) ($it['allowed_fulfillment'] ?? []),
                'notice_html' => $it['notice_html'] ?? null,
                'sort' => (int) ($it['sort'] ?? 0),
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(PaymentMethod $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'code' => $e->getCode(),
            'name' => $e->getName(),
            'description' => $e->getDescription(),
            'logo_file_id' => BaseTransformer::convertIdToString($e->getLogoFileId()),
            'gateway' => $e->getGateway(),
            'min_amount' => $e->getMinAmount(),
            'max_amount' => $e->getMaxAmount(),
            'allowed_fulfillment' => $e->getAllowedFulfillment(),
            'notice_html' => $e->getNoticeHtml(),
            'sort' => $e->getSort(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
