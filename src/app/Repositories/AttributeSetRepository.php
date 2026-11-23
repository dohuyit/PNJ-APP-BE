<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\AttributeSet;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AttributeSetRepository extends BaseRepository implements AttributeSetRepositoryInterface
{
    public function getByConditions(array $conditions): ?AttributeSet
    {
        return AttributeSet::where($conditions)->first();
    }

    public function create(array $data): ?AttributeSet
    {
        return AttributeSet::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return AttributeSet::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return AttributeSet::where($conditions)->delete();
    }

    /** Pipeline: match + addFields attribute_count. */
    public function getAttributeSetList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }

        $pipeline = [];
        if (!empty($match)) {
            $pipeline[] = ['$match' => $match];
        }
        $pipeline[] = ['$addFields' => [
            'attribute_count' => ['$size' => ['$ifNull' => ['$attributes', []]]],
        ]];
        $pipeline[] = ['$sort' => ['sort' => 1, 'name' => 1]];

        return collect(DB::table('attribute_sets')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
