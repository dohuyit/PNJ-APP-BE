<?php

namespace App\Repositories;

use App\Models\Consent;
use Illuminate\Support\Collection;

interface ConsentRepositoryInterface
{
    public function getByConditions(array $conditions): ?Consent;
    public function create(array $data): ?Consent;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getConsentList(array $filter = []): Collection;
    public function getConsentFilter(array $filter = []): Collection;
}
