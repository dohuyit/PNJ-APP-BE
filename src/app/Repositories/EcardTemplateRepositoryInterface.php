<?php

namespace App\Repositories;

use App\Models\EcardTemplate;
use Illuminate\Support\Collection;

interface EcardTemplateRepositoryInterface
{
    public function getByConditions(array $conditions): ?EcardTemplate;
    public function create(array $data): ?EcardTemplate;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getEcardTemplateList(array $filter = []): Collection;
    public function getEcardTemplateFilter(array $filter = []): Collection;
}
