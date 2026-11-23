<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Support\Collection;

interface OrderRepositoryInterface
{
    public function getByConditions(array $conditions): ?Order;
    public function create(array $data): ?Order;
    public function updateByConditions(array $conditions, array $dataUpdate): int;
    public function countByConditions(array $conditions): int;
    public function getOrderList(int $page, int $limit, array $filter = []): Collection;
    public function getOrderTotal(array $filter = []): int;
    public function getOrderStatusCount(array $filter = []): array;
    public function getOrderDetail(string $idOrNo): ?array;
    public function getRevenueSeries(int $fromTs, int $toTs): Collection;
    public function getKpiAggregate(int $currentFrom, int $prevFrom, int $now): Collection;
    public function getTopSoldProducts(int $sinceTs, int $limit): Collection;
    public function getStatusBreakdown(): Collection;
}
