<?php

namespace App\Transformer;

use App\Models\EmailMarketingCampaign;
use Illuminate\Support\Collection;

class EmailMarketingCampaignRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'subject' => $it['subject'] ?? null,
                'preheader' => $it['preheader'] ?? null,
                'scheduled_at' => isset($it['scheduled_at']) ? (int) $it['scheduled_at'] : null,
                'status' => $it['status'] ?? null,
                'template_id' => BaseTransformer::convertIdToString($it['template_id'] ?? null),
                'audience_id' => BaseTransformer::convertIdToString($it['audience_id'] ?? null),
                'stats' => (array) ($it['stats'] ?? []),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(EmailMarketingCampaign $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'name' => $e->getName(),
            'subject' => $e->getSubject(),
            'preheader' => $e->getPreheader(),
            'scheduled_at' => $e->getScheduledAt(),
            'status' => $e->getStatus(),
            'template_id' => BaseTransformer::convertIdToString($e->getTemplateId()),
            'audience_id' => BaseTransformer::convertIdToString($e->getAudienceId()),
            'stats' => $e->getStats(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
