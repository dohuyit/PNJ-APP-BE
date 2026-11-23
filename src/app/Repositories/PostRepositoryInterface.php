<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Support\Collection;

interface PostRepositoryInterface
{
    public function getByConditions(array $conditions): ?Post;
    public function create(array $data): ?Post;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function countByConditions(array $conditions): int;
    public function getPostList(int $page, int $limit, array $filter = []): Collection;
    public function getPostTotal(array $filter = []): int;
    public function getPostDetail(string $idOrSlug): ?array;
    public function getRelatedPosts(string $categoryId, string $excludeId, int $limit = 3): Collection;
    public function getFeaturedPosts(int $limit = 5): Collection;
}
