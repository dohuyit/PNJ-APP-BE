<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Post;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PostRepository extends BaseRepository implements PostRepositoryInterface
{
    public function getByConditions(array $conditions): ?Post
    {
        return Post::where($conditions)->first();
    }

    public function create(array $data): ?Post
    {
        return Post::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Post::where($conditions)->update($dataUpdate);
    }

    public function countByConditions(array $conditions): int
    {
        return Post::where($conditions)->count();
    }

    /** Pipeline: filter status/category/tag/query + lookup thumbnail/category + sort. */
    public function getPostList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = ['deleted_at' => null];

        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex], ['excerpt' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status']) && in_array($filter['status'], array_keys(Post::getAllStatus()), true)) {
            $match['status'] = $filter['status'];
        }
        if (!empty($filter['category_id']) && MongoDBHelper::isObjectIdValid($filter['category_id'])) {
            $match['category_ids'] = BaseTransformer::normalizeId($filter['category_id']);
        }
        if (!empty($filter['category_slug'])) {
            $match['category.slug'] = (string) $filter['category_slug'];
        }
        if (!empty($filter['tag'])) {
            $match['tags'] = (string) $filter['tag'];
        }
        if (isset($filter['is_featured'])) {
            $match['is_featured'] = (bool) $filter['is_featured'];
        }
        if (!empty($filter['published_from']) || !empty($filter['published_to'])) {
            $range = [];
            if (!empty($filter['published_from'])) {
                $range['$gte'] = (int) $filter['published_from'];
            }
            if (!empty($filter['published_to'])) {
                $range['$lte'] = (int) $filter['published_to'];
            }
            $match['published_at'] = $range;
        }

        $sortMap = [
            'latest' => ['published_at' => -1, 'created_at' => -1],
            'popular' => ['view_count' => -1],
            'featured' => ['is_featured' => -1, 'published_at' => -1],
        ];
        $sort = $sortMap[$filter['sort'] ?? 'latest'] ?? $sortMap['latest'];

        $pipeline = [
            ['$match' => $match],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'thumbnail_file_id',
                'foreignField' => '_id',
                'as' => 'thumbnail',
            ]],
            ['$addFields' => ['thumbnail' => ['$first' => '$thumbnail']]],
            ['$lookup' => [
                'from' => 'post_categories',
                'localField' => 'category_id',
                'foreignField' => '_id',
                'as' => 'category',
            ]],
            ['$addFields' => ['category' => ['$first' => '$category']]],
            ['$sort' => $sort + ['_id' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];

        return collect(DB::table('posts')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getPostTotal(array $filter = []): int
    {
        $match = ['deleted_at' => null];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['title' => $regex], ['excerpt' => $regex], ['slug' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['category_id']) && MongoDBHelper::isObjectIdValid($filter['category_id'])) {
            $match['category_ids'] = BaseTransformer::normalizeId($filter['category_id']);
        }
        if (!empty($filter['tag'])) {
            $match['tags'] = (string) $filter['tag'];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $result = collect(DB::table('posts')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) ($result->total ?? 0);
    }

    public function getPostDetail(string $idOrSlug): ?array
    {
        $match = ['deleted_at' => null];
        if (MongoDBHelper::isObjectIdValid($idOrSlug)) {
            $match['$or'] = [['_id' => BaseTransformer::normalizeId($idOrSlug)], ['slug' => $idOrSlug]];
        } else {
            $match['slug'] = $idOrSlug;
        }
        $pipeline = [
            ['$match' => $match],
            ['$limit' => 1],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'thumbnail_file_id',
                'foreignField' => '_id',
                'as' => 'thumbnail',
            ]],
            ['$addFields' => ['thumbnail' => ['$first' => '$thumbnail']]],
            ['$lookup' => [
                'from' => 'post_categories',
                'localField' => 'category_id',
                'foreignField' => '_id',
                'as' => 'category',
            ]],
            ['$addFields' => ['category' => ['$first' => '$category']]],
            ['$lookup' => [
                'from' => 'users',
                'localField' => 'author_admin_id',
                'foreignField' => '_id',
                'as' => 'author',
            ]],
            ['$addFields' => ['author' => ['$first' => '$author']]],
        ];
        $result = collect(DB::table('posts')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return $result ? (array) $result : null;
    }

    public function getRelatedPosts(string $categoryId, string $excludeId, int $limit = 3): Collection
    {
        $match = ['deleted_at' => null, 'status' => Post::STATUS_PUBLISHED];
        if (MongoDBHelper::isObjectIdValid($categoryId)) {
            $match['category_ids'] = BaseTransformer::normalizeId($categoryId);
        }
        if (MongoDBHelper::isObjectIdValid($excludeId)) {
            $match['_id'] = ['$ne' => BaseTransformer::normalizeId($excludeId)];
        }
        $pipeline = [
            ['$match' => $match],
            ['$sort' => ['published_at' => -1]],
            ['$limit' => $limit],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'thumbnail_file_id',
                'foreignField' => '_id',
                'as' => 'thumbnail',
            ]],
            ['$addFields' => ['thumbnail' => ['$first' => '$thumbnail']]],
        ];
        return collect(DB::table('posts')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getFeaturedPosts(int $limit = 5): Collection
    {
        $match = ['deleted_at' => null, 'status' => Post::STATUS_PUBLISHED, 'is_featured' => true];
        $pipeline = [
            ['$match' => $match],
            ['$sort' => ['published_at' => -1]],
            ['$limit' => $limit],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'thumbnail_file_id',
                'foreignField' => '_id',
                'as' => 'thumbnail',
            ]],
            ['$addFields' => ['thumbnail' => ['$first' => '$thumbnail']]],
            ['$lookup' => [
                'from' => 'post_categories',
                'localField' => 'category_id',
                'foreignField' => '_id',
                'as' => 'category',
            ]],
            ['$addFields' => ['category' => ['$first' => '$category']]],
        ];
        return collect(DB::table('posts')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
