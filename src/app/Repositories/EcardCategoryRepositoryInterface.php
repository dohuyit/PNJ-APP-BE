<?php

namespace App\Repositories;

use App\Models\EcardCategory;
use Illuminate\Support\Collection;

interface EcardCategoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?EcardCategory;
    public function create(array $data): ?EcardCategory;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getEcardCategoryList(array $filter = []): Collection;
}
