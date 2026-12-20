<?php

namespace App\Repositories;

use App\Models\NotificationTemplate;
use Illuminate\Support\Collection;

interface NotificationTemplateRepositoryInterface
{
    public function getByConditions(array $conditions): ?NotificationTemplate;
    public function create(array $data): ?NotificationTemplate;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getNotificationTemplateList(array $filter = []): Collection;
    public function getNotificationTemplateFilter(array $filter = []): Collection;
}
