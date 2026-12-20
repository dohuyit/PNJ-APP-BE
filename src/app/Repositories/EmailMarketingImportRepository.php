<?php

namespace App\Repositories;

use App\Models\EmailMarketingImport;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmailMarketingImportRepository extends BaseRepository implements EmailMarketingImportRepositoryInterface
{
    public function getByConditions(array $conditions): ?EmailMarketingImport { return EmailMarketingImport::where($conditions)->first(); }
    public function create(array $data): ?EmailMarketingImport { return EmailMarketingImport::create($data); }
    public function updateByConditions(array $conditions, array $dataUpdate): int { return EmailMarketingImport::where($conditions)->update($dataUpdate); }
    public function deleteByConditions(array $conditions): int { return EmailMarketingImport::where($conditions)->delete(); }

    public function getEmailMarketingImportList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['type'])) {
            $match['type'] = (string) $filter['type'];
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 20));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('email_marketing_imports')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
