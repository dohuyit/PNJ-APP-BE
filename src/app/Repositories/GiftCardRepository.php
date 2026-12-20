<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\GiftCard;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GiftCardRepository extends BaseRepository implements GiftCardRepositoryInterface
{
    public function getByConditions(array $conditions): ?GiftCard
    {
        return GiftCard::where($conditions)->first();
    }

    public function create(array $data): ?GiftCard
    {
        return GiftCard::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return GiftCard::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return GiftCard::where($conditions)->delete();
    }

    public function getGiftCardList(array $filter = []): Collection
    {
        $match = $this->buildMatch($filter);
        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('gift_cards')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function countGiftCardList(array $filter = []): int
    {
        $match = $this->buildMatch($filter);
        $pipeline = [
            ['$match' => (object) $match],
            ['$count' => 'total'],
        ];
        $rows = collect(DB::table('gift_cards')->raw(fn($c) => $c->aggregate($pipeline)));
        return (int) ($rows->first()['total'] ?? 0);
    }

    public function getGiftCardStatusCount(array $filter = []): array
    {
        $match = $this->buildMatch($filter, excludeStatus: true);
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('gift_cards')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getGiftCardFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'code' => 1, 'status' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('gift_cards')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    private function buildMatch(array $filter, bool $excludeStatus = false): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['code' => $regex]];
        }
        if (!$excludeStatus && !empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        return $match;
    }
}
