<?php

namespace App\Transformer;

use App\Models\Category;
use Illuminate\Support\Collection;

/**
 * Transformer cho các response landing catalog (mega menu, category product list, product detail, search).
 */
class LandingCatalogTransformer
{
    public static function toMegaMenuBrandList(Collection $items): array
    {
        $result = [];
        foreach ($items as $b) {
            $logo = FileRepositoryTransformer::convertRaw($b['logo'] ?? null);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($b['_id'] ?? null),
                'name' => $b['name'] ?? null,
                'slug' => $b['slug'] ?? null,
                'logo_url' => $logo['src'] ?? null,
            ];
        }
        return $result;
    }

    public static function toMegaMenuWeddingCollectionList(Collection $items): array
    {
        $result = [];
        foreach ($items as $c) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($c['_id'] ?? null),
                'name' => $c['name'] ?? null,
                'slug' => $c['slug'] ?? null,
            ];
        }
        return $result;
    }

    public static function toCategoryInfoForLanding(?Category $c): ?array
    {
        if (!$c) {
            return null;
        }
        return [
            'id' => BaseTransformer::convertIdToString($c->getId()),
            'name' => $c->getName(),
            'slug' => $c->getSlug(),
            'description' => $c->getDescription(),
            'banner_file_ids' => BaseTransformer::convertListObjectIdToString($c->getBannerFileIds()),
            'default_sort' => $c->getDefaultSort(),
            'filter_codes' => $c->getFilterCodes(),
            'seo' => BaseTransformer::convertSeo($c->getSeo()),
        ];
    }

    /** Filter chip mặc định — static khung, chưa query từ attributes. */
    public static function getDefaultFiltersAvailable(): array
    {
        return [
            'audiences' => ['female', 'male', 'kids', 'unisex'],
            'materials' => ['gold', 'silver', 'platinum', 'diamond'],
            'price_ranges' => [
                ['min' => 0, 'max' => 5000000, 'label' => 'Dưới 5 triệu'],
                ['min' => 5000000, 'max' => 10000000, 'label' => '5 - 10 triệu'],
                ['min' => 10000000, 'max' => 30000000, 'label' => '10 - 30 triệu'],
                ['min' => 30000000, 'max' => 0, 'label' => 'Trên 30 triệu'],
            ],
        ];
    }

    /** Breadcrumb từ ancestors của category_full + category + product. */
    public static function buildProductBreadcrumb(array $raw, array $product): array
    {
        $breadcrumb = [];
        $catFull = $raw['category_full'] ?? null;
        if ($catFull) {
            foreach ((array) ($catFull['ancestors'] ?? []) as $a) {
                $breadcrumb[] = ['name' => $a['name'] ?? null, 'slug' => $a['slug'] ?? null];
            }
            $breadcrumb[] = ['name' => $catFull['name'] ?? null, 'slug' => $catFull['slug'] ?? null];
        }
        $breadcrumb[] = ['name' => $product['name'] ?? null, 'slug' => $product['slug'] ?? null];
        return $breadcrumb;
    }

    /** Quick filter chip trên trang search — static. */
    public static function getSearchQuickFilters(): array
    {
        return ['Nhẫn', 'Dây chuyền', 'Lắc tay', 'Hoa tai', 'Mặt dây', 'Vòng'];
    }
}
