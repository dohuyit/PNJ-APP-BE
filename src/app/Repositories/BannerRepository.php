<?php

namespace App\Repositories;

use App\Models\Banner;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BannerRepository extends BaseRepository implements BannerRepositoryInterface
{
    public function getByConditions(array $conditions): ?Banner
    {
        return Banner::where($conditions)->first();
    }

    public function create(array $data): ?Banner
    {
        return Banner::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return Banner::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return Banner::where($conditions)->delete();
    }

    /** Pipeline: filter + lookup files. */
    public function getBannerList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['position'])) {
            $match['position'] = (string) $filter['position'];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'image_desktop_file_id',
                'foreignField' => '_id',
                'as' => 'image_desktop',
            ]],
            ['$addFields' => ['image_desktop' => ['$first' => '$image_desktop']]],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'image_mobile_file_id',
                'foreignField' => '_id',
                'as' => 'image_mobile',
            ]],
            ['$addFields' => ['image_mobile' => ['$first' => '$image_mobile']]],
            ['$sort' => ['sort' => 1, '_id' => -1]],
        ];
        return collect(DB::table('banners')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    /** Public: active bây giờ ở 1 position. */
    public function getActiveByPosition(string $position, int $nowTs): Collection
    {
        $pipeline = [
            ['$match' => [
                'position' => $position,
                'status' => 'active',
                '$and' => [
                    ['$or' => [['start_at' => ['$lte' => $nowTs]], ['start_at' => null]]],
                    ['$or' => [['end_at' => ['$gte' => $nowTs]], ['end_at' => null]]],
                ],
            ]],
            ['$sort' => ['sort' => 1]],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'image_desktop_file_id',
                'foreignField' => '_id',
                'as' => 'image_desktop',
            ]],
            ['$addFields' => ['image_desktop' => ['$first' => '$image_desktop']]],
            ['$lookup' => [
                'from' => 'files',
                'localField' => 'image_mobile_file_id',
                'foreignField' => '_id',
                'as' => 'image_mobile',
            ]],
            ['$addFields' => ['image_mobile' => ['$first' => '$image_mobile']]],
        ];
        return collect(DB::table('banners')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
