<?php

namespace App\Repositories;

use App\Models\AttributeSet;
use Illuminate\Support\Collection;

interface AttributeSetRepositoryInterface
{
    public function getByConditions(array $conditions): ?AttributeSet;
    public function create(array $data): ?AttributeSet;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getAttributeSetList(array $filter = []): Collection;
}
