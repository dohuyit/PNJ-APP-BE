<?php

namespace App\Transformer;

use App\Models\ProductCollection;
use Illuminate\Support\Collection;

class CollectionRepositoryTransformer
{
    public static function getFilter(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'slug' => $it['slug'] ?? null,
                'brand_id' => BaseTransformer::convertIdToString($it['brand_id'] ?? null),
            ];
        }
        return $result;
    }

    public static function getCollectionList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $brand = $item['brand'] ?? null;
            $cover = $item['cover'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'name' => $item['name'] ?? null,
                'slug' => $item['slug'] ?? null,
                'description' => $item['description'] ?? null,
                'launch_date' => $item['launch_date'] ?? null,
                'is_wedding' => (bool) ($item['is_wedding'] ?? false),
                'is_new_badge' => (bool) ($item['is_new_badge'] ?? false),
                'sort' => (int) ($item['sort'] ?? 0),
                'status' => $item['status'] ?? null,
                'status_label' => ProductCollection::getAllStatus()[$item['status'] ?? ''] ?? null,
                'brand' => $brand ? [
                    'id' => BaseTransformer::convertIdToString($brand['_id'] ?? null),
                    'name' => $brand['name'] ?? null,
                    'slug' => $brand['slug'] ?? null,
                ] : null,
                'cover' => FileRepositoryTransformer::convertRaw($cover),
                'product_count' => (int) ($item['product_count'] ?? 0),
                'created_at' => $item['created_at'] ?? null,
                'updated_at' => $item['updated_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(ProductCollection $c): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($c->getId()),
            'name' => $c->getName(),
            'slug' => $c->getSlug(),
            'brand_id' => BaseTransformer::convertIdToString($c->getBrandId()),
            'description' => $c->getDescription(),
            'cover_file_id' => BaseTransformer::convertIdToString($c->getCoverFileId()),
            'banner_file_ids' => BaseTransformer::convertListObjectIdToString($c->getBannerFileIds()),
            'launch_date' => $c->getLaunchDate(),
            'is_wedding' => $c->getIsWedding(),
            'is_new_badge' => $c->getIsNewBadge(),
            'sort' => $c->getSort(),
            'status' => $c->getStatus(),
            'seo' => BaseTransformer::convertSeo($c->getSeo()),
            'created_at' => $c->getCreatedAt(),
            'updated_at' => $c->getUpdatedAt(),
        ];
    }
}
