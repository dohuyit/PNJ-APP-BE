<?php

namespace App\Transformer;

use App\Models\PostCategory;
use Illuminate\Support\Collection;

class PostCategoryRepositoryTransformer
{
    public static function getPostCategoryList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'slug' => $it['slug'] ?? null,
                'parent_id' => BaseTransformer::convertIdToString($it['parent_id'] ?? null),
                'description' => $it['description'] ?? null,
                'sort' => (int) ($it['sort'] ?? 0),
                'post_count' => (int) ($it['post_count'] ?? 0),
            ];
        }
        return $result;
    }

    public static function convertDetail(PostCategory $c): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($c->getId()),
            'name' => $c->getName(),
            'slug' => $c->getSlug(),
            'parent_id' => BaseTransformer::convertIdToString($c->getParentId()),
            'description' => $c->getDescription(),
            'sort' => $c->getSort(),
            'seo' => BaseTransformer::convertSeo($c->getSeo()),
        ];
    }
}
