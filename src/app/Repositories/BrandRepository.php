<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Brand;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BrandRepository extends BaseRepository implements BrandRepositoryInterface
{
    public function getByConditions(array $conditions): ?Brand
    {
        return Brand::where($conditions)->first();
    }

    public function create(array $data): ?Brand
    {
        return Brand::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Brand::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Brand::where($conditions)->delete();
    }

    public function countByConditions(array $conditions): int
    {
        return Brand::where($conditions)->count();
    }

    /** Slim list cho select UI: chỉ trả id/name/slug, limit 50, không lookup ảnh. */
    public function getBrandFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['group'])) {
            $match['group'] = (string) $filter['group'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'slug' => 1, 'group' => 1]],
            ['$sort' => ['sort' => 1, 'name' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('brands')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Pipeline: filter + lookup files (logo) + count sản phẩm + sort. */
    public function getBrandList(int $page, int $limit, array $filter = []): Collection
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
        if (!empty($filter['group'])) {
            $match['group'] = (string) $filter['group'];
        }
        if (isset($filter['is_featured'])) {
            $match['is_featured'] = (bool) $filter['is_featured'];
        }

        $sortField = in_array($filter['sort_by'] ?? '', ['name', 'sort', 'created_at'], true) ? $filter['sort_by'] : 'sort';
        $sortDir = ($filter['sort_dir'] ?? 'asc') === 'desc' ? -1 : 1;

        $pipeline = [];
        if (!empty($match)) {
            $pipeline[] = ['$match' => $match];
        }
        $pipeline[] = ['$lookup' => [
            'from' => 'files',
            'localField' => 'logo_file_id',
            'foreignField' => '_id',
            'as' => 'logo',
        ]];
        $pipeline[] = ['$addFields' => ['logo' => ['$first' => '$logo']]];
        $pipeline[] = ['$lookup' => [
            'from' => 'files',
            'localField' => 'showcase_image_file_id',
            'foreignField' => '_id',
            'as' => 'showcase_image',
        ]];
        $pipeline[] = ['$addFields' => ['showcase_image' => ['$first' => '$showcase_image']]];
        $pipeline[] = ['$lookup' => [
            'from' => 'files',
            'localField' => 'cover_file_ids',
            'foreignField' => '_id',
            'as' => 'covers',
        ]];
        $pipeline[] = ['$lookup' => [
            'from' => 'products',
            'let' => ['brandId' => '$_id'],
            'pipeline' => [
                ['$match' => [
                    '$expr' => ['$eq' => ['$brand_id', '$$brandId']],
                    'deleted_at' => null,
                ]],
                ['$count' => 'total'],
            ],
            'as' => 'product_count',
        ]];
        $pipeline[] = ['$addFields' => ['product_count' => ['$ifNull' => [['$first' => '$product_count.total'], 0]]]];
        $pipeline[] = ['$sort' => [$sortField => $sortDir, '_id' => -1]];
        $pipeline[] = ['$skip' => $offset];
        $pipeline[] = ['$limit' => $limit];

        $results = DB::table('brands')->raw(fn($c) => $c->aggregate($pipeline));
        return collect($results);
    }

    public function getBrandDetailJoined(\MongoDB\BSON\ObjectId $id): ?array
    {
        $pipeline = [
            ['$match' => ['_id' => $id]],
            ['$lookup' => ['from' => 'files', 'localField' => 'logo_file_id', 'foreignField' => '_id', 'as' => 'logo']],
            ['$addFields' => ['logo' => ['$first' => '$logo']]],
            ['$lookup' => ['from' => 'files', 'localField' => 'showcase_image_file_id', 'foreignField' => '_id', 'as' => 'showcase_image']],
            ['$addFields' => ['showcase_image' => ['$first' => '$showcase_image']]],
            ['$lookup' => ['from' => 'files', 'localField' => 'cover_file_ids', 'foreignField' => '_id', 'as' => 'covers']],
            ['$limit' => 1],
        ];
        $results = DB::table('brands')->raw(fn($c) => $c->aggregate($pipeline));
        $items = collect($results);
        if ($items->isEmpty()) {
            return null;
        }
        return (array) $items->first();
    }

    public function getBrandTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['group'])) {
            $match['group'] = (string) $filter['group'];
        }
        if (isset($filter['is_featured'])) {
            $match['is_featured'] = (bool) $filter['is_featured'];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('brands')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }
}
