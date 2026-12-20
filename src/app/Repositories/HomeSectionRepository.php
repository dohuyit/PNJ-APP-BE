<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\HomeSection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HomeSectionRepository extends BaseRepository implements HomeSectionRepositoryInterface
{
    public function getByConditions(array $conditions): ?HomeSection
    {
        return HomeSection::where($conditions)->first();
    }

    public function create(array $data): ?HomeSection
    {
        return HomeSection::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return HomeSection::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return HomeSection::where($conditions)->delete();
    }

    public function getHomeSectionList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex]];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['sort' => 1, 'created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('home_sections')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
