<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Document;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DocumentRepository extends BaseRepository implements DocumentRepositoryInterface
{
    public function getByConditions(array $conditions): ?Document
    {
        return Document::where($conditions)->first();
    }

    public function create(array $data): ?Document
    {
        return Document::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Document::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Document::where($conditions)->delete();
    }

    public function getDocumentList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['year' => -1, 'created_at' => -1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('documents')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countDocumentList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('documents')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getDocumentFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex]];
        }
        if (!empty($filter['group'])) {
            $match['group'] = (string) $filter['group'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'title' => 1, 'group' => 1, 'year' => 1]],
            ['$sort' => ['year' => -1, 'title' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('documents')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex]];
        }
        if (!empty($filter['group'])) {
            $match['group'] = (string) $filter['group'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['year'])) {
            $match['year'] = (int) $filter['year'];
        }
        return $match;
    }
}
