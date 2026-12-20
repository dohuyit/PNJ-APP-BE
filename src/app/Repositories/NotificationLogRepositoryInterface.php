<?php

namespace App\Repositories;

use App\Models\NotificationLog;
use Illuminate\Support\Collection;

interface NotificationLogRepositoryInterface
{
    public function getByConditions(array $conditions): ?NotificationLog;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getNotificationLogList(array $filter = []): Collection;
    public function getNotificationLogStatusCount(array $filter = []): array;
    public function getNotificationLogFilter(array $filter = []): Collection;
}
