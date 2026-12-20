<?php

namespace App\Repositories;

use App\Models\Menu;
use Illuminate\Support\Collection;

interface MenuRepositoryInterface
{
    public function getByConditions(array $conditions): ?Menu;
    public function create(array $data): ?Menu;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getMenuList(array $filter = []): Collection;
}
