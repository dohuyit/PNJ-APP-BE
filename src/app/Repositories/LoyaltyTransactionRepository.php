<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\LoyaltyTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LoyaltyTransactionRepository extends BaseRepository implements LoyaltyTransactionRepositoryInterface
{
    public function getByConditions(array $conditions): ?LoyaltyTransaction
    {
        return LoyaltyTransaction::where($conditions)->first();
    }

    public function create(array $data): ?LoyaltyTransaction
    {
        return LoyaltyTransaction::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return LoyaltyTransaction::where($conditions)->update($dataUpdate);
    }

    public function getLoyaltyTransactionList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['reason' => $regex]];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['customer_id']) && MongoDBHelper::isObjectIdValid($filter['customer_id'])) {
            $match['customer_id'] = new \MongoDB\BSON\ObjectId((string) $filter['customer_id']);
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
        return collect(DB::table('loyalty_transactions')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getLoyaltyTransactionStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['reason' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$type', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('loyalty_transactions')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getLoyaltyTransactionFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['reason' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'reason' => 1, 'type' => 1, 'points' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('loyalty_transactions')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getLatestBalance(\MongoDB\BSON\ObjectId $customerId): int
    {
        $pipeline = [
            ['$match' => ['customer_id' => $customerId]],
            ['$sort' => ['created_at' => -1]],
            ['$limit' => 1],
            ['$project' => ['balance_after' => 1]],
        ];
        $rows = collect(DB::table('loyalty_transactions')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['balance_after'] ?? 0);
    }
}
