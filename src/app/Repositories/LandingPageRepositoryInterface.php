<?php

namespace App\Repositories;

use App\Models\LandingPage;
use Illuminate\Support\Collection;

interface LandingPageRepositoryInterface
{
    public function getByConditions(array $conditions): ?LandingPage;
    public function create(array $data): ?LandingPage;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getLandingPageList(array $filter = []): Collection;
    public function getLandingPageStatusCount(array $filter = []): array;
}
