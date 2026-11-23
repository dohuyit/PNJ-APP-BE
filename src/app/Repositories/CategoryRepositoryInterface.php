<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Support\Collection;

interface CategoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?Category;
    public function create(array $data): ?Category;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function countByConditions(array $conditions): int;
    public function getCategoryList(array $filter = []): Collection;
    public function getCategoryTree(array $filter = []): Collection;
}
