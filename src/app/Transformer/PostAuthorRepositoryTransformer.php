<?php

namespace App\Transformer;

use App\Models\PostAuthor;
use Illuminate\Support\Collection;

class PostAuthorRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'slug' => $it['slug'] ?? null,
                'email' => $it['email'] ?? null,
                'avatar_file_id' => $it['avatar_file_id'] ?? null,
                'bio' => $it['bio'] ?? null,
                'role' => $it['role'] ?? null,
                'status' => $it['status'] ?? null,
                'social_links' => $it['social_links'] ?? [],
                'sort' => (int) ($it['sort'] ?? 0),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(PostAuthor $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'name' => $e->getName(),
            'slug' => $e->getSlug(),
            'email' => $e->getEmail(),
            'avatar_file_id' => $e->getAvatarFileId(),
            'bio' => $e->getBio(),
            'role' => $e->getRole(),
            'status' => $e->getStatus(),
            'social_links' => $e->getSocialLinks(),
            'sort' => $e->getSort(),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
