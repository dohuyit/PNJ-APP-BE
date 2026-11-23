<?php

namespace App\Repositories;

use App\Models\ReturnRequest;
use Illuminate\Support\Collection;

interface ReturnRequestRepositoryInterface
{
    public function getByConditions(array $conditions): ?ReturnRequest;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getReturnRequestList(int $page, int $limit, array $filter = []): Collection;
    public function getReturnRequestTotal(array $filter = []): int;
}
