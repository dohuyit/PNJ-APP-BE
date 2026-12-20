<?php

namespace App\Transformer;

use Illuminate\Support\Collection;

class MediaRepositoryTransformer
{
    public static function getMediaList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $it = (array) $it;
            $signed = FileRepositoryTransformer::convertRaw($it);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'original_name' => $it['original_name'] ?? null,
                'folder' => $it['folder'] ?? null,
                'kind' => $it['kind'] ?? null,
                'url' => $signed['src'] ?? null,
                'thumbnail_url' => $signed['src'] ?? null,
                'width' => $it['width'] ?? null,
                'height' => $it['height'] ?? null,
                'size_bytes' => (int) ($it['size_bytes'] ?? 0),
                'mime_type' => $it['mime_type'] ?? null,
                'tags' => $it['tags'] ?? [],
                'created_at' => $it['created_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function getFolderList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $it = (array) $it;
            $result[] = [
                'folder' => $it['_id'] ?? null,
                'file_count' => (int) ($it['file_count'] ?? 0),
            ];
        }
        return $result;
    }
}
