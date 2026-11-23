<?php

namespace App\Repositories;

use App\Models\Page;
use Illuminate\Support\Collection;

interface PageRepositoryInterface
{
    public function getByConditions(array $conditions): ?Page;
    public function create(array $data): ?Page;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getPageList(array $filter = []): Collection;
}
