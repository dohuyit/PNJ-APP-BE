<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Consent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConsentRepository extends BaseRepository implements ConsentRepositoryInterface
{
    public function getByConditions(array $conditions): ?Consent
    {
        return Consent::where($conditions)->first();
    }

    public function create(array $data): ?Consent
    {
        return Consent::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Consent::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Consent::where($conditions)->delete();
    }

    public function getConsentList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['phone' => $regex]];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['source'])) {
            $match['source'] = (string) $filter['source'];
        }
        if (array_key_exists('granted', $filter) && $filter['granted'] !== null && $filter['granted'] !== '') {
            $match['granted'] = filter_var($filter['granted'], FILTER_VALIDATE_BOOLEAN);
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('consents')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getConsentFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['phone' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'phone' => 1, 'type' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('consents')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
