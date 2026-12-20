<?php

namespace App\Repositories;

use App\Models\HomeSection;
use Illuminate\Support\Collection;

interface HomeSectionRepositoryInterface
{
    public function getByConditions(array $conditions): ?HomeSection;
    public function create(array $data): ?HomeSection;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getHomeSectionList(array $filter = []): Collection;
}
