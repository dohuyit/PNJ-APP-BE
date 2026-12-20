<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\SizeGuide;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SizeGuideRepository extends BaseRepository implements SizeGuideRepositoryInterface
{
    public function getByConditions(array $conditions): ?SizeGuide
    {
        return SizeGuide::where($conditions)->first();
    }

    public function create(array $data): ?SizeGuide
    {
        return SizeGuide::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return SizeGuide::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return SizeGuide::where($conditions)->delete();
    }

    public function getSizeGuideList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['created_at' => -1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('size_guides')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countSizeGuideList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('size_guides')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }
        return $match;
    }
}
