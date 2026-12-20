<?php

namespace App\Repositories;

use App\Helpers\MongoDBHelper;
use App\Models\EInvoice;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EInvoiceRepository extends BaseRepository implements EInvoiceRepositoryInterface
{
    public function getByConditions(array $conditions): ?EInvoice
    {
        return EInvoice::where($conditions)->first();
    }

    public function create(array $data): ?EInvoice
    {
        return EInvoice::create($data);
    }

    public function updateByConditions(array $conditions, array $dataUpdate): int
    {
        return EInvoice::where($conditions)->update($dataUpdate);
    }

    public function getEInvoiceList(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['invoice_no' => $regex], ['tax_code' => $regex], ['company_name' => $regex]];
        }
        if (!empty($filter['status'])) {
            $match['status'] = (string) $filter['status'];
        }
        if (!empty($filter['provider'])) {
            $match['provider'] = (string) $filter['provider'];
        }
        if (!empty($filter['buyer_type'])) {
            $match['buyer_type'] = (string) $filter['buyer_type'];
        }
        if (!empty($filter['order_id']) && MongoDBHelper::isObjectIdValid($filter['order_id'])) {
            $match['order_id'] = new \MongoDB\BSON\ObjectId((string) $filter['order_id']);
        }

        $page    = max(1, (int) ($filter['page']  ?? 1));
        $perPage = max(1, (int) ($filter['limit'] ?? 10));

        $pipeline = [
            ['$match' => (object) $match],
            ['$sort'  => ['created_at' => -1]],
            ['$skip'  => ($page - 1) * $perPage],
            ['$limit' => $perPage],
        ];
        return collect(DB::table('e_invoices')->raw(fn($c) => $c->aggregate($pipeline)));
    }

    public function getEInvoiceStatusCount(array $filter = []): array
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['invoice_no' => $regex], ['tax_code' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1]]],
        ];
        $rows = collect(DB::table('e_invoices')->raw(fn($c) => $c->aggregate($pipeline)));
        $out = ['all' => 0];
        foreach ($rows as $r) {
            $out[$r['_id'] ?? 'unknown'] = (int) $r['count'];
            $out['all'] += (int) $r['count'];
        }
        return $out;
    }

    public function getEInvoiceFilter(array $filter = []): Collection
    {
        $match = [];
        if (!empty($filter['query'])) {
            $regex = MongoDBHelper::safeRegex($filter['query']);
            $match['$or'] = [['invoice_no' => $regex], ['tax_code' => $regex]];
        }
        $pipeline = [
            ['$match' => (object) $match],
            ['$project' => ['_id' => 1, 'invoice_no' => 1, 'tax_code' => 1, 'status' => 1]],
            ['$limit' => 50],
        ];
        return collect(DB::table('e_invoices')->raw(fn($c) => $c->aggregate($pipeline)));
    }
}
