<?php

namespace App\Transformer;

use App\Models\EmailMarketingTemplate;
use Illuminate\Support\Collection;

class EmailMarketingTemplateRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'subject' => $it['subject'] ?? null,
                'html' => $it['html'] ?? null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(EmailMarketingTemplate $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'name' => $e->getName(),
            'subject' => $e->getSubject(),
            'html' => $e->getHtml(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
