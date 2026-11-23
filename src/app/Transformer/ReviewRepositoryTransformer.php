<?php

namespace App\Transformer;

use App\Models\Review;
use Illuminate\Support\Collection;

class ReviewRepositoryTransformer
{
    public static function getReviewList(Collection $items): array
    {
        $result = [];
        $statuses = Review::getAllStatus();
        foreach ($items as $it) {
            $product = $it['product'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'author_name' => $it['author_name'] ?? null,
                'author_phone_masked' => $it['author_phone_masked'] ?? null,
                'rating' => (int) ($it['rating'] ?? 0),
                'content' => $it['content'] ?? null,
                'media' => $it['media'] ?? [],
                'has_media' => (bool) ($it['has_media'] ?? false),
                'status' => $it['status'] ?? null,
                'status_label' => $statuses[$it['status'] ?? ''] ?? null,
                'reply' => $it['reply'] ?? null,
                'helpful_count' => (int) ($it['helpful_count'] ?? 0),
                'product' => $product ? [
                    'id' => BaseTransformer::convertIdToString($product['_id'] ?? null),
                    'name' => $product['name'] ?? null,
                    'code' => $product['code'] ?? null,
                ] : null,
                'created_at' => $it['created_at'] ?? null,
            ];
        }
        return $result;
    }
}
