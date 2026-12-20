<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\EmailMarketingAudience;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmailMarketingAudienceRepository extends BaseRepository implements EmailMarketingAudienceRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingAudience { return EmailMarketingAudience::where($conditions)->first(); }
    public function create(array $data): ?EmailMarketingAudience { return EmailMarketingAudience::create($data); }
    public function updateByConditions(array $conditions, array $dataUpdate): int { return EmailMarketingAudience::where($conditions)->update($dataUpdate); }
    public function deleteByConditions(array $conditions): int { return EmailMarketingAudience::where($conditions)->delete(); }

    public function getEmailMarketingAudienceList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 20));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('email_marketing_audiences')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
