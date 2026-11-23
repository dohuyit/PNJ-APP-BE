<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Inventory;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventoryRepository extends BaseRepository implements InventoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?Inventory
    {
        return Inventory::where($conditions)->first();
    }

    public function create(array $data): ?Inventory
    {
        return Inventory::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Inventory::where($conditions)->update($dataUpdate);
    }

    /** Pipeline: filter + lookup product/store + computed available. */
    public function getInventoryList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = [];
        if (!empty($filter['sku'])) {
            $match['sku'] = MongoDBHelper::safeRegex($filter['sku']);
        }
        if (!empty($filter['store_id']) && MongoDBHelper::isObjectIdValid($filter['store_id'])) {
            $match['store_id'] = BaseTransformer::normalizeId($filter['store_id']);
        }
        if (!empty($filter['province_code'])) {
            $match['province_code'] = (string) $filter['province_code'];
        }
        if (!empty($filter['product_id']) && MongoDBHelper::isObjectIdValid($filter['product_id'])) {
            $match['product_id'] = BaseTransformer::normalizeId($filter['product_id']);
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$lookup' => [
                'from' => 'products',
                'localField' => 'product_id',
                'foreignField' => '_id',
                'as' => 'product',
            ]],
            ['$addFields' => ['product' => ['$first' => '$product']]],
            ['$lookup' => [
                'from' => 'stores',
                'localField' => 'store_id',
                'foreignField' => '_id',
                'as' => 'store',
            ]],
            ['$addFields' => [
                'store' => ['$first' => '$store'],
                'available' => ['$max' => [0, ['$subtract' => [['$ifNull' => ['$qty_on_hand', 0]], ['$ifNull' => ['$qty_reserved', 0]]]]]],
            ]],
            ['$sort' => ['updated_at' => -1, '_id' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];
        return collect(DB::table('inventories')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getInventoryTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['sku'])) {
            $match['sku'] = MongoDBHelper::safeRegex($filter['sku']);
        }
        if (!empty($filter['store_id']) && MongoDBHelper::isObjectIdValid($filter['store_id'])) {
            $match['store_id'] = BaseTransformer::normalizeId($filter['store_id']);
        }
        if (!empty($filter['product_id']) && MongoDBHelper::isObjectIdValid($filter['product_id'])) {
            $match['product_id'] = BaseTransformer::normalizeId($filter['product_id']);
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $r = collect(DB::table('inventories')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) (is_array($r) ? ($r['total'] ?? 0) : ($r->total ?? 0));
    }
}
