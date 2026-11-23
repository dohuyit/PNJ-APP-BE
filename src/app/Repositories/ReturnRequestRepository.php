<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\ReturnRequest;
use App\Transformer\BaseTransformer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReturnRequestRepository extends BaseRepository implements ReturnRequestRepositoryInterface
{
    public function getByConditions(array $conditions): ?ReturnRequest
    {
        return ReturnRequest::where($conditions)->first();
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return ReturnRequest::where($conditions)->update($dataUpdate);
    }

    public function getReturnRequestList(int $page, int $limit, array $filter = []): Collection
    {
        $offset = ($page - 1) * $limit;
        $match = [];
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        if (!empty($filter['order_id']) && MongoDBHelper::isObjectIdValid($filter['order_id'])) {
            $match['order_id'] = BaseTransformer::normalizeId($filter['order_id']);
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$lookup' => [
                'from' => 'orders',
                'localField' => 'order_id',
                'foreignField' => '_id',
                'as' => 'order',
            ]],
            ['$addFields' => ['order' => ['$first' => '$order']]],
            ['$sort' => ['created_at' => -1]],
            ['$skip' => $offset],
            ['$limit' => $limit],
        ];
        return collect(DB::table('return_requests')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getReturnRequestTotal(array $filter = []): int
    {
        $match = [];
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }
        $pipeline = [['$match' => (object) $match], ['$count' => 'total']];
        $r = collect(DB::table('return_requests')->raw(fn($c) => $c->aggregate($pipeline)))->first();
        return (int) (is_array($r) ? ($r['total'] ?? 0) : ($r->total ?? 0));
    }
}
