<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Promotion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PromotionRepository extends BaseRepository implements PromotionRepositoryInterface
{
    public function getByConditions(array $conditions): ?Promotion
    {
        return Promotion::where($conditions)->first();
    }

    public function create(array $data): ?Promotion
    {
        return Promotion::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Promotion::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Promotion::where($conditions)->delete();
    }

    public function getPromotionList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['status']) && in_array($filter['status'], array_keys(Promotion::getAllStatus()), true)) {
            $match['status'] = $filter['status'];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['active_at'])) {
            $ts = (int) $filter['active_at'];
            $match['start_at'] = ['$lte' => $ts];
            $match['end_at'] = ['$gte' => $ts];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['priority' => -1, 'created_at' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];
        return collect(DB::table('promotions')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getPromotionTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('promotions')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }

    public function getActiveForHomepage(int $nowTs, int $limit = 3): Collection
    {
        $pipeline = [
            ['$match' => [
                'status' => Promotion::STATUS_RUNNING,
                'start_at' => ['$lte' => $nowTs],
                'end_at' => ['$gte' => $nowTs],
            ]],
            ['$sort' => ['priority' => -1, 'end_at' => 1]],
            ['$limit' => $limit],
        ];
        return collect(DB::table('promotions')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
