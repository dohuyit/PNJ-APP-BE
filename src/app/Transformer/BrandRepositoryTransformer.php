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
            $showcase = $item['showcase_image'] ?? null;
            $covers = $item['covers'] ?? [];
            $coversOut = [];
            foreach ((array) $covers as $c) {
                $t = FileRepositoryTransformer::convertRaw($c);
                if ($t) { $coversOut[] = $t; }
            }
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
                'logo_url' => FileRepositoryTransformer::convertRaw($logo)['src'] ?? null,
                'showcase_image' => FileRepositoryTransformer::convertRaw($showcase),
                'showcase_image_url' => FileRepositoryTransformer::convertRaw($showcase)['src'] ?? null,
                'covers' => $coversOut,
                'cover_url' => $coversOut[0]['src'] ?? null,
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
            'showcase_image_file_id' => BaseTransformer::convertIdToString($brand->getShowcaseImageFileId()),
            'cover_file_ids' => array_map(fn($id) => BaseTransformer::convertIdToString($id), $brand->getCoverFileIds()),
            'seo' => BaseTransformer::convertSeo($brand->getSeo()),
            'created_at' => $brand->getCreatedAt(),
            'updated_at' => $brand->getUpdatedAt(),
        ];
    }

    public static function convertDetailJoined(array $item): array
    {
        $logo = FileRepositoryTransformer::convertRaw($item['logo'] ?? null);
        $showcase = FileRepositoryTransformer::convertRaw($item['showcase_image'] ?? null);
        $coversOut = [];
        foreach ((array) ($item['covers'] ?? []) as $c) {
            $t = FileRepositoryTransformer::convertRaw($c);
            if ($t) { $coversOut[] = $t; }
        }
        return [
            'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
            'name' => $item['name'] ?? null,
            'slug' => $item['slug'] ?? null,
            'description' => $item['description'] ?? null,
            'group' => $item['group'] ?? null,
            'group_label' => Brand::getAllGroup()[$item['group'] ?? ''] ?? null,
            'origin' => $item['origin'] ?? null,
            'origin_label' => Brand::getAllOrigin()[$item['origin'] ?? ''] ?? null,
            'is_new_badge' => (bool) ($item['is_new_badge'] ?? false),
            'is_featured' => (bool) ($item['is_featured'] ?? false),
            'sort' => (int) ($item['sort'] ?? 0),
            'status' => $item['status'] ?? null,
            'status_label' => Brand::getAllStatus()[$item['status'] ?? ''] ?? null,
            'logo_file_id' => BaseTransformer::convertIdToString($item['logo_file_id'] ?? null),
            'logo' => $logo,
            'logo_url' => $logo['src'] ?? null,
            'showcase_image_file_id' => BaseTransformer::convertIdToString($item['showcase_image_file_id'] ?? null),
            'showcase_image' => $showcase,
            'showcase_image_url' => $showcase['src'] ?? null,
            'cover_file_ids' => array_map(fn($id) => BaseTransformer::convertIdToString($id), (array) ($item['cover_file_ids'] ?? [])),
            'covers' => $coversOut,
            'cover_urls' => array_map(fn($c) => $c['src'] ?? null, $coversOut),
            'seo' => BaseTransformer::convertSeo((array) ($item['seo'] ?? [])),
            'created_at' => $item['created_at'] ?? null,
            'updated_at' => $item['updated_at'] ?? null,
        ];
    }
}
