<?php

namespace App\Repositories;

use App\Models\SizeGuide;
use Illuminate\Support\Collection;

interface SizeGuideRepositoryInterface
{
    public function getByConditions(array $conditions): ?SizeGuide;
    public function create(array $data): ?SizeGuide;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getSizeGuideList(array $filter = []): Collection;
    public function countSizeGuideList(array $filter = []): int;
}
