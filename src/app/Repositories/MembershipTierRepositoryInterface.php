<?php

namespace App\Repositories;

use App\Models\MembershipTier;
use Illuminate\Support\Collection;

interface MembershipTierRepositoryInterface
{
    public function getByConditions(array $conditions): ?MembershipTier;
    public function create(array $data): ?MembershipTier;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getMembershipTierList(array $filter = []): Collection;
}
