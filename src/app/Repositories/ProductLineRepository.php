<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\ProductLine;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductLineRepository extends BaseRepository implements ProductLineRepositoryInterface
{
    public function getByConditions(array $conditions): ?ProductLine
    {
        return ProductLine::where($conditions)->first();
    }

    public function create(array $data): ?ProductLine
    {
        return ProductLine::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return ProductLine::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return ProductLine::where($conditions)->delete();
    }

    /** Slim list cho select UI. */
    public function getProductLineFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'slug' => 1]],
            ['$sort' => ['sort' => 1, 'name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('product_lines')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Pipeline: filter + lookup banner + count products theo product_line_id */
    public function getProductLineList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (isset($filter['is_featured_home'])) {
            $match['is_featured_home'] = (bool) $filter['is_featured_home'];
        }

        $pipeline = [];
        if (!empty($match)) {
            $pipeline[] = ['$match' => $match];
        }
        $pipeline[] = ['$lookup' => [
            'from' => 'files',
            'localField' => 'banner_file_id',
            'foreignField' => '_id',
            'as' => 'banner',
        ]];
        $pipeline[] = ['$addFields' => ['banner' => ['$first' => '$banner']]];
        $pipeline[] = ['$lookup' => [
            'from' => 'products',
            'let' => ['lineId' => '$_id'],
            'pipeline' => [
                ['$match' => [
                    '$expr' => ['$eq' => ['$product_line_id', '$$lineId']],
                    'deleted_at' => null,
                ]],
                ['$count' => 'total'],
            ],
            'as' => 'product_count',
        ]];
        $pipeline[] = ['$addFields' => ['product_count' => ['$ifNull' => [['$first' => '$product_count.total'], 0]]]];
        $pipeline[] = ['$sort' => ['sort' => 1, 'name' => 1]];

        return collect(DB::table('product_lines')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
