<?php

namespace App\Repositories;

use App\Models\Store;
use Illuminate\Support\Collection;

interface StoreRepositoryInterface
{
    public function getByConditions(array $conditions): ?Store;
    public function create(array $data): ?Store;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getStoreList(array $filter = []): Collection;
    public function getProvinceList(): Collection;
}
