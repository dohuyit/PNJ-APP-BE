<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Menu;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MenuRepository extends BaseRepository implements MenuRepositoryInterface
{
    public function getByConditions(array $conditions): ?Menu
    {
        return Menu::where($conditions)->first();
    }

    public function create(array $data): ?Menu
    {
        return Menu::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Menu::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Menu::where($conditions)->delete();
    }

    public function getMenuList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['location' => $regex]];
        }
        if (!empty($filter['location'])) {
            $match['location'] = (string) $filter['location'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['location' => 1]],
        ];
        return collect(DB::table('menus')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
