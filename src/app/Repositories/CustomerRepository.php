<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Customer;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CustomerRepository extends BaseRepository implements CustomerRepositoryInterface
{
    public function getByConditions(array $conditions): ?Customer
    {
        return Customer::where($conditions)->first();
    }

    public function create(array $data): ?Customer
    {
        return Customer::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Customer::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Customer::where($conditions)->delete();
    }

    /** Pipeline: filter + lookup membership_tier + sort. */
    public function getCustomerList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = ['deleted_at' => null];

        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [
                ['full_name' => $regex],
                ['email' => $regex],
                ['phone' => $regex],
                ['code' => $regex],
            ];
        }
        if (!empty($filter['status']) && in_array($filter['status'], array_keys(Customer::getAllStatus()), true)) {
            $match['status'] = $filter['status'];
        }
        if (!empty($filter['source'])) {
            $match['source'] = (string) $filter['source'];
        }
        if (!empty($filter['tier_code'])) {
            $match['membership.tier_code'] = (string) $filter['tier_code'];
        }
        if (!empty($filter['tag'])) {
            $match['tags'] = (string) $filter['tag'];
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

        $sortField = in_array($filter['sort_by'] ?? '', ['full_name', 'created_at', 'last_login_at', 'stats.total_spent', 'stats.order_count'], true) ? $filter['sort_by'] : 'created_at';
        $sortDir = ($filter['sort_dir'] ?? 'desc') === 'asc' ? 1 : -1;

        $pipeline = [
            ['$match' => $match],
            ['$lookup' => [
                'from' => 'membership_tiers',
                'localField' => 'membership.tier_id',
                'foreignField' => '_id',
                'as' => 'tier',
            ]],
            ['$addFields' => ['tier' => ['$first' => '$tier']]],
            ['$sort' => [$sortField => $sortDir, '_id' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];

        return collect(DB::table('customers')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getCustomerTotal(array $filter = []): int
    {
        $match = ['deleted_at' => null];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['full_name' => $regex], ['email' => $regex], ['phone' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['tier_code'])) {
            $match['membership.tier_code'] = (string) $filter['tier_code'];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('customers')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }

    public function countNewCustomersSince(int $sinceTs): int
    {
        $pipeline = [
            ['$match' => ['created_at' => ['$gte' => $sinceTs], 'deleted_at' => null]],
            ['$count' => 'total'],
        ];
        $result = collect(DB::table('customers')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) (is_array($result) ? ($result['total'] ?? 0) : ($result->total ?? 0));
    }

    public function getCustomerStatusCount(array $filter = []): array
    {
        unset($filter['status']);
        $match = ['deleted_at' => null];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['full_name' => $regex], ['email' => $regex], ['phone' => $regex]];
        }
        $pipeline = [
            ['$match' => $match],
            ['$group' => ['_id' => '$status', 'total' => ['$sum' => 1]]],
        ];
        $counts = [];
        foreach (DB::table('customers')->raw(fn($c) => $c->aggregate($pipeline)) as $row) {
            $counts[(string) ($row['_id'] ?? '')] = (int) ($row['total'] ?? 0);
        }
        return $counts;
    }
}
