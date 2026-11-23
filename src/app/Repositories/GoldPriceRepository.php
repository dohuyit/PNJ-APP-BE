<?php

namespace App\Repositories;

use App\Models\GoldPrice;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GoldPriceRepository extends BaseRepository implements GoldPriceRepositoryInterface
{
    public function create(array $data): ?GoldPrice
    {
        return GoldPrice::create($data);
    }

    /** Pipeline: giá mới nhất mỗi gold_type trong region. */
    public function getCurrentByRegion(string $regionCode): Collection
    {
        $pipeline = [
            ['$match' => ['meta.region_code' => $regionCode]],
            ['$sort' => ['ts' => -1]],
            ['$group' => [
                '_id' => '$meta.gold_type_code',
                'ts' => ['$first' => '$ts'],
                'buy' => ['$first' => '$buy'],
                'sell' => ['$first' => '$sell'],
                'unit' => ['$first' => '$unit'],
            ]],
            ['$sort' => ['_id' => 1]],
        ];
        return collect(DB::table('gold_prices')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Pipeline: history theo region+goldType trong khoảng [from,to], 1 điểm/ngày. */
    public function getHistory(string $regionCode, string $goldTypeCode, int $fromTs, int $toTs): Collection
    {
        $pipeline = [
            ['$match' => [
                'meta.region_code' => $regionCode,
                'meta.gold_type_code' => $goldTypeCode,
                'ts' => ['$gte' => $fromTs, '$lte' => $toTs],
            ]],
            ['$addFields' => [
                'day' => ['$dateToString' => [
                    'format' => '%Y-%m-%d',
                    'date' => ['$toDate' => ['$multiply' => ['$ts', 1000]]],
                ]],
            ]],
            ['$sort' => ['ts' => -1]],
            ['$group' => [
                '_id' => '$day',
                'ts' => ['$first' => '$ts'],
                'buy' => ['$first' => '$buy'],
                'sell' => ['$first' => '$sell'],
            ]],
            ['$sort' => ['_id' => 1]],
        ];
        return collect(DB::table('gold_prices')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
