<?php

namespace App\Transformer;

use App\Models\EcardTemplate;
use Illuminate\Support\Collection;

class EcardTemplateRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'category_id' => BaseTransformer::convertIdToString($it['category_id'] ?? null),
                'name' => $it['name'] ?? null,
                'image_file_id' => BaseTransformer::convertIdToString($it['image_file_id'] ?? null),
                'default_message' => $it['default_message'] ?? null,
                'sms_template' => $it['sms_template'] ?? null,
                'sort' => (int) ($it['sort'] ?? 0),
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
                'name' => $it['name'] ?? null,
                'category_id' => BaseTransformer::convertIdToString($it['category_id'] ?? null),
            ];
        }
        return $result;
    }

    public static function convertDetail(EcardTemplate $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'category_id' => BaseTransformer::convertIdToString($e->getCategoryId()),
            'name' => $e->getName(),
            'image_file_id' => BaseTransformer::convertIdToString($e->getImageFileId()),
            'default_message' => $e->getDefaultMessage(),
            'sms_template' => $e->getSmsTemplate(),
            'sort' => $e->getSort(),
            'status' => $e->getStatus(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
