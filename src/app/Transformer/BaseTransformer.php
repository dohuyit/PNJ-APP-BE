<?php

namespace App\Transformer;

use MongoDB\BSON\ObjectId;

class BaseTransformer
{
    public static function normalizeId(?string $id): ?ObjectId
    {
        if (!$id) {
            return null;
        }

        return new ObjectId($id);
    }

    /** Chuẩn hoá data trước khi insert vào DB Chỉ lấy value là string, loại bỏ key */
    public static function normalizeListId(array $items): array
    {
        $result = [];
        if (!empty($items)) {
            $result = array_map(fn($v) => new ObjectId($v), array_values(array_filter($items, fn($value) => !!$value)));
        }

        return $result;
    }

    public static function convertIdToString(ObjectId|string|null $id): ?string
    {
        if (!$id) {
            return null;
        }
        return (string)$id;
    }

    public static function convertListObjectIdToString(array $listId): array
    {
        if (empty($listId)) {
            return [];
        }
        return array_map(fn($v) => (string)$v, $listId);
    }

    /** Chuẩn hoá SeoObject trước khi lưu: gộp với seo cũ, og.image_id → ObjectId */
    public static function normalizeSeo(array $seo, array $oldSeo = []): array
    {
        $result = array_replace_recursive($oldSeo, $seo);
        if (array_key_exists('og', $seo) && array_key_exists('image_id', (array) $seo['og'])) {
            $result['og']['image_id'] = self::normalizeId($seo['og']['image_id'] ? (string) $seo['og']['image_id'] : null);
        }
        return $result;
    }

    /** SeoObject trả ra API: ObjectId → string */
    public static function convertSeo(array $seo): array
    {
        if (isset($seo['og']['image_id'])) {
            $seo['og']['image_id'] = self::convertIdToString($seo['og']['image_id']);
        }
        return $seo;
    }
}
