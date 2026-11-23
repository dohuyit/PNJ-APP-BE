<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Store;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StoreRepository extends BaseRepository implements StoreRepositoryInterface
{
    public function getByConditions(array $conditions): ?Store
    {
        return Store::where($conditions)->first();
    }

    public function create(array $data): ?Store
    {
        return Store::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Store::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Store::where($conditions)->delete();
    }

    /** Pipeline: filter query / province_code / type / services + sort. */
    public function getStoreList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['address' => $regex]];
        }
        if (!empty($filter['status']) && in_array($filter['status'], [Store::STATUS_ACTIVE, Store::STATUS_INACTIVE, Store::STATUS_CLOSED], true)) {
            $match['status'] = $filter['status'];
        }
        if (!empty($filter['province_code'])) {
            $match['province_code'] = (string) $filter['province_code'];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['service'])) {
            $match['services'] = (string) $filter['service'];
        }
        if (isset($filter['accept_store_order'])) {
            $match['accept_store_order'] = (bool) $filter['accept_store_order'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['sort' => 1, 'name' => 1]],
        ];
        return collect(DB::table('stores')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Distinct province_code + province_name — dùng cho filter trang Cửa hàng. */
    public function getProvinceList(): Collection
    {
        $pipeline = [
            ['$match' => ['status' => Store::STATUS_ACTIVE]],
            ['$group' => [
                '_id' => '$province_code',
                'name' => ['$first' => '$province_code'],
                'store_count' => ['$sum' => 1],
            ]],
            ['$sort' => ['store_count' => -1, '_id' => 1]],
        ];
        return collect(DB::table('stores')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
