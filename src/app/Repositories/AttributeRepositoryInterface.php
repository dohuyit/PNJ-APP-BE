<?php

namespace App\Repositories;

use App\Models\Attribute;
use Illuminate\Support\Collection;

interface AttributeRepositoryInterface
{
    public function getByConditions(array $conditions): ?Attribute;
    public function create(array $data): ?Attribute;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getAttributeList(array $filter = []): Collection;
    public function getMultiByCodes(array $codes): Collection;
}
