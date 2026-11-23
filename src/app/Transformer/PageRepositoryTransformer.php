<?php

namespace App\Transformer;

use App\Models\Page;
use Illuminate\Support\Collection;

class PageRepositoryTransformer
{
    public static function getPageList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'slug' => $it['slug'] ?? null,
                'title' => $it['title'] ?? null,
                'type' => $it['type'] ?? null,
                'sort' => (int) ($it['sort'] ?? 0),
                'status' => $it['status'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Page $p): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($p->getId()),
            'slug' => $p->getSlug(),
            'title' => $p->getTitle(),
            'type' => $p->getType(),
            'content_html' => $p->getContentHtml(),
            'attachment_file_ids' => BaseTransformer::convertListObjectIdToString($p->getAttachmentFileIds()),
            'seo' => BaseTransformer::convertSeo($p->getSeo()),
            'sort' => (int) ($p->sort ?? 0),
            'status' => $p->status ?? null,
        ];
    }
}
