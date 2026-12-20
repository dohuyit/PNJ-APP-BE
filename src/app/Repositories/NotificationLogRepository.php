<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\NotificationLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NotificationLogRepository extends BaseRepository implements NotificationLogRepositoryInterface
{
    public function getByConditions(array $conditions): ?NotificationLog
    {
        return NotificationLog::where($conditions)->first();
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return NotificationLog::where($conditions)->update($dataUpdate);
    }

    public function getNotificationLogList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['template_code' => $regex], ['recipient' => $regex]];
        }
        if (!empty($filter['channel'])) {
            $match['channel'] = (string) $filter['channel'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['template_code'])) {
            $match['template_code'] = (string) $filter['template_code'];
        }

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sent_at' => -1, '_id' => -1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('notification_logs')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getNotificationLogStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['template_code' => $regex], ['recipient' => $regex]];
        }
        if (!empty($filter['channel'])) {
            $match['channel'] = (string) $filter['channel'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('notification_logs')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getNotificationLogFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['template_code' => $regex], ['recipient' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'template_code' => 1, 'channel' => 1, 'recipient' => 1, 'status' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('notification_logs')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
