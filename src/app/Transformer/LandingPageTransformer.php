<?php

namespace App\Transformer;

use Illuminate\Support\Collection;

/**
 * Transformer cho các trang landing tổng hợp (/page/home, /page/about, /page/contact).
 * Nhận raw collection từ Service (đã gọi repo + merge), trả array sẵn sàng gửi FE.
 */
class LandingPageTransformer
{
    public static function toHeroBannerList(Collection $items): array
    {
        $result = [];
        foreach ($items as $b) {
            $imgD = FileRepositoryTransformer::convertRaw($b['image_desktop'] ?? null);
            $imgM = FileRepositoryTransformer::convertRaw($b['image_mobile'] ?? null);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($b['_id'] ?? null),
                'title' => $b['title'] ?? null,
                'link_url' => $b['link_url'] ?? null,
                'image_desktop_url' => $imgD['src'] ?? null,
                'image_mobile_url' => $imgM['src'] ?? null,
            ];
        }
        return $result;
    }

    public static function toSubBannerList(Collection $items): array
    {
        $result = [];
        foreach ($items as $b) {
            $imgD = FileRepositoryTransformer::convertRaw($b['image_desktop'] ?? null);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($b['_id'] ?? null),
                'title' => $b['title'] ?? null,
                'link_url' => $b['link_url'] ?? null,
                'image_url' => $imgD['src'] ?? null,
            ];
        }
        return $result;
    }

    public static function toMegaMenuCategoryList(Collection $items): array
    {
        $result = [];
        foreach ($items as $c) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($c['_id'] ?? null),
                'name' => $c['name'] ?? null,
                'slug' => $c['slug'] ?? null,
                'type' => $c['type'] ?? null,
                'audiences' => $c['audiences'] ?? [],
            ];
        }
        return $result;
    }

    public static function toFeaturedCollectionList(Collection $items): array
    {
        $result = [];
        foreach ($items as $c) {
            $cover = FileRepositoryTransformer::convertRaw($c['cover'] ?? null);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($c['_id'] ?? null),
                'name' => $c['name'] ?? null,
                'slug' => $c['slug'] ?? null,
                'cover_url' => $cover['src'] ?? null,
                'is_wedding' => (bool) ($c['is_wedding'] ?? false),
                'product_count' => (int) ($c['product_count'] ?? 0),
            ];
        }
        return $result;
    }

    public static function toFeaturedBrandList(Collection $items): array
    {
        $result = [];
        foreach ($items as $b) {
            $logo = FileRepositoryTransformer::convertRaw($b['logo'] ?? null);
            $showcase = FileRepositoryTransformer::convertRaw($b['showcase_image'] ?? null);
            $coverUrls = [];
            foreach ((array) ($b['covers'] ?? []) as $c) {
                $t = FileRepositoryTransformer::convertRaw($c);
                if (!empty($t['src'])) { $coverUrls[] = $t['src']; }
            }
            $result[] = [
                'id' => BaseTransformer::convertIdToString($b['_id'] ?? null),
                'name' => $b['name'] ?? null,
                'slug' => $b['slug'] ?? null,
                'logo_url' => $logo['src'] ?? null,
                'showcase_image_url' => $showcase['src'] ?? null,
                'cover_urls' => $coverUrls,
            ];
        }
        return $result;
    }

    public static function toGoldPriceQuickList(Collection $items): array
    {
        $result = [];
        foreach ($items as $g) {
            $result[] = [
                'gold_type_code' => $g['_id'] ?? null,
                'buy' => (int) ($g['buy'] ?? 0),
                'sell' => (int) ($g['sell'] ?? 0),
                'unit' => $g['unit'] ?? 'chi',
                'ts' => $g['ts'] ?? null,
            ];
        }
        return $result;
    }

    public static function toHomepagePromotionList(Collection $items): array
    {
        $result = [];
        foreach ($items as $p) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($p['_id'] ?? null),
                'name' => $p['name'] ?? null,
                'code' => $p['code'] ?? null,
                'badge' => $p['badge'] ?? [],
                'end_at' => $p['end_at'] ?? null,
            ];
        }
        return $result;
    }

    /** Jewelry line kèm products[] card. $jewelryLines[i].products là Collection product cards. */
    public static function toJewelryLineWithProductList(array $jewelryLines): array
    {
        $result = [];
        foreach ($jewelryLines as $row) {
            $line = $row['line'];
            $banner = FileRepositoryTransformer::convertRaw($line['banner'] ?? null);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($line['_id'] ?? null),
                'name' => $line['name'] ?? null,
                'slug' => $line['slug'] ?? null,
                'short_description' => $line['short_description'] ?? null,
                'banner_url' => $banner['src'] ?? null,
                'products' => ProductRepositoryTransformer::getProductList($row['products']),
            ];
        }
        return $result;
    }

    public static function toStoreTeaserList(Collection $items, int $limit = 10): array
    {
        $result = [];
        foreach ($items->take($limit) as $s) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($s['_id'] ?? null),
                'name' => $s['name'] ?? null,
                'address' => $s['address'] ?? null,
                'phone' => $s['phone'] ?? null,
                'province_code' => $s['province_code'] ?? null,
            ];
        }
        return $result;
    }

    public static function toFaqGroupList(Collection $groups): array
    {
        $result = [];
        foreach ($groups as $g) {
            $result[] = [
                'group' => $g['_id'] ?? null,
                'items' => $g['items'] ?? [],
            ];
        }
        return $result;
    }
}
