<?php

namespace App\Repositories;

use App\Models\File;
use Illuminate\Support\Collection;

interface FileRepositoryInterface
{
    public function getByConditions(array $conditions): ?File;

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection;

    public function create(array $data): ?File;


    public function updateByConditions(array $conditions, array $dataUpdate): int;

    public function deleteByConditions(array $conditions): int;

    public function countByConditions(array $conditions): int;

    public function getMultiByListId(array $ids, array $column = ['*']): Collection;
}
