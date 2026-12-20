<?php

namespace App\Repositories;

use App\Models\InstallmentPlan;
use Illuminate\Support\Collection;

interface InstallmentPlanRepositoryInterface
{
    public function getByConditions(array $conditions): ?InstallmentPlan;
    public function create(array $data): ?InstallmentPlan;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getInstallmentPlanList(array $filter = []): Collection;
    public function countInstallmentPlanList(array $filter = []): int;
    public function getInstallmentPlanFilter(array $filter = []): Collection;
}
