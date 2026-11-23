<?php

namespace App\Repositories;

use App\Models\Inventory;
use Illuminate\Support\Collection;

interface InventoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?Inventory;
    public function create(array $data): ?Inventory;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getInventoryList(int $page, int $limit, array $filter = []): Collection;
    public function getInventoryTotal(array $filter = []): int;
}
