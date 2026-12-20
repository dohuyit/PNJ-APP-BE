<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\ProductCollection;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CollectionRepository extends BaseRepository implements CollectionRepositoryInterface
{
    public function getByConditions(array $conditions): ?ProductCollection
    {
        return ProductCollection::where($conditions)->first();
    }

    public function create(array $data): ?ProductCollection
    {
        return ProductCollection::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return ProductCollection::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return ProductCollection::where($conditions)->delete();
    }

    /** Slim list cho select UI. */
    public function getCollectionFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['brand_id']) && MongoDBHelper::isObjectIdValid($filter['brand_id'])) {
            $match['brand_id'] = BaseTransformer::normalizeId($filter['brand_id']);
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'slug' => 1, 'brand_id' => 1]],
            ['$sort' => ['sort' => 1, 'name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('collections')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Pipeline: filter + lookup brand/cover + count products. */
    public function getCollectionList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;

        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['brand_id']) && MongoDBHelper::isObjectIdValid($filter['brand_id'])) {
            $match['brand_id'] = BaseTransformer::normalizeId($filter['brand_id']);
        }
        if (isset($filter['is_wedding'])) {
            $match['is_wedding'] = (bool) $filter['is_wedding'];
        }

        $pipeline = [];
        if (!empty($match)) {
            $pipeline[] = ['$match' => $match];
        }
        $pipeline[] = ['$lookup' => [
            'from' => 'brands',
            'localField' => 'brand_id',
            'foreignField' => '_id',
            'as' => 'brand',
        ]];
        $pipeline[] = ['$addFields' => ['brand' => ['$first' => '$brand']]];
        $pipeline[] = ['$lookup' => [
            'from' => 'files',
            'localField' => 'cover_file_id',
            'foreignField' => '_id',
            'as' => 'cover',
        ]];
        $pipeline[] = ['$addFields' => ['cover' => ['$first' => '$cover']]];
        $pipeline[] = ['$lookup' => [
            'from' => 'products',
            'let' => ['colId' => '$_id'],
            'pipeline' => [
                ['$match' => [
                    '$expr' => ['$in' => ['$$colId', ['$ifNull' => ['$collection_ids', []]]]],
                    'deleted_at' => null,
                ]],
                ['$count' => 'total'],
            ],
            'as' => 'product_count',
        ]];
        $pipeline[] = ['$addFields' => ['product_count' => ['$ifNull' => [['$first' => '$product_count.total'], 0]]]];
        $pipeline[] = ['$sort' => ['sort' => 1, '_id' => -1]];
        $pipeline[] = ['$skip' => $offset];
        $pipeline[] = ['$limit' => $limit];

        return collect(DB::table('collections')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getCollectionTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['brand_id']) && MongoDBHelper::isObjectIdValid($filter['brand_id'])) {
            $match['brand_id'] = BaseTransformer::normalizeId($filter['brand_id']);
        }
        if (isset($filter['is_wedding'])) {
            $match['is_wedding'] = (bool) $filter['is_wedding'];
        }
        $result = collect(DB::table('collections')->raw(fn($c) => $c->aggregate([
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ])))->first();
        return (int) ($result->total ?? 0);
    }
}
