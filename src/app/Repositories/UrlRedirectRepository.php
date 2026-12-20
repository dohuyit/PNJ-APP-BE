<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\UrlRedirect;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UrlRedirectRepository extends BaseRepository implements UrlRedirectRepositoryInterface
{
    public function getByConditions(array $conditions): ?UrlRedirect
    {
        return UrlRedirect::where($conditions)->first();
    }

    public function create(array $data): ?UrlRedirect
    {
        return UrlRedirect::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return UrlRedirect::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return UrlRedirect::where($conditions)->delete();
    }

    public function getUrlRedirectList(array $filter = []): Collection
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
        return collect(DB::table('url_redirects')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countUrlRedirectList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('url_redirects')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getUrlRedirectStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['from_path' => $regex], ['to_path' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$is_active', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('url_redirects')->raw(fn($c) => $c->aggregate($pipeline)));
        // FE expects status keys: active / inactive. Model stores bool is_active.
        $out = ['all' => 0, 'active' => 0, 'inactive' => 0];
        foreach ($rows as $r) {
            $key = ((bool) ($r['_id'] ?? false)) ? 'active' : 'inactive';
            $out[$key] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getUrlRedirectFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['from_path' => $regex], ['to_path' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'from_path' => 1, 'to_path' => 1, 'code' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('url_redirects')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['from_path' => $regex], ['to_path' => $regex]];
        }
        if (!empty($filter['status'])) {
            // FE status: 'active' | 'inactive' → is_active bool
            $match['is_active'] = $filter['status'] === 'active';
        }
        if (!empty($filter['code'])) {
            $match['code'] = (int) $filter['code'];
        }
        return $match;
    }
}
