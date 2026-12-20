<?php

namespace App\Transformer;

use App\Models\SizeGuide;
use Illuminate\Support\Collection;

class SizeGuideRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'content_html' => $it['content_html'] ?? null,
                'image_file_ids' => BaseTransformer::convertListObjectIdToString((array) ($it['image_file_ids'] ?? [])),
                'size_table' => (array) ($it['size_table'] ?? []),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(SizeGuide $g): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($g->getId()),
            'name' => $g->getName(),
            'content_html' => $g->getContentHtml(),
            'image_file_ids' => BaseTransformer::convertListObjectIdToString($g->getImageFileIds()),
            'size_table' => $g->getSizeTable(),
            'created_at' => $g->getCreatedAt(),
            'updated_at' => $g->getUpdatedAt(),
        ];
    }
}
