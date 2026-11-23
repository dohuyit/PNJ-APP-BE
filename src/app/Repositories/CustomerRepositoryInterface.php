<?php

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Support\Collection;

interface CustomerRepositoryInterface
{
    public function getByConditions(array $conditions): ?Customer;
    public function create(array $data): ?Customer;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function deleteByConditions(array $conditions): int;
    public function getCustomerList(int $page, int $limit, array $filter = []): Collection;
    public function getCustomerTotal(array $filter = []): int;
    public function getCustomerStatusCount(array $filter = []): array;
    public function countNewCustomersSince(int $sinceTs): int;
}
