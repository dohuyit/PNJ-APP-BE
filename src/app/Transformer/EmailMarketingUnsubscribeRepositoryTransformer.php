<?php

namespace App\Transformer;

use App\Models\EmailMarketingUnsubscribe;
use Illuminate\Support\Collection;

class EmailMarketingUnsubscribeRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'email' => $it['email'] ?? null,
                'reason' => $it['reason'] ?? null,
                'unsubscribed_at' => isset($it['unsubscribed_at']) ? (int) $it['unsubscribed_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(EmailMarketingUnsubscribe $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'email' => $e->getEmail(),
            'reason' => $e->getReason(),
            'unsubscribed_at' => $e->getUnsubscribedAt(),
        ];
    }
}
