<?php

namespace App\Transformer;

use App\Models\NotificationTemplate;
use Illuminate\Support\Collection;

class NotificationTemplateRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'channel' => $it['channel'] ?? null,
                'subject' => $it['subject'] ?? null,
                'body' => $it['body'] ?? null,
                'zns_template_id' => $it['zns_template_id'] ?? null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function getFilterList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'subject' => $it['subject'] ?? null,
                'channel' => $it['channel'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(NotificationTemplate $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'code' => $e->getCode(),
            'channel' => $e->getChannel(),
            'subject' => $e->getSubject(),
            'body' => $e->getBody(),
            'zns_template_id' => $e->getZnsTemplateId(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
