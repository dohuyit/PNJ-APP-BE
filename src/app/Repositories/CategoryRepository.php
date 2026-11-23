<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?Category
    {
        return Category::where($conditions)->first();
    }

    public function create(array $data): ?Category
    {
        return Category::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Category::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Category::where($conditions)->delete();
    }

    public function countByConditions(array $conditions): int
    {
        return Category::where($conditions)->count();
    }

    /** Pipeline: filter + lookup icon file + count products. Flat list (chưa nest). */
    public function getCategoryList(array $filter = []): Collection
    {
        $match = ['deleted_at' => null];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['parent_id']) && MongoDBHelper::isObjectIdValid($filter['parent_id'])) {
            $match['parent_id'] = \App\Transformer\BaseTransformer::normalizeId($filter['parent_id']);
        } elseif (isset($filter['only_root']) && $filter['only_root']) {
            $match['parent_id'] = null;
        }

        $pipeline = [
            ['$match' => $match],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'icon_file_id',
                'foreignField' => '_id',
                'as' => 'icon',
            ]],
            ['$addFields' => ['icon' => ['$first' => '$icon']]],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'thumbnail_file_id',
                'foreignField' => '_id',
                'as' => 'thumbnail',
            ]],
            ['$addFields' => ['thumbnail' => ['$first' => '$thumbnail']]],
            ['$lookup' => [
                'from' => 'products',
                'let' => ['catId' => '$_id'],
                'pipeline' => [
                    ['$match' => [
                        '$expr' => ['$in' => ['$$catId', ['$ifNull' => ['$category_ids', []]]]],
                        'deleted_at' => null,
                    ]],
                    ['$count' => 'total'],
                ],
                'as' => 'product_count',
            ]],
            ['$addFields' => ['product_count' => ['$ifNull' => [['$first' => '$product_count.total'], 0]]]],
            ['$sort' => ['sort' => 1, 'name' => 1]],
        ];

        return collect(DB::table('categories')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Tree build từ flat list: children[] theo parent_id. */
    public function getCategoryTree(array $filter = []): Collection
    {
        $flat = $this->getCategoryList($filter);
        $map = [];
        foreach ($flat as $row) {
            $id = (string) ($row['_id'] ?? '');
            $arr = (array) $row;
            $arr['children'] = [];
            $map[$id] = $arr;
        }
        $roots = [];
        foreach ($map as $id => &$node) {
            $parentId = isset($node['parent_id']) ? (string) $node['parent_id'] : null;
            if ($parentId && isset($map[$parentId])) {
                $map[$parentId]['children'][] = &$node;
            } else {
                $roots[] = &$node;
            }
        }
        return collect($roots);
    }
}
