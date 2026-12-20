<?php

namespace App\Transformer;

use App\Models\Consent;
use Illuminate\Support\Collection;

class ConsentRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'customer_id' => BaseTransformer::convertIdToString($it['customer_id'] ?? null),
                'phone' => $it['phone'] ?? null,
                'type' => $it['type'] ?? null,
                'granted' => (bool) ($it['granted'] ?? false),
                'policy_version' => $it['policy_version'] ?? null,
                'source' => $it['source'] ?? null,
                'order_id' => BaseTransformer::convertIdToString($it['order_id'] ?? null),
                'ip' => $it['ip'] ?? null,
                'user_agent' => $it['user_agent'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Consent $c): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($c->getId()),
            'customer_id' => BaseTransformer::convertIdToString($c->getCustomerId()),
            'phone' => $c->getPhone(),
            'type' => $c->getType(),
            'granted' => $c->getGranted(),
            'policy_version' => $c->getPolicyVersion(),
            'source' => $c->getSource(),
            'order_id' => BaseTransformer::convertIdToString($c->getOrderId()),
            'ip' => $c->getIp(),
            'user_agent' => $c->getUserAgent(),
            'created_at' => $c->getCreatedAt(),
        ];
    }
}
