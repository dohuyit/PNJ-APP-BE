<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Lead;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeadRepository extends BaseRepository implements LeadRepositoryInterface
{
    public function getByConditions(array $conditions): ?Lead
    {
        return Lead::where($conditions)->first();
    }

    public function create(array $data): ?Lead
    {
        return Lead::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Lead::where($conditions)->update($dataUpdate);
    }

    public function getLeadList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['full_name' => $regex], ['phone' => $regex], ['email' => $regex]];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['created_at' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];
        return collect(DB::table('leads')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getLeadTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('leads')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }
}
