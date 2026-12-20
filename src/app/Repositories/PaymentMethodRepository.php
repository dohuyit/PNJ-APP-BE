<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\PaymentMethod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PaymentMethodRepository extends BaseRepository implements PaymentMethodRepositoryInterface
{
    public function getByConditions(array $conditions): ?PaymentMethod
    {
        return PaymentMethod::where($conditions)->first();
    }

    public function create(array $data): ?PaymentMethod
    {
        return PaymentMethod::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return PaymentMethod::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return PaymentMethod::where($conditions)->delete();
    }

    public function getPaymentMethodList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['code'])) {
            $match['code'] = (string) $filter['code'];
        }
        if (!empty($filter['gateway'])) {
            $match['gateway'] = (string) $filter['gateway'];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['sort' => 1, 'created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('payment_methods')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getPaymentMethodFilter(array $filter = []): Collection
    {
        $match = ['status' => PaymentMethod::STATUS_ACTIVE];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1]],
            ['$project' => ['_id' => 1, 'code' => 1, 'name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('payment_methods')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
