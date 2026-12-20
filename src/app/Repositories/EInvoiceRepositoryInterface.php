<?php

namespace App\Repositories;

use App\Models\EInvoice;
use Illuminate\Support\Collection;

interface EInvoiceRepositoryInterface
{
    public function getByConditions(array $conditions): ?EInvoice;
    public function create(array $data): ?EInvoice;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getEInvoiceList(array $filter = []): Collection;
    public function getEInvoiceStatusCount(array $filter = []): array;
    public function getEInvoiceFilter(array $filter = []): Collection;
}
