<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\InstallmentPlan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InstallmentPlanRepository extends BaseRepository implements InstallmentPlanRepositoryInterface
{
    public function getByConditions(array $conditions): ?InstallmentPlan
    {
        return InstallmentPlan::where($conditions)->first();
    }

    public function create(array $data): ?InstallmentPlan
    {
        return InstallmentPlan::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return InstallmentPlan::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return InstallmentPlan::where($conditions)->delete();
    }

    public function getInstallmentPlanList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);
        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('installment_plans')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countInstallmentPlanList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('installment_plans')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getInstallmentPlanFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['bank_code' => $regex], ['provider' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'provider' => 1, 'bank_code' => 1, 'status' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('installment_plans')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['bank_code' => $regex], ['provider' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['provider'])) {
            $match['provider'] = (string) $filter['provider'];
        }
        if (!empty($filter['bank_code'])) {
            $match['bank_code'] = (string) $filter['bank_code'];
        }
        return $match;
    }
}
