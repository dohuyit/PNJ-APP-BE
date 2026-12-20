<?php

namespace App\Transformer;

use App\Models\Document;
use Illuminate\Support\Collection;

class DocumentRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'title' => $it['title'] ?? null,
                'group' => $it['group'] ?? null,
                'year' => isset($it['year']) ? (int) $it['year'] : null,
                'file_id' => BaseTransformer::convertIdToString($it['file_id'] ?? null),
                'published_at' => isset($it['published_at']) ? (int) $it['published_at'] : null,
                'status' => $it['status'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function getFilter(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'title' => $it['title'] ?? null,
                'group' => $it['group'] ?? null,
                'year' => isset($it['year']) ? (int) $it['year'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Document $d): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($d->getId()),
            'title' => $d->getTitle(),
            'group' => $d->getGroup(),
            'year' => $d->getYear(),
            'file_id' => BaseTransformer::convertIdToString($d->getFileId()),
            'published_at' => $d->getPublishedAt(),
            'status' => $d->getStatus(),
            'created_at' => $d->getCreatedAt(),
            'updated_at' => $d->getUpdatedAt(),
        ];
    }
}
