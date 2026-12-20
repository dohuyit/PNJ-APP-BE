<?php

namespace App\Transformer;

use App\Models\Brand;
use Illuminate\Support\Collection;

class BrandRepositoryTransformer
{
    public static function getFilter(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'slug' => $it['slug'] ?? null,
                'group' => $it['group'] ?? null,
            ];
        }
        return $result;
    }

    public static function getBrandList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $logo = $item['logo'] ?? null;
            $cover = $item['cover'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'name' => $item['name'] ?? null,
                'slug' => $item['slug'] ?? null,
                'group' => $item['group'] ?? null,
                'group_label' => Brand::getAllGroup()[$item['group'] ?? ''] ?? null,
                'origin' => $item['origin'] ?? null,
                'origin_label' => Brand::getAllOrigin()[$item['origin'] ?? ''] ?? null,
                'is_new_badge' => (bool) ($item['is_new_badge'] ?? false),
                'is_featured' => (bool) ($item['is_featured'] ?? false),
                'sort' => (int) ($item['sort'] ?? 0),
                'status' => $item['status'] ?? null,
                'status_label' => Brand::getAllStatus()[$item['status'] ?? ''] ?? null,
                'logo' => FileRepositoryTransformer::convertRaw($logo),
                'cover' => FileRepositoryTransformer::convertRaw($cover),
                'product_count' => (int) ($item['product_count'] ?? 0),
                'created_at' => $item['created_at'] ?? null,
                'updated_at' => $item['updated_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Brand $brand): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($brand->getId()),
            'name' => $brand->getName(),
            'slug' => $brand->getSlug(),
            'description' => $brand->getDescription(),
            'group' => $brand->getGroup(),
            'origin' => $brand->getOrigin(),
            'is_new_badge' => $brand->getIsNewBadge(),
            'is_featured' => $brand->getIsFeatured(),
            'sort' => $brand->getSort(),
            'status' => $brand->getStatus(),
            'logo_file_id' => BaseTransformer::convertIdToString($brand->getLogoFileId()),
            'cover_file_id' => BaseTransformer::convertIdToString($brand->getCoverFileId()),
            'seo' => BaseTransformer::convertSeo($brand->getSeo()),
            'created_at' => $brand->getCreatedAt(),
            'updated_at' => $brand->getUpdatedAt(),
        ];
    }
}
