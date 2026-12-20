<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\EmailMarketingUnsubscribe;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmailMarketingUnsubscribeRepository extends BaseRepository implements EmailMarketingUnsubscribeRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingUnsubscribe { return EmailMarketingUnsubscribe::where($conditions)->first(); }
    public function create(array $data): ?EmailMarketingUnsubscribe { return EmailMarketingUnsubscribe::create($data); }
    public function deleteByConditions(array $conditions): int { return EmailMarketingUnsubscribe::where($conditions)->delete(); }

    public function getEmailMarketingUnsubscribeList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['email' => $regex], ['reason' => $regex]];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 20));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['unsubscribed_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('email_marketing_unsubscribes')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getEmailMarketingUnsubscribeFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['email' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'email' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('email_marketing_unsubscribes')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getEmailMarketingUnsubscribeSummary(): array
    {
        $pipeline = [
            ['$group' => ['_id' => '$reason', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('email_marketing_unsubscribes')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['total' => 0, 'by_reason' => []];
        foreach ($rows as $r) {
            $key = $r['_id'] ?? 'unknown';
            $count = (int) $r['count'];
            $out['by_reason'][$key] = $count;
            $out['total'] += $count;
        }
        return $out;
    }
}
