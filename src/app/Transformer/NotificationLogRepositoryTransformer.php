<?php

namespace App\Transformer;

use App\Models\NotificationLog;
use Illuminate\Support\Collection;

class NotificationLogRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'template_code' => $it['template_code'] ?? null,
                'channel' => $it['channel'] ?? null,
                'recipient' => $it['recipient'] ?? null,
                'payload' => $it['payload'] ?? [],
                'provider_message_id' => $it['provider_message_id'] ?? null,
                'status' => $it['status'] ?? null,
                'error' => $it['error'] ?? null,
                'related' => $it['related'] ?? [],
                'sent_at' => isset($it['sent_at']) ? (int) $it['sent_at'] : null,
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
                'template_code' => $it['template_code'] ?? null,
                'channel' => $it['channel'] ?? null,
                'recipient' => $it['recipient'] ?? null,
                'status' => $it['status'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(NotificationLog $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'template_code' => $e->getTemplateCode(),
            'channel' => $e->getChannel(),
            'recipient' => $e->getRecipient(),
            'payload' => $e->getPayload(),
            'provider_message_id' => $e->getProviderMessageId(),
            'status' => $e->getStatus(),
            'error' => $e->getError(),
            'related' => $e->getRelated(),
            'sent_at' => $e->getSentAt(),
        ];
    }
}
