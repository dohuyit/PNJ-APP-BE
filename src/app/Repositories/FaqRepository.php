<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\Faq;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FaqRepository extends BaseRepository implements FaqRepositoryInterface
{
    public function getByConditions(array $conditions): ?Faq
    {
        return Faq::where($conditions)->first();
    }

    public function create(array $data): ?Faq
    {
        return Faq::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Faq::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Faq::where($conditions)->delete();
    }

    public function getFaqList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['question' => $regex]];
        }
        if (!empty($filter['group'])) {
            $match['group'] = (string) $filter['group'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$sort' => ['group' => 1, 'sort' => 1]],
        ];
        return collect(DB::table('faqs')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Public: group by `group`. */
    public function getPublicFaqGrouped(?string $query = null): Collection
    {
        $match = ['status' => 'active'];
        if (!empty($query)) {
            $regex = MongoDBHelper::safeRegex($query);
            $match['$or'] = [['question' => $regex], ['answer_html' => $regex]];
        }
        $pipeline = [
            ['$match' => $match],
            ['$sort' => ['group' => 1, 'sort' => 1]],
            ['$group' => [
                '_id' => '$group',
                'items' => ['$push' => ['question' => '$question', 'answer_html' => '$answer_html', 'sort' => '$sort']],
            ]],
        ];
        return collect(DB::table('faqs')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
