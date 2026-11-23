<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    public function getByConditions(array $conditions): ?User;

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection;

    public function create(array $data): ?User;


    public function updateByConditions(array $conditions, array $dataUpdate): int;

    public function deleteByConditions(array $conditions): int;

    public function countByConditions(array $conditions): int;

    public function getMultiByListId(array $ids, array $column = ['*']): Collection;

    public function getUserList(int $page, int $limit, array $filter = []): Collection;

    public function getUserTotal(array $filter = []): int;

    public function getUserStatusCount(array $filter = []): array;

    public function getActiveUsersByPermission(string $module, string $action, array $column = ['*']): Collection;
}
