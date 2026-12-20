<?php

namespace App\Repositories;

use App\Models\CouponUsage;
use Illuminate\Support\Collection;

interface CouponUsageRepositoryInterface
{
    public function getByConditions(array $conditions): ?CouponUsage;
    public function getCouponUsageList(array $filter = []): Collection;
    public function countCouponUsageList(array $filter = []): int;
    public function getCouponUsageFilter(array $filter = []): Collection;
}
