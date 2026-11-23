<?php

namespace App\Repositories;

use App\Models\File;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FileRepository extends BaseRepository implements FileRepositoryInterface
{
    public function getByConditions(array $conditions): ?File
    {
        $result = File::where($conditions)->first();
        return $result;
    }

    public function getMultiByConditions(array $conditions, array $column = ['*']): Collection
    {
        $result = File::where($conditions)->get($column);
        return $result;
    }

    public function create(array $data): ?File
    {
        $result = File::create($data);
        return $result;
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        $total = File::where($conditions)->update($dataUpdate);
        return $total;
    }

    public function deleteByConditions(array $conditions): int
    {
        $total = File::where($conditions)->delete();
        return $total;
    }

    public function countByConditions(array $conditions): int
    {
        $total = File::where($conditions)->count();
        return $total;
    }

    public function getMultiByListId(array $ids, array $column = ['*']): Collection
    {
        $result = File::select($column)
            ->whereIn('_id', $ids)
            ->get();
        return $result;
    }
}
