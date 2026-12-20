<?php

namespace App\Repositories;

use App\Models\Coupon;
use Illuminate\Support\Collection;

interface CouponRepositoryInterface
{
    public function getByConditions(array $conditions): ?Coupon;
    public function create(array $data): ?Coupon;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getCouponList(array $filter = []): Collection;
    public function countCouponList(array $filter = []): int;
    public function getCouponStatusCount(array $filter = []): array;
    public function getCouponFilter(array $filter = []): Collection;
}
