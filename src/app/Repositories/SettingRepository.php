<?php

namespace App\Repositories;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    public function getByConditions(array $conditions): ?Setting
    {
        $result = Setting::where($conditions)->first();
        return $result;
    }

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection
    {
        $result = Setting::where($conditions)->get($column);
        return $result;
    }

    public function create(array $data): ?Setting
    {
        $result = Setting::create($data);
        return $result;
    }


    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        $total = Setting::where($conditions)->update($dataUpdate);
        return $total;
    }

    public function deleteByConditions(array $conditions): int
    {
        $total = Setting::where($conditions)->delete();
        return $total;
    }

    public function countByConditions(array $conditions): int
    {
        $total = Setting::where($conditions)->count();
        return $total;
    }

    public function getMultiByListId(array $ids, array $column = ['*']): Collection
    {
        $result = Setting::select($column)
            ->whereIn('_id', $ids)
            ->get();
        return $result;
    }
}
