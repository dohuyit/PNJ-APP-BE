<?php

namespace App\Transformer;

use App\Models\Product;
use Illuminate\Support\Collection;

class ProductRepositoryTransformer
{
    public static function getProductList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = self::toCard((array) $item);
        }
        return $result;
    }

    /** Card nhỏ (catalog grid, related, bestseller). */
    public static function toCard(array $item): array
    {
        $media = $item['primary_media'] ?? null;
        $brand = $item['brand_full'] ?? ($item['brand'] ?? null);
        return [
            'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
            'code' => $item['code'] ?? null,
            'display_code' => $item['display_code'] ?? null,
            'name' => $item['name'] ?? null,
            'slug' => $item['slug'] ?? null,
            'type' => $item['type'] ?? null,
            'status' => $item['status'] ?? null,
            'status_label' => Product::getAllStatus()[$item['status'] ?? ''] ?? null,
            'audiences' => $item['audiences'] ?? [],
            'price_min' => (int) ($item['price_min'] ?? 0),
            'price_max' => (int) ($item['price_max'] ?? 0),
            'pricing_mode' => $item['pricing_mode'] ?? null,
            'price_note' => $item['price_note'] ?? null,
            'card_note' => $item['card_note'] ?? null,
            'brand' => $brand ? [
                'id' => BaseTransformer::convertIdToString($brand['_id'] ?? null),
                'name' => $brand['name'] ?? null,
                'slug' => $brand['slug'] ?? null,
            ] : null,
            'category' => $item['category'] ?? null,
            'product_line' => $item['product_line'] ?? null,
            'primary_image' => $media ? ['id' => BaseTransformer::convertIdToString($media['_id'] ?? null), 'url' => $media['url'] ?? null] : null,
            'flags' => $item['flags'] ?? [],
            'promo_badges' => $item['promo_badges'] ?? [],
            'rating' => $item['rating'] ?? ['avg' => 0, 'count' => 0],
            'stats' => $item['stats'] ?? ['sold_count' => 0, 'view_count' => 0],
            'published_at' => $item['published_at'] ?? null,
            'created_at' => $item['created_at'] ?? null,
        ];
    }

    /** Detail đầy đủ cho landing /product/{slug}. $raw = getProductDetailByIdOrSlug(). */
    public static function toDetail(array $raw): array
    {
        $card = self::toCard($raw);
        $media = [];
        foreach ((array) ($raw['media'] ?? []) as $f) {
            $media[] = [
                'id' => BaseTransformer::convertIdToString($f['_id'] ?? null),
                'url' => $f['url'] ?? null,
                'kind' => $f['kind'] ?? 'image',
            ];
        }
        $sizeGuide = $raw['size_guide'] ?? null;
        $policy = $raw['after_sales_policy'] ?? null;
        return array_merge($card, [
            'short_description' => $raw['short_description'] ?? null,
            'description_html' => $raw['description_html'] ?? null,
            'specs_display' => $raw['specs_display'] ?? [],
            'attrs' => $raw['attrs'] ?? [],
            'variants' => $raw['variants'] ?? [],
            'variant_axis' => $raw['variant_axis'] ?? null,
            'media' => $media,
            'certificate' => $raw['certificate'] ?? null,
            'size_guide' => $sizeGuide ? [
                'id' => BaseTransformer::convertIdToString($sizeGuide['_id'] ?? null),
                'name' => $sizeGuide['name'] ?? null,
                'items' => $sizeGuide['items'] ?? [],
            ] : null,
            'after_sales_policy' => $policy ? [
                'id' => BaseTransformer::convertIdToString($policy['_id'] ?? null),
                'name' => $policy['name'] ?? null,
                'highlights' => $policy['highlights'] ?? [],
                'body_html' => $policy['body_html'] ?? null,
            ] : null,
            'faq_ids' => BaseTransformer::convertListObjectIdToString((array) ($raw['faq_ids'] ?? [])),
            'seo' => BaseTransformer::convertSeo((array) ($raw['seo'] ?? [])),
        ]);
    }
}
