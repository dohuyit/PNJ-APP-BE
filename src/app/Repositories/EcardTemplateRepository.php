<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\EcardTemplate;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EcardTemplateRepository extends BaseRepository implements EcardTemplateRepositoryInterface
{
    public function getByConditions(array $conditions): ?EcardTemplate
    {
        return EcardTemplate::where($conditions)->first();
    }

    public function create(array $data): ?EcardTemplate
    {
        return EcardTemplate::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return EcardTemplate::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return EcardTemplate::where($conditions)->delete();
    }

    public function getEcardTemplateList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['category_id'])) {
            $match['category_id'] = BaseTransformer::normalizeId((string) $filter['category_id']);
        }

        $page = max(1, (int) ($filter['page'] ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1, 'created_at' => -1]],
            ['$skip' => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('ecard_templates')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getEcardTemplateFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'category_id' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('ecard_templates')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
