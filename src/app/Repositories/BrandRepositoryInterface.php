<?php

namespace App\Repositories;

use App\Models\Brand;
use Illuminate\Support\Collection;

interface BrandRepositoryInterface
{
    public function getByConditions(array $conditions): ?Brand;
    public function create(array $data): ?Brand;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function countByConditions(array $conditions): int;
    public function getBrandList(int $page, int $limit, array $filter = []): Collection;
    public function getBrandFilter(array $filter = []): Collection;
    public function getBrandTotal(array $filter = []): int;
    public function getBrandDetailJoined(\MongoDB\BSON\ObjectId $id): ?array;
}
