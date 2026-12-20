<?php

namespace App\Repositories;

use App\Models\ActivityLog;
use Illuminate\Support\Collection;

interface ActivityLogRepositoryInterface
{
    public function getByConditions(array $conditions): ?ActivityLog;
    public function getActivityLogList(array $filter = []): Collection;
    public function getActivityLogFilter(array $filter = []): Collection;
}
