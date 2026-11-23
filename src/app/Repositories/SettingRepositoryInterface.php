<?php

namespace App\Repositories;

use App\Models\Setting;
use Illuminate\Support\Collection;

interface SettingRepositoryInterface
{
    public function getByConditions(array $conditions): ?Setting;

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection;

    public function create(array $data): ?Setting;


    public function updateByConditions(array $conditions, array $dataUpdate): int;

    public function deleteByConditions(array $conditions): int;

    public function countByConditions(array $conditions): int;

    public function getMultiByListId(array $ids, array $column = ['*']): Collection;
}
