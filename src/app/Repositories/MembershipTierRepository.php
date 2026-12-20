<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\MembershipTier;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MembershipTierRepository extends BaseRepository implements MembershipTierRepositoryInterface
{
    public function getByConditions(array $conditions): ?MembershipTier
    {
        return MembershipTier::where($conditions)->first();
    }

    public function create(array $data): ?MembershipTier
    {
        return MembershipTier::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return MembershipTier::where($conditions)->update($dataUpdate);
    }

    public function deleteByConditions(array $conditions): int
    {
        return MembershipTier::where($conditions)->delete();
    }

    public function getMembershipTierList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['code' => $regex]];
        }
        if (!empty($filter['code'])) {
            $match['code'] = (string) $filter['code'];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['sort' => 1, 'min_spent' => 1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('membership_tiers')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
