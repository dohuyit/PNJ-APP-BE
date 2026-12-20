<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Region;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RegionRepository extends BaseRepository implements RegionRepositoryInterface
{
    public function getByConditions(array $conditions): ?Region
    {
        return Region::where($conditions)->first();
    }

    public function create(array $data): ?Region
    {
        return Region::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Region::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Region::where($conditions)->delete();
    }

    public function getRegionList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1, 'name' => 1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('regions')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countRegionList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('regions')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getRegionFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'code' => 1]],
            ['$sort' => ['sort' => 1, 'name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('regions')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['code'])) {
            $match['code'] = (string) $filter['code'];
        }
        return $match;
    }
}
