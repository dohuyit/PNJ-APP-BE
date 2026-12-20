<?php

namespace App\Transformer;

use App\Models\ProductLine;
use Illuminate\Support\Collection;

class ProductLineRepositoryTransformer
{
    public static function getFilter(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'slug' => $it['slug'] ?? null,
            ];
        }
        return $result;
    }

    public static function getProductLineList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $banner = $item['banner'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'name' => $item['name'] ?? null,
                'slug' => $item['slug'] ?? null,
                'short_description' => $item['short_description'] ?? null,
                'is_featured_home' => (bool) ($item['is_featured_home'] ?? false),
                'sort' => (int) ($item['sort'] ?? 0),
                'status' => $item['status'] ?? null,
                'status_label' => ProductLine::getAllStatus()[$item['status'] ?? ''] ?? null,
                'banner' => FileRepositoryTransformer::convertRaw($banner),
                'product_count' => (int) ($item['product_count'] ?? 0),
                'created_at' => $item['created_at'] ?? null,
                'updated_at' => $item['updated_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(ProductLine $p): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($p->getId()),
            'name' => $p->getName(),
            'slug' => $p->getSlug(),
            'short_description' => $p->getShortDescription(),
            'banner_file_id' => BaseTransformer::convertIdToString($p->getBannerFileId()),
            'is_featured_home' => $p->getIsFeaturedHome(),
            'sort' => $p->getSort(),
            'status' => $p->getStatus(),
            'seo' => BaseTransformer::convertSeo($p->getSeo()),
            'created_at' => $p->getCreatedAt(),
            'updated_at' => $p->getUpdatedAt(),
        ];
    }
}
