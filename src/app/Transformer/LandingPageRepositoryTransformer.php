<?php

namespace App\Transformer;

use App\Models\LandingPage;
use Illuminate\Support\Collection;

class LandingPageRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'slug' => $it['slug'] ?? null,
                'title' => $it['title'] ?? null,
                'status' => $it['status'] ?? null,
                'start_at' => isset($it['start_at']) ? (int) $it['start_at'] : null,
                'end_at' => isset($it['end_at']) ? (int) $it['end_at'] : null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(LandingPage $p): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($p->getId()),
            'slug' => $p->getSlug(),
            'title' => $p->getTitle(),
            'blocks' => $p->getBlocks(),
            'product_query' => $p->getProductQuery(),
            'seo' => $p->getSeo(),
            'start_at' => $p->getStartAt(),
            'end_at' => $p->getEndAt(),
            'status' => $p->getStatus(),
            'created_at' => $p->getCreatedAt(),
            'updated_at' => $p->getUpdatedAt(),
        ];
    }
}
