<?php

namespace App\Transformer;

use App\Models\Post;
use Illuminate\Support\Collection;

class PostRepositoryTransformer
{
    public static function getPostList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = self::toCard((array) $item);
        }
        return $result;
    }

    public static function toCard(array $item): array
    {
        $thumb = $item['thumbnail'] ?? null;
        $cat = $item['category'] ?? null;
        return [
            'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
            'title' => $item['title'] ?? null,
            'slug' => $item['slug'] ?? null,
            'excerpt' => $item['excerpt'] ?? null,
            'thumbnail' => $thumb ? ['id' => BaseTransformer::convertIdToString($thumb['_id'] ?? null), 'url' => $thumb['url'] ?? null] : null,
            'category' => $cat ? [
                'id' => BaseTransformer::convertIdToString($cat['_id'] ?? null),
                'name' => $cat['name'] ?? null,
                'slug' => $cat['slug'] ?? null,
            ] : null,
            'tags' => $item['tags'] ?? [],
            'is_featured' => (bool) ($item['is_featured'] ?? false),
            'view_count' => (int) ($item['view_count'] ?? 0),
            'published_at' => $item['published_at'] ?? null,
            'status' => $item['status'] ?? null,
            'status_label' => Post::getAllStatus()[$item['status'] ?? ''] ?? null,
            'created_at' => $item['created_at'] ?? null,
        ];
    }

    public static function toDetail(array $raw): array
    {
        $card = self::toCard($raw);
        $author = $raw['author'] ?? null;
        return array_merge($card, [
            'content_html' => $raw['content_html'] ?? null,
            'author' => $author ? [
                'id' => BaseTransformer::convertIdToString($author['_id'] ?? null),
                'name' => $author['name'] ?? null,
                'avatar_id' => BaseTransformer::convertIdToString($author['avatar_id'] ?? null),
            ] : null,
            'related_product_ids' => BaseTransformer::convertListObjectIdToString((array) ($raw['related_product_ids'] ?? [])),
            'seo' => BaseTransformer::convertSeo((array) ($raw['seo'] ?? [])),
        ]);
    }
}
