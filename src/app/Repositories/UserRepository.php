<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Role;
use App\Models\User;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function getByConditions(array $conditions): ?User
    {
        $result = User::where($conditions)->first();
        return $result;
    }

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection
    {
        $result = User::where($conditions)->get($column);
        return $result;
    }

    public function create(array $data): ?User
    {
        $result = User::create($data);
        return $result;
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        $total = User::where($conditions)->update($dataUpdate);
        return $total;
    }

    public function deleteByConditions(array $conditions): int
    {
        $total = User::where($conditions)->delete();
        return $total;
    }

    public function countByConditions(array $conditions): int
    {
        $total = User::where($conditions)->count();
        return $total;
    }

    public function getMultiByListId(array $ids, array $column = ['*']): Collection
    {
        $result = User::select($column)
            ->whereIn('_id', $ids)
            ->get();
        return $result;
    }

    /** Danh sách người dùng admin kèm vai trò (roles) */
    public function getUserList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = $this->filterUserList($filter);

        $sortField = in_array($filter['sort_by'] ?? '', ['name', 'last_login_at', 'created_at']) ? $filter['sort_by'] : 'created_at';
        $sortDir = ($filter['sort_dir'] ?? 'desc') === 'asc' ? 1 : -1;

        $pipeline = [
            ['$match' => $match],
            ['$lookup' => [
                'from' => 'roles',
                'localField' => 'role_id',
                'foreignField' => '_id',
                'as' => 'role',
            ]],
            ['$addFields' => ['role' => ['$first' => '$role']]],
            ['$sort' => [$sortField => $sortDir, '_id' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];

        $results = DB::table('users')->raw(function ($collection) use ($pipeline) {
            return $collection->aggregate($pipeline);
        });

        return collect($results);
    }

    public function getUserTotal(array $filter = []): int
    {
        $pipeline = [
            ['$match' => (object) $this->filterUserList($filter)],
            ['$count' => 'total'],
        ];
        $result = collect(DB::table('users')->raw(function ($collection) use ($pipeline) {
            return $collection->aggregate($pipeline);
        }))->first();

        return (int) ($result->total ?? 0);
    }

    /** Số người dùng theo từng trạng thái (bỏ qua filter status) */
    public function getUserStatusCount(array $filter = []): array
    {
        unset($filter['status']);
        $match = $this->filterUserList($filter);
        $pipeline = [
            ['$match' => $match],
            ['$group' => ['_id' => '$status', 'total' => ['$sum' => 1]]],
        ];

        $results = DB::table('users')->raw(function ($collection) use ($pipeline) {
            return $collection->aggregate($pipeline);
        });

        $counts = [];
        foreach ($results as $row) {
            $counts[(string) ($row['_id'] ?? '')] = (int) ($row['total'] ?? 0);
        }
        return $counts;
    }

    /** Danh sách user đang hoạt động có quyền module.action (gồm Super Admin) — người nhận mail / thông báo */
    public function getActiveUsersByPermission(string $module, string $action, array $column = ['*']): Collection
    {
        $roleIds = Role::where(function ($query) use ($module, $action) {
            $query->where('key', Role::KEY_SUPER_ADMIN)
                ->orWhere('permissions', 'elemMatch', ['module' => $module, 'actions' => $action]);
        })->pluck('_id')->all();
        if (empty($roleIds)) {
            return collect();
        }

        return User::where('deleted_at', null)
            ->where('status', User::STATUS_ACTIVE)
            ->whereIn('role_id', $roleIds)
            ->get($column);
    }

    /** Build conditions dict cho stage $match. Status/role_id là filter đơn trị. */
    private function filterUserList(array $filter = []): array
    {
        $match = ['deleted_at' => null];

        if (!empty($filter['status']) && is_string($filter['status']) && in_array($filter['status'], array_keys(User::getAllStatus()), true)) {
            $match['status'] = $filter['status'];
        }

        if (!empty($filter['role_id']) && is_string($filter['role_id']) && MongoDBHelper::isObjectIdValid($filter['role_id'])) {
            $match['role_id'] = BaseTransformer::normalizeId($filter['role_id']);
        }

        if (!empty($filter['query'])) {
            $queryRegex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [
                ['name' => $queryRegex],
                ['email' => $queryRegex],
            ];
        }

        return $match;
    }
}
