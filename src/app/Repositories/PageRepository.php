<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PageRepository extends BaseRepository implements PageRepositoryInterface
{
    public function getByConditions(array $conditions): ?Page
    {
        return Page::where($conditions)->first();
    }

    public function create(array $data): ?Page
    {
        return Page::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Page::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Page::where($conditions)->delete();
    }

    public function getPageList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1, 'title' => 1]],
        ];
        return collect(DB::table('pages')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
