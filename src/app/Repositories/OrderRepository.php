<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Order;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function getByConditions(array $conditions): ?Order
    {
        return Order::where($conditions)->first();
    }

    public function create(array $data): ?Order
    {
        return Order::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Order::where($conditions)->update($dataUpdate);
    }

    public function countByConditions(array $conditions): int
    {
        return Order::where($conditions)->count();
    }

    /** Pipeline: filter + lookup customer snapshot + sort. */
    public function getOrderList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = [];

        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [
                ['order_no' => $regex],
                ['buyer.full_name' => $regex],
                ['buyer.phone' => $regex],
                ['buyer.email' => $regex],
            ];
        }
        if (!empty($filter['status']) && in_array($filter['status'], array_keys(Order::getAllStatus()), true)) {
            $match['status'] = $filter['status'];
        }
        if (!empty($filter['channel']) && in_array($filter['channel'], array_keys(Order::getAllChannel()), true)) {
            $match['channel'] = $filter['channel'];
        }
        if (!empty($filter['payment_status'])) {
            $match['payment.status'] = (string) $filter['payment_status'];
        }
        if (!empty($filter['customer_id']) && MongoDBHelper::isObjectIdValid($filter['customer_id'])) {
            $match['customer_id'] = BaseTransformer::normalizeId($filter['customer_id']);
        }
        if (!empty($filter['created_from']) || !empty($filter['created_to'])) {
            $range = [];
            if (!empty($filter['created_from'])) {
                $range['$gte'] = (int) $filter['created_from'];
            }
            if (!empty($filter['created_to'])) {
                $range['$lte'] = (int) $filter['created_to'];
            }
            $match['created_at'] = $range;
        }

        $sortField = in_array($filter['sort_by'] ?? '', ['created_at', 'amounts.grand_total', 'order_no'], true) ? $filter['sort_by'] : 'created_at';
        $sortDir = ($filter['sort_dir'] ?? 'desc') === 'asc' ? 1 : -1;

        $pipeline = [
            ['$match' => $match],
            ['$lookup' => [
                'from' => 'customers',
                'localField' => 'customer_id',
                'foreignField' => '_id',
                'as' => 'customer',
            ]],
            ['$addFields' => ['customer' => ['$first' => '$customer']]],
            ['$addFields' => ['item_count' => ['$size' => ['$ifNull' => ['$items', []]]]]],
            ['$sort' => [$sortField => $sortDir, '_id' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];

        return collect(DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getOrderTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['order_no' => $regex], ['buyer.full_name' => $regex], ['buyer.phone' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['channel'])) {
            $match['channel'] = (string) $filter['channel'];
        }
        if (!empty($filter['customer_id']) && MongoDBHelper::isObjectIdValid($filter['customer_id'])) {
            $match['customer_id'] = BaseTransformer::normalizeId($filter['customer_id']);
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }

    public function getOrderStatusCount(array $filter = []): array
    {
        unset($filter['status']);
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['order_no' => $regex], ['buyer.full_name' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'total' => ['$sum' => 1]]],
        ];
        $counts = [];
        foreach (DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)) as $row) {
            $counts[(string) ($row['_id'] ?? '')] = (int) ($row['total'] ?? 0);
        }
        return $counts;
    }

    public function getOrderDetail(string $idOrNo): ?array
    {
        $match = [];
        if (MongoDBHelper::isObjectIdValid($idOrNo)) {
            $match['_id'] = BaseTransformer::normalizeId($idOrNo);
        } else {
            $match['order_no'] = $idOrNo;
        }
        $pipeline = [
            ['$match' => $match],
            ['$limit' => 1],
            ['$lookup' => [
                'from' => 'customers',
                'localField' => 'customer_id',
                'foreignField' => '_id',
                'as' => 'customer',
            ]],
            ['$addFields' => ['customer' => ['$first' => '$customer']]],
            ['$lookup' => [
                'from' => 'stores',
                'localField' => 'assigned_store_id',
                'foreignField' => '_id',
                'as' => 'assigned_store',
            ]],
            ['$addFields' => ['assigned_store' => ['$first' => '$assigned_store']]],
        ];
        $result = collect(DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return $result ? (array) $result : null;
    }

    /** Revenue theo ngày (dashboard chart). */
    public function getRevenueSeries(int $fromTs, int $toTs): Collection
    {
        $pipeline = [
            ['$match' => [
                'created_at' => ['$gte' => $fromTs, '$lte' => $toTs],
                'status' => ['$nin' => [Order::STATUS_CANCELLED, Order::STATUS_RETURNED]],
            ]],
            ['$addFields' => [
                'day' => ['$dateToString' => [
                    'format' => '%Y-%m-%d',
                    'date' => ['$toDate' => ['$multiply' => ['$created_at', 1000]]],
                ]],
            ]],
            ['$group' => [
                '_id' => '$day',
                'revenue' => ['$sum' => '$amounts.grand_total'],
                'order_count' => ['$sum' => 1],
            ]],
            ['$sort' => ['_id' => 1]],
        ];
        return collect(DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** KPI 2 kỳ (current + prev) để tính delta % revenue, order_count, aov. */
    public function getKpiAggregate(int $currentFrom, int $prevFrom, int $now): Collection
    {
        $pipeline = [
            ['$match' => [
                'created_at' => ['$gte' => $prevFrom, '$lte' => $now],
                'status' => ['$nin' => [Order::STATUS_CANCELLED, Order::STATUS_RETURNED]],
            ]],
            ['$group' => [
                '_id' => ['$cond' => [['$gte' => ['$created_at', $currentFrom]], 'current', 'prev']],
                'revenue' => ['$sum' => '$amounts.grand_total'],
                'order_count' => ['$sum' => 1],
                'aov' => ['$avg' => '$amounts.grand_total'],
            ]],
        ];
        return collect(DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getTopSoldProducts(int $sinceTs, int $limit): Collection
    {
        $pipeline = [
            ['$match' => [
                'created_at' => ['$gte' => $sinceTs],
                'status' => ['$nin' => [Order::STATUS_CANCELLED, Order::STATUS_RETURNED]],
            ]],
            ['$unwind' => '$items'],
            ['$group' => [
                '_id' => '$items.product_id',
                'name' => ['$first' => '$items.name'],
                'image_file_id' => ['$first' => '$items.image_file_id'],
                'total_qty' => ['$sum' => '$items.qty'],
                'total_revenue' => ['$sum' => '$items.line_total'],
            ]],
            ['$sort' => ['total_qty' => -1]],
            ['$limit' => $limit],
        ];
        return collect(DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getStatusBreakdown(): Collection
    {
        $pipeline = [
            ['$group' => ['_id' => '$status', 'total' => ['$sum' => 1]]],
            ['$sort' => ['total' => -1]],
        ];
        return collect(DB::table('orders')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
