<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function getByConditions(array $conditions): ?Product;
    public function create(array $data): ?Product;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function countByConditions(array $conditions): int;
    public function getProductList(int $page, int $limit, array $filter = []): Collection;
    public function getProductTotal(array $filter = []): int;
    public function getProductStatusCount(array $filter = []): array;
    public function getProductDetailByIdOrSlug(string $idOrSlug): ?array;
    public function getRelatedProducts(string $categoryId, string $excludeId, int $limit = 8): Collection;
    public function getFeaturedByFlag(string $flag, int $limit = 12): Collection;
    public function getPublicList(int $page, int $limit, array $filter = []): Collection;
    public function getPublicTotal(array $filter = []): int;
}
