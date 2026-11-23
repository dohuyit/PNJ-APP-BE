<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Attribute;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AttributeRepository extends BaseRepository implements AttributeRepositoryInterface
{
    public function getByConditions(array $conditions): ?Attribute
    {
        return Attribute::where($conditions)->first();
    }

    public function create(array $data): ?Attribute
    {
        return Attribute::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Attribute::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Attribute::where($conditions)->delete();
    }

    public function getMultiByCodes(array $codes): Collection
    {
        return Attribute::whereIn('code', $codes)->get();
    }

    /** Pipeline: match filter + addFields option_count. */
    public function getAttributeList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['input_type'])) {
            $match['input_type'] = (string) $filter['input_type'];
        }
        if (isset($filter['is_filterable'])) {
            $match['is_filterable'] = (bool) $filter['is_filterable'];
        }

        $pipeline = [];
        if (!empty($match)) {
            $pipeline[] = ['$match' => $match];
        }
        $pipeline[] = ['$addFields' => [
            'option_count' => ['$size' => ['$ifNull' => ['$options', []]]],
        ]];
        $pipeline[] = ['$sort' => ['sort' => 1, 'name' => 1]];

        return collect(DB::table('attributes')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
