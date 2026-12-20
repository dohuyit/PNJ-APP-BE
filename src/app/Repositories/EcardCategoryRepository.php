<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\EcardCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EcardCategoryRepository extends BaseRepository implements EcardCategoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?EcardCategory
    {
        return EcardCategory::where($conditions)->first();
    }

    public function create(array $data): ?EcardCategory
    {
        return EcardCategory::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return EcardCategory::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return EcardCategory::where($conditions)->delete();
    }

    public function getEcardCategoryList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1, 'created_at' => -1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('ecard_categories')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
