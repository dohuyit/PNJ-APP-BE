<?php

namespace App\Repositories;

use App\Models\ProductLine;
use Illuminate\Support\Collection;

interface ProductLineRepositoryInterface
{
    public function getByConditions(array $conditions): ?ProductLine;
    public function create(array $data): ?ProductLine;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getProductLineList(array $filter = []): Collection;
    public function getProductLineFilter(array $filter = []): Collection;
}
