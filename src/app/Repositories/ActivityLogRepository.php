<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\ActivityLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ActivityLogRepository extends BaseRepository implements ActivityLogRepositoryInterface
{
    public function getByConditions(array $conditions): ?ActivityLog
    {
        return ActivityLog::where($conditions)->first();
    }

    public function getActivityLogList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['action' => $regex], ['subject_type' => $regex], ['ip' => $regex]];
        }
        if (!empty($filter['action'])) {
            $match['action'] = (string) $filter['action'];
        }
        if (!empty($filter['subject_type'])) {
            $match['subject_type'] = (string) $filter['subject_type'];
        }
        if (!empty($filter['subject_id'])) {
            $match['subject_id'] = (string) $filter['subject_id'];
        }
        if (!empty($filter['admin_id']) && MongoDBHelper::isObjectIdValid($filter['admin_id'])) {
            $match['admin_id'] = new \MongoDB\BSON\ObjectId((string) $filter['admin_id']);
        }
        if (!empty($filter['from']) || !empty($filter['to'])) {
            $range = [];
            if (!empty($filter['from'])) $range['$gte'] = (int) $filter['from'];
            if (!empty($filter['to']))   $range['$lte'] = (int) $filter['to'];
            $match['created_at'] = $range;
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('activity_logs')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getActivityLogFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['action' => $regex], ['subject_type' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'action' => 1, 'subject_type' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('activity_logs')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
