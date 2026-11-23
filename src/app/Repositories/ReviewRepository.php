<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Review;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    public function getByConditions(array $conditions): ?Review
    {
        return Review::where($conditions)->first();
    }

    public function create(array $data): ?Review
    {
        return Review::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Review::where($conditions)->update($dataUpdate);
    }

    public function getReviewList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = [];
        if (!empty($filter['status']) && in_array($filter['status'], array_keys(Review::getAllStatus()), true)) {
            $match['status'] = $filter['status'];
        }
        if (!empty($filter['product_id']) && MongoDBHelper::isObjectIdValid($filter['product_id'])) {
            $match['product_id'] = BaseTransformer::normalizeId($filter['product_id']);
        }
        if (!empty($filter['rating'])) {
            $match['rating'] = (int) $filter['rating'];
        }
        if (isset($filter['has_media'])) {
            $match['has_media'] = (bool) $filter['has_media'];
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
            ['$sort' => ['created_at' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];
        return collect(DB::table('reviews')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getReviewTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['product_id']) && MongoDBHelper::isObjectIdValid($filter['product_id'])) {
            $match['product_id'] = BaseTransformer::normalizeId($filter['product_id']);
        }
        if (!empty($filter['rating'])) {
            $match['rating'] = (int) $filter['rating'];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $r = collect(DB::table('reviews')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) (is_array($r) ? ($r['total'] ?? 0) : ($r->total ?? 0));
    }
}
