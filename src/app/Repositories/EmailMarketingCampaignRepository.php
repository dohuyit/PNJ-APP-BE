<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\EmailMarketingCampaign;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmailMarketingCampaignRepository extends BaseRepository implements EmailMarketingCampaignRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingCampaign { return EmailMarketingCampaign::where($conditions)->first(); }
    public function create(array $data): ?EmailMarketingCampaign { return EmailMarketingCampaign::create($data); }
    public function updateByConditions(array $conditions, array $dataUpdate): int { return EmailMarketingCampaign::where($conditions)->update($dataUpdate); }
    public function deleteByConditions(array $conditions): int { return EmailMarketingCampaign::where($conditions)->delete(); }

    public function getEmailMarketingCampaignList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['subject' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 20));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('email_marketing_campaigns')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getEmailMarketingCampaignStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex], ['subject' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('email_marketing_campaigns')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getEmailMarketingCampaignFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'subject' => 1, 'status' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('email_marketing_campaigns')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
