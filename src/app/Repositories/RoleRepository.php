<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Role;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function getByConditions(array $conditions): ?Role
    {
        $result = Role::where($conditions)->first();
        return $result;
    }

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection
    {
        $result = Role::where($conditions)->get($column);
        return $result;
    }

    public function create(array $data): ?Role
    {
        $result = Role::create($data);
        return $result;
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        $total = Role::where($conditions)->update($dataUpdate);
        return $total;
    }

    public function deleteByConditions(array $conditions): int
    {
        $total = Role::where($conditions)->delete();
        return $total;
    }

    public function countByConditions(array $conditions): int
    {
        $total = Role::where($conditions)->count();
        return $total;
    }

    public function getMultiByListId(array $ids, array $column = ['*']): Collection
    {
        $result = Role::select($column)
            ->whereIn('_id', $ids)
            ->get();
        return $result;
    }

    /** Dropdown: {id, name} list for FE pickers. */
    public function getRoleFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $match['$or'] = [['name' => MongoDBHelper::safeRegex($filter['query'])]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1]],
            ['$sort' => ['name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('roles')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Danh sách vai trò kèm số người dùng (users.role_id, bỏ qua user đã xoá) */
    public function getRoleList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $match['$or'] = [
                ['name' => MongoDBHelper::safeRegex($filter['query'])],
                ['description' => MongoDBHelper::safeRegex($filter['query'])],
            ];
        }

        $pipeline = [];
        if (!empty($match)) {
            $pipeline[] = ['$match' => $match];
        }
        $pipeline[] = [
            '$lookup' => [
                'from' => 'users',
                'let' => ['roleId' => '$_id'],
                'pipeline' => [
                    ['$match' => [
                        '$expr' => ['$eq' => ['$role_id', '$$roleId']],
                        'deleted_at' => null,
                    ]],
                    ['$count' => 'total'],
                ],
                'as' => 'user_count',
            ],
        ];
        $pipeline[] = ['$addFields' => ['user_count' => ['$ifNull' => [['$first' => '$user_count.total'], 0]]]];
        $pipeline[] = ['$sort' => ['locked' => -1, 'created_at' => 1]];

        $results = DB::table('roles')->raw(function ($collection) use ($pipeline) {
            return $collection->aggregate($pipeline);
        });

        return collect($results);
    }
}
