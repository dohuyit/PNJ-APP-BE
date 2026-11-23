<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Product;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function getByConditions(array $conditions): ?Product
    {
        return Product::where($conditions)->first();
    }

    public function create(array $data): ?Product
    {
        return Product::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Product::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Product::where($conditions)->delete();
    }

    public function countByConditions(array $conditions): int
    {
        return Product::where($conditions)->count();
    }

    /**
     * Pipeline admin list — filter + lookup media/brand/category + sort/skip/limit.
     * Dùng chung cho FE admin bảng sản phẩm; filter đầy đủ status/brand/category/type/audience/is_featured/price.
     */
    public function getProductList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = ['deleted_at' => null];

        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['display_code' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status']) && in_array($filter['status'], array_keys(Product::getAllStatus()), true)) {
            $match['status'] = $filter['status'];
        }
        if (!empty($filter['type']) && in_array($filter['type'], array_keys(Product::getAllType()), true)) {
            $match['type'] = $filter['type'];
        }
        if (!empty($filter['brand_id']) && MongoDBHelper::isObjectIdValid($filter['brand_id'])) {
            $match['brand_id'] = BaseTransformer::normalizeId($filter['brand_id']);
        }
        if (!empty($filter['product_line_id']) && MongoDBHelper::isObjectIdValid($filter['product_line_id'])) {
            $match['product_line_id'] = BaseTransformer::normalizeId($filter['product_line_id']);
        }
        if (!empty($filter['category_id']) && MongoDBHelper::isObjectIdValid($filter['category_id'])) {
            $match['category_ids'] = BaseTransformer::normalizeId($filter['category_id']);
        }
        if (!empty($filter['collection_id']) && MongoDBHelper::isObjectIdValid($filter['collection_id'])) {
            $match['collection_ids'] = BaseTransformer::normalizeId($filter['collection_id']);
        }
        if (!empty($filter['audience'])) {
            $match['audiences'] = (string) $filter['audience'];
        }
        if (isset($filter['is_featured'])) {
            $match['flags.is_featured'] = (bool) $filter['is_featured'];
        }
        if (isset($filter['is_best_seller'])) {
            $match['flags.is_best_seller'] = (bool) $filter['is_best_seller'];
        }
        if (isset($filter['is_new'])) {
            $match['flags.is_new'] = (bool) $filter['is_new'];
        }
        $priceMatch = [];
        if (isset($filter['price_min'])) {
            $priceMatch['$gte'] = (int) $filter['price_min'];
        }
        if (isset($filter['price_max'])) {
            $priceMatch['$lte'] = (int) $filter['price_max'];
        }
        if (!empty($priceMatch)) {
            $match['price_min'] = $priceMatch;
        }

        $sortField = in_array($filter['sort_by'] ?? '', ['name', 'price_min', 'created_at', 'published_at', 'stats.sold_count'], true) ? $filter['sort_by'] : 'created_at';
        $sortDir = ($filter['sort_dir'] ?? 'desc') === 'asc' ? 1 : -1;

        $pipeline = [
            ['$match' => $match],
            ['$lookup' => [
                'from' => 'files',
                'let' => ['mediaIds' => ['$ifNull' => ['$media_file_ids', []]]],
                'pipeline' => [
                    ['$match' => ['$expr' => ['$in' => ['$_id', '$$mediaIds']]]],
                    ['$limit' => 1],
                ],
                'as' => 'primary_media',
            ]],
            ['$addFields' => ['primary_media' => ['$first' => '$primary_media']]],
            ['$lookup' => [
                'from' => 'brands',
                'localField' => 'brand_id',
                'foreignField' => '_id',
                'as' => 'brand_full',
            ]],
            ['$addFields' => ['brand_full' => ['$first' => '$brand_full']]],
            ['$sort' => [$sortField => $sortDir, '_id' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];

        return collect(DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getProductTotal(array $filter = []): int
    {
        $match = ['deleted_at' => null];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['slug' => $regex]];
        }
        foreach (['status', 'type', 'audience'] as $f) {
            if (!empty($filter[$f])) {
                $match[$f === 'audience' ? 'audiences' : $f] = (string) $filter[$f];
            }
        }
        foreach (['brand_id' => 'brand_id', 'product_line_id' => 'product_line_id', 'category_id' => 'category_ids', 'collection_id' => 'collection_ids'] as $src => $dst) {
            if (!empty($filter[$src]) && MongoDBHelper::isObjectIdValid($filter[$src])) {
                $match[$dst] = BaseTransformer::normalizeId($filter[$src]);
            }
        }
        foreach (['is_featured', 'is_best_seller', 'is_new'] as $f) {
            if (isset($filter[$f])) {
                $match['flags.' . $f] = (bool) $filter[$f];
            }
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }

    public function getProductStatusCount(array $filter = []): array
    {
        unset($filter['status']);
        $match = ['deleted_at' => null];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['slug' => $regex]];
        }
        $pipeline = [
            ['$match' => $match],
            ['$group' => ['_id' => '$status', 'total' => ['$sum' => 1]]],
        ];
        $counts = [];
        foreach (DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)) as $row) {
            $counts[(string) ($row['_id'] ?? '')] = (int) ($row['total'] ?? 0);
        }
        return $counts;
    }

    /** Pipeline detail trả raw doc + join đầy đủ (dùng cho landing /product/{slug}). */
    public function getProductDetailByIdOrSlug(string $idOrSlug): ?array
    {
        $match = ['deleted_at' => null];
        if (MongoDBHelper::isObjectIdValid($idOrSlug)) {
            $match['$or'] = [
                ['_id' => BaseTransformer::normalizeId($idOrSlug)],
                ['slug' => $idOrSlug],
            ];
        } else {
            $match['slug'] = $idOrSlug;
        }

        $pipeline = [
            ['$match' => $match],
            ['$limit' => 1],
            ['$lookup' => [
                'from' => 'files',
                'let' => ['mediaIds' => ['$ifNull' => ['$media_file_ids', []]]],
                'pipeline' => [
                    ['$match' => ['$expr' => ['$in' => ['$_id', '$$mediaIds']]]],
                    ['$project' => ['_id' => 1, 'url' => 1, 'kind' => 1, 'name' => 1]],
                ],
                'as' => 'media',
            ]],
            ['$lookup' => [
                'from' => 'brands',
                'localField' => 'brand_id',
                'foreignField' => '_id',
                'as' => 'brand_full',
            ]],
            ['$addFields' => ['brand_full' => ['$first' => '$brand_full']]],
            ['$lookup' => [
                'from' => 'categories',
                'localField' => 'category_id',
                'foreignField' => '_id',
                'as' => 'category_full',
            ]],
            ['$addFields' => ['category_full' => ['$first' => '$category_full']]],
            ['$lookup' => [
                'from' => 'product_lines',
                'localField' => 'product_line_id',
                'foreignField' => '_id',
                'as' => 'product_line_full',
            ]],
            ['$addFields' => ['product_line_full' => ['$first' => '$product_line_full']]],
            ['$lookup' => [
                'from' => 'size_guides',
                'localField' => 'size_guide_id',
                'foreignField' => '_id',
                'as' => 'size_guide',
            ]],
            ['$addFields' => ['size_guide' => ['$first' => '$size_guide']]],
            ['$lookup' => [
                'from' => 'after_sales_policies',
                'localField' => 'after_sales_policy_id',
                'foreignField' => '_id',
                'as' => 'after_sales_policy',
            ]],
            ['$addFields' => ['after_sales_policy' => ['$first' => '$after_sales_policy']]],
        ];

        $result = collect(DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return $result ? (array) $result : null;
    }

    /** SP liên quan: same category + exclude id. */
    public function getRelatedProducts(string $categoryId, string $excludeId, int $limit = 8): Collection
    {
        $match = [
            'deleted_at' => null,
            'status' => Product::STATUS_ACTIVE,
            'category_ids' => BaseTransformer::normalizeId($categoryId),
        ];
        if (MongoDBHelper::isObjectIdValid($excludeId)) {
            $match['_id'] = ['$ne' => BaseTransformer::normalizeId($excludeId)];
        }
        $pipeline = [
            ['$match' => $match],
            ['$sort' => ['stats.sold_count' => -1, 'created_at' => -1]],
            ['$limit' => $limit],
            ['$lookup' => [
                'from' => 'files',
                'let' => ['mediaIds' => ['$ifNull' => ['$media_file_ids', []]]],
                'pipeline' => [['$match' => ['$expr' => ['$in' => ['$_id', '$$mediaIds']]]], ['$limit' => 1]],
                'as' => 'primary_media',
            ]],
            ['$addFields' => ['primary_media' => ['$first' => '$primary_media']]],
        ];
        return collect(DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Pipeline cho home: flag is_featured/is_best_seller/is_new. */
    public function getFeaturedByFlag(string $flag, int $limit = 12): Collection
    {
        $match = [
            'deleted_at' => null,
            'status' => Product::STATUS_ACTIVE,
            'flags.' . $flag => true,
        ];
        $pipeline = [
            ['$match' => $match],
            ['$sort' => ['stats.sold_count' => -1, 'created_at' => -1]],
            ['$limit' => $limit],
            ['$lookup' => [
                'from' => 'files',
                'let' => ['mediaIds' => ['$ifNull' => ['$media_file_ids', []]]],
                'pipeline' => [['$match' => ['$expr' => ['$in' => ['$_id', '$$mediaIds']]]], ['$limit' => 1]],
                'as' => 'primary_media',
            ]],
            ['$addFields' => ['primary_media' => ['$first' => '$primary_media']]],
        ];
        return collect(DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /**
     * Landing public list — filter category/audience/type/price + sort (newest|price_asc|price_desc|bestseller|featured).
     * Chỉ trả status=active + chưa xoá.
     */
    public function getPublicList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = ['deleted_at' => null, 'status' => Product::STATUS_ACTIVE];

        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['type']) && in_array($filter['type'], array_keys(Product::getAllType()), true)) {
            $match['type'] = $filter['type'];
        }
        if (!empty($filter['audience'])) {
            $match['audiences'] = (string) $filter['audience'];
        }
        if (!empty($filter['category_id']) && MongoDBHelper::isObjectIdValid($filter['category_id'])) {
            $match['category_ids'] = BaseTransformer::normalizeId($filter['category_id']);
        }
        if (!empty($filter['category_slug'])) {
            $match['category.slug'] = (string) $filter['category_slug'];
        }
        if (!empty($filter['brand_id']) && MongoDBHelper::isObjectIdValid($filter['brand_id'])) {
            $match['brand_id'] = BaseTransformer::normalizeId($filter['brand_id']);
        }
        if (!empty($filter['collection_id']) && MongoDBHelper::isObjectIdValid($filter['collection_id'])) {
            $match['collection_ids'] = BaseTransformer::normalizeId($filter['collection_id']);
        }
        if (!empty($filter['material'])) {
            $match['attrs'] = ['$elemMatch' => ['k' => 'material', 'v' => (string) $filter['material']]];
        }
        $priceMatch = [];
        if (isset($filter['price_min'])) {
            $priceMatch['$gte'] = (int) $filter['price_min'];
        }
        if (isset($filter['price_max'])) {
            $priceMatch['$lte'] = (int) $filter['price_max'];
        }
        if (!empty($priceMatch)) {
            $match['price_min'] = $priceMatch;
        }

        $sortMap = [
            'newest' => ['created_at' => -1],
            'price_asc' => ['price_min' => 1],
            'price_desc' => ['price_min' => -1],
            'bestseller' => ['stats.sold_count' => -1],
            'featured' => ['flags.is_featured' => -1, 'stats.sold_count' => -1],
        ];
        $sort = $sortMap[$filter['sort'] ?? 'newest'] ?? $sortMap['newest'];

        $pipeline = [
            ['$match' => $match],
            ['$lookup' => [
                'from' => 'files',
                'let' => ['mediaIds' => ['$ifNull' => ['$media_file_ids', []]]],
                'pipeline' => [['$match' => ['$expr' => ['$in' => ['$_id', '$$mediaIds']]]], ['$limit' => 1]],
                'as' => 'primary_media',
            ]],
            ['$addFields' => ['primary_media' => ['$first' => '$primary_media']]],
            ['$sort' => $sort + ['_id' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];

        return collect(DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getPublicTotal(array $filter = []): int
    {
        $match = ['deleted_at' => null, 'status' => Product::STATUS_ACTIVE];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['audience'])) {
            $match['audiences'] = (string) $filter['audience'];
        }
        if (!empty($filter['category_id']) && MongoDBHelper::isObjectIdValid($filter['category_id'])) {
            $match['category_ids'] = BaseTransformer::normalizeId($filter['category_id']);
        }
        if (!empty($filter['category_slug'])) {
            $match['category.slug'] = (string) $filter['category_slug'];
        }
        if (!empty($filter['brand_id']) && MongoDBHelper::isObjectIdValid($filter['brand_id'])) {
            $match['brand_id'] = BaseTransformer::normalizeId($filter['brand_id']);
        }
        if (!empty($filter['collection_id']) && MongoDBHelper::isObjectIdValid($filter['collection_id'])) {
            $match['collection_ids'] = BaseTransformer::normalizeId($filter['collection_id']);
        }
        if (!empty($filter['material'])) {
            $match['attrs'] = ['$elemMatch' => ['k' => 'material', 'v' => (string) $filter['material']]];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('products')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }
}
