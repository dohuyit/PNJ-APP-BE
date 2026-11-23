<?php

namespace App\Transformer;

use App\Models\Category;
use Illuminate\Support\Collection;

class CategoryRepositoryTransformer
{
    public static function getCategoryList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = self::toArray((array) $item);
        }
        return $result;
    }

    public static function getCategoryTree(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = self::toTreeNode((array) $item);
        }
        return $result;
    }

    private static function toTreeNode(array $item): array
    {
        $node = self::toArray($item);
        $children = $item['children'] ?? [];
        $node['children'] = [];
        foreach ($children as $child) {
            $node['children'][] = self::toTreeNode((array) $child);
        }
        return $node;
    }

    private static function toArray(array $item): array
    {
        $icon = $item['icon'] ?? null;
        $thumb = $item['thumbnail'] ?? null;
        return [
            'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
            'name' => $item['name'] ?? null,
            'slug' => $item['slug'] ?? null,
            'parent_id' => BaseTransformer::convertIdToString($item['parent_id'] ?? null),
            'path' => $item['path'] ?? null,
            'type' => $item['type'] ?? null,
            'type_label' => Category::getAllType()[$item['type'] ?? ''] ?? null,
            'audiences' => $item['audiences'] ?? [],
            'description' => $item['description'] ?? null,
            'filter_codes' => $item['filter_codes'] ?? [],
            'default_sort' => $item['default_sort'] ?? null,
            'sort' => (int) ($item['sort'] ?? 0),
            'status' => $item['status'] ?? null,
            'is_featured' => (bool) ($item['is_featured'] ?? false),
            'icon' => $icon ? ['id' => BaseTransformer::convertIdToString($icon['_id'] ?? null), 'url' => $icon['url'] ?? null] : null,
            'thumbnail' => $thumb ? ['id' => BaseTransformer::convertIdToString($thumb['_id'] ?? null), 'url' => $thumb['url'] ?? null] : null,
            'product_count' => (int) ($item['product_count'] ?? 0),
            'created_at' => $item['created_at'] ?? null,
            'updated_at' => $item['updated_at'] ?? null,
        ];
    }

    public static function convertDetail(Category $c): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($c->getId()),
            'name' => $c->getName(),
            'slug' => $c->getSlug(),
            'parent_id' => BaseTransformer::convertIdToString($c->getParentId()),
            'ancestors' => $c->getAncestors(),
            'path' => $c->getPath(),
            'type' => $c->getType(),
            'audiences' => $c->getAudiences(),
            'description' => $c->getDescription(),
            'content_html' => $c->getContentHtml(),
            'attribute_set_id' => BaseTransformer::convertIdToString($c->getAttributeSetId()),
            'filter_codes' => $c->getFilterCodes(),
            'default_sort' => $c->getDefaultSort(),
            'size_guide_id' => BaseTransformer::convertIdToString($c->getSizeGuideId()),
            'sort' => $c->getSort(),
            'status' => $c->getStatus(),
            'is_featured' => $c->getIsFeatured(),
            'icon_file_id' => BaseTransformer::convertIdToString($c->getIconFileId()),
            'thumbnail_file_id' => BaseTransformer::convertIdToString($c->getThumbnailFileId()),
            'banner_file_ids' => BaseTransformer::convertListObjectIdToString($c->getBannerFileIds()),
            'seo' => BaseTransformer::convertSeo($c->getSeo()),
            'created_at' => $c->getCreatedAt(),
            'updated_at' => $c->getUpdatedAt(),
        ];
    }
}
