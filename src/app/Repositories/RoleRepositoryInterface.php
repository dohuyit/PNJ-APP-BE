<?php

namespace App\Repositories;

use App\Models\Role;
use Illuminate\Support\Collection;

interface RoleRepositoryInterface
{
    public function getByConditions(array $conditions): ?Role;

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection;

    public function create(array $data): ?Role;


    public function updateByConditions(array $conditions, array $dataUpdate): int;

    public function deleteByConditions(array $conditions): int;

    public function countByConditions(array $conditions): int;

    public function getMultiByListId(array $ids, array $column = ['*']): Collection;

    public function getRoleList(array $filter = []): Collection;

    public function getRoleFilter(array $filter = []): Collection;
}
