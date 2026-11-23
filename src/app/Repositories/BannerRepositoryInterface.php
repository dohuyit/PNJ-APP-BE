<?php

namespace App\Repositories;

use App\Models\Banner;
use Illuminate\Support\Collection;

interface BannerRepositoryInterface
{
    public function getByConditions(array $conditions): ?Banner;
    public function create(array $data): ?Banner;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getBannerList(array $filter = []): Collection;
    public function getActiveByPosition(string $position, int $nowTs): Collection;
}
