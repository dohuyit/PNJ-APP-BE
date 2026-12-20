<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Coupon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CouponRepository extends BaseRepository implements CouponRepositoryInterface
{
    public function getByConditions(array $conditions): ?Coupon
    {
        return Coupon::where($conditions)->first();
    }

    public function create(array $data): ?Coupon
    {
        return Coupon::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Coupon::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Coupon::where($conditions)->delete();
    }

    public function getCouponList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);
        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('coupons')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countCouponList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('coupons')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getCouponStatusCount(array $filter = []): array
    {
        $match = $this->buildMatch($filter, excludeStatus: true);
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('coupons')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getCouponFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'code' => 1, 'status' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('coupons')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter, bool $excludeStatus = false): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex]];
        }
        if (!$excludeStatus && !empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        return $match;
    }
}
