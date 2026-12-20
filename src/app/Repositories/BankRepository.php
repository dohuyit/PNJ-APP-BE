<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Bank;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BankRepository extends BaseRepository implements BankRepositoryInterface
{
    public function getByConditions(array $conditions): ?Bank
    {
        return Bank::where($conditions)->first();
    }

    public function create(array $data): ?Bank
    {
        return Bank::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Bank::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Bank::where($conditions)->delete();
    }

    public function getBankList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1, 'created_at' => -1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('banks')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countBankList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('banks')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getBankStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['short_name' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('banks')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getBankFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['short_name' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'code' => 1, 'short_name' => 1]],
            ['$sort' => ['sort' => 1, 'name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('banks')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['short_name' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (array_key_exists('supports_installment', $filter) && $filter['supports_installment'] !== null && $filter['supports_installment'] !== '') {
            $match['supports_installment'] = (bool) $filter['supports_installment'];
        }
        return $match;
    }
}
