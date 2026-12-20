<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Location;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LocationRepository extends BaseRepository implements LocationRepositoryInterface
{
    public function getByConditions(array $conditions): ?Location
    {
        return Location::where($conditions)->first();
    }

    /**
     * level: province | ward; parent_code: filter wards by province code.
     * shortcut: 2-level model (no district); districts endpoint returns []. upgrade when Model gains district level.
     */
    public function getLocationList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['level'])) {
            $match['level'] = (string) $filter['level'];
        }
        if (!empty($filter['parent_code'])) {
            $match['parent_code'] = (string) $filter['parent_code'];
        }
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['full_name' => $regex], ['code' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1, 'name' => 1]],
        ];
        return collect(DB::table('locations')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
