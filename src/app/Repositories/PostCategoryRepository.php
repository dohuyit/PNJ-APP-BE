<?php

namespace App\Repositories;

use App\Models\PostCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PostCategoryRepository extends BaseRepository implements PostCategoryRepositoryInterface
{
    public function getByConditions(array $conditions): ?PostCategory
    {
        return PostCategory::where($conditions)->first();
    }

    public function create(array $data): ?PostCategory
    {
        return PostCategory::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return PostCategory::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return PostCategory::where($conditions)->delete();
    }

    /** Pipeline: count posts published per category. */
    public function getPostCategoryList(): Collection
    {
        $pipeline = [
            ['$lookup' => [
                'from' => 'posts',
                'let' => ['catId' => '$_id'],
                'pipeline' => [
                    ['$match' => [
                        '$expr' => ['$in' => ['$$catId', ['$ifNull' => ['$category_ids', []]]]],
                        'deleted_at' => null,
                        'status' => 'published',
                    ]],
                    ['$count' => 'total'],
                ],
                'as' => 'post_count',
            ]],
            ['$addFields' => ['post_count' => ['$ifNull' => [['$first' => '$post_count.total'], 0]]]],
            ['$sort' => ['sort' => 1, 'name' => 1]],
        ];
        return collect(DB::table('post_categories')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
