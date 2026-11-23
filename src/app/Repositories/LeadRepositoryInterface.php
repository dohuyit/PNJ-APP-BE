<?php

namespace App\Repositories;

use App\Models\Lead;
use Illuminate\Support\Collection;

interface LeadRepositoryInterface
{
    public function getByConditions(array $conditions): ?Lead;
    public function create(array $data): ?Lead;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function getLeadList(int $page, int $limit, array $filter = []): Collection;
    public function getLeadTotal(array $filter = []): int;
}
