<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\EmailMarketingTemplate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmailMarketingTemplateRepository extends BaseRepository implements EmailMarketingTemplateRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingTemplate { return EmailMarketingTemplate::where($conditions)->first(); }
    public function create(array $data): ?EmailMarketingTemplate { return EmailMarketingTemplate::create($data); }
    public function updateByConditions(array $conditions, array $dataUpdate): int { return EmailMarketingTemplate::where($conditions)->update($dataUpdate); }
    public function deleteByConditions(array $conditions): int { return EmailMarketingTemplate::where($conditions)->delete(); }

    public function getEmailMarketingTemplateList(array $filter = []): Collection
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
        return collect(DB::table('email_marketing_templates')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getEmailMarketingTemplateFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['name' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'name' => 1, 'subject' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('email_marketing_templates')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
