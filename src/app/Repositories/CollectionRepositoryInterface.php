<?php

namespace App\Repositories;

use App\Models\ProductCollection;
use Illuminate\Support\Collection;

interface CollectionRepositoryInterface
{
    public function getByConditions(array $conditions): ?ProductCollection;
    public function create(array $data): ?ProductCollection;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getCollectionList(int $page, int $limit, array $filter = []): Collection;
    public function getCollectionFilter(array $filter = []): Collection;
    public function getCollectionTotal(array $filter = []): int;
}
