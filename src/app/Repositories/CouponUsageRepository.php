<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\CouponUsage;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CouponUsageRepository extends BaseRepository implements CouponUsageRepositoryInterface
{
    public function getByConditions(array $conditions): ?CouponUsage
    {
        return CouponUsage::where($conditions)->first();
    }

    public function getCouponUsageList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);
        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['used_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('coupon_usages')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countCouponUsageList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('coupon_usages')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getCouponUsageFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex], ['phone' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'code' => 1, 'phone' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('coupon_usages')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex], ['phone' => $regex]];
        }
        if (!empty($filter['coupon_id']) && MongoDBHelper::isObjectIdValid($filter['coupon_id'])) {
            $match['coupon_id'] = BaseTransformer::normalizeId($filter['coupon_id']);
        }
        if (!empty($filter['customer_id']) && MongoDBHelper::isObjectIdValid($filter['customer_id'])) {
            $match['customer_id'] = BaseTransformer::normalizeId($filter['customer_id']);
        }
        if (!empty($filter['order_id']) && MongoDBHelper::isObjectIdValid($filter['order_id'])) {
            $match['order_id'] = BaseTransformer::normalizeId($filter['order_id']);
        }
        return $match;
    }
}
