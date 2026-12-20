<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\LandingPage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LandingPageRepository extends BaseRepository implements LandingPageRepositoryInterface
{
    public function getByConditions(array $conditions): ?LandingPage
    {
        return LandingPage::where($conditions)->first();
    }

    public function create(array $data): ?LandingPage
    {
        return LandingPage::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return LandingPage::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return LandingPage::where($conditions)->delete();
    }

    public function getLandingPageList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('landing_pages')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getLandingPageStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex], ['slug' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('landing_pages')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }
}
