<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\PostAuthor;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PostAuthorRepository extends BaseRepository implements PostAuthorRepositoryInterface
{
    public function getByConditions(array $conditions): ?PostAuthor
    {
        return PostAuthor::where($conditions)->first();
    }

    public function create(array $data): ?PostAuthor
    {
        return PostAuthor::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return PostAuthor::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return PostAuthor::where($conditions)->delete();
    }

    public function getPostAuthorList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['email' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['role'])) {
            $match['role'] = (string) $filter['role'];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['sort' => 1, 'created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('post_authors')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getPostAuthorStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['email' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('post_authors')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getPostAuthorFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('post_authors')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
