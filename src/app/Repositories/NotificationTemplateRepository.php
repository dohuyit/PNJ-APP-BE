<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\NotificationTemplate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NotificationTemplateRepository extends BaseRepository implements NotificationTemplateRepositoryInterface
{
    public function getByConditions(array $conditions): ?NotificationTemplate
    {
        return NotificationTemplate::where($conditions)->first();
    }

    public function create(array $data): ?NotificationTemplate
    {
        return NotificationTemplate::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return NotificationTemplate::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return NotificationTemplate::where($conditions)->delete();
    }

    public function getNotificationTemplateList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex], ['subject' => $regex]];
        }
        if (!empty($filter['channel'])) {
            $match['channel'] = (string) $filter['channel'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['created_at' => -1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('notification_templates')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getNotificationTemplateFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex], ['subject' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'code' => 1, 'subject' => 1, 'channel' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('notification_templates')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
