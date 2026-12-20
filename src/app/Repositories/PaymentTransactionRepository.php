<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\PaymentTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PaymentTransactionRepository extends BaseRepository implements PaymentTransactionRepositoryInterface
{
    public function getByConditions(array $conditions): ?PaymentTransaction
    {
        return PaymentTransaction::where($conditions)->first();
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return PaymentTransaction::where($conditions)->update($dataUpdate);
    }

    public function getPaymentTransactionList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['order_no' => $regex], ['gateway_txn_id' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['gateway'])) {
            $match['gateway'] = (string) $filter['gateway'];
        }
        if (!empty($filter['method_code'])) {
            $match['method_code'] = (string) $filter['method_code'];
        }
        if (!empty($filter['order_id']) && MongoDBHelper::isObjectIdValid($filter['order_id'])) {
            $match['order_id'] = new \MongoDB\BSON\ObjectId((string) $filter['order_id']);
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('payment_transactions')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getPaymentTransactionStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['order_no' => $regex], ['gateway_txn_id' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('payment_transactions')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getPaymentTransactionFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['order_no' => $regex], ['gateway_txn_id' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'order_no' => 1, 'gateway_txn_id' => 1, 'status' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('payment_transactions')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
