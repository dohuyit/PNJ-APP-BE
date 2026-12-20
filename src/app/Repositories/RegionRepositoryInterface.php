<?php

namespace App\Repositories;

use App\Models\Region;
use Illuminate\Support\Collection;

interface RegionRepositoryInterface
{
    public function getByConditions(array $conditions): ?Region;
    public function create(array $data): ?Region;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getRegionList(array $filter = []): Collection;
    public function countRegionList(array $filter = []): int;
    public function getRegionFilter(array $filter = []): Collection;
}
