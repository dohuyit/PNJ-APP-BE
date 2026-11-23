<?php

namespace App\Services\V1\Commerce;

use App\Repositories\CustomerRepositoryInterface;
use App\Repositories\OrderRepositoryInterface;
use App\Transformer\DashboardTransformer;
use Carbon\Carbon;

class DashboardService
{
    protected OrderRepositoryInterface $orderRepository;
    protected CustomerRepositoryInterface $customerRepository;

    public function __construct(OrderRepositoryInterface $orderRepository, CustomerRepositoryInterface $customerRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->customerRepository = $customerRepository;
    }

    public function getDashboardKpi(int $days): array
    {
        $now = Carbon::now()->getTimestamp();
        $from = Carbon::now()->subDays($days)->getTimestamp();
        $prevFrom = Carbon::now()->subDays($days * 2)->getTimestamp();

        $counts = $this->orderRepository->getKpiAggregate($from, $prevFrom, $now);
        $current = $counts->firstWhere('_id', 'current');
        $prev = $counts->firstWhere('_id', 'prev');
        $curRev = (int) ($current['revenue'] ?? 0);
        $prevRev = (int) ($prev['revenue'] ?? 0);

        return [
            'range_days' => $days,
            'revenue' => [
                'current' => $curRev,
                'previous' => $prevRev,
                'delta_pct' => $prevRev > 0 ? round((($curRev - $prevRev) / $prevRev) * 100, 2) : null,
            ],
            'orders' => [
                'current' => (int) ($current['order_count'] ?? 0),
                'previous' => (int) ($prev['order_count'] ?? 0),
            ],
            'aov' => (int) ($current['aov'] ?? 0),
            'new_customers' => $this->customerRepository->countNewCustomersSince($from),
        ];
    }

    public function getRevenueSeries(int $days): array
    {
        $from = Carbon::now()->subDays($days)->getTimestamp();
        $to = Carbon::now()->getTimestamp();
        $items = $this->orderRepository->getRevenueSeries($from, $to);
        return ['items' => DashboardTransformer::getRevenueSeries($items)];
    }

    public function getTopProducts(int $days, int $limit): array
    {
        $from = Carbon::now()->subDays($days)->getTimestamp();
        $items = $this->orderRepository->getTopSoldProducts($from, $limit);
        return ['items' => DashboardTransformer::getTopProducts($items)];
    }

    public function getOrderStatusBreakdown(): array
    {
        $items = $this->orderRepository->getStatusBreakdown();
        return ['items' => DashboardTransformer::getStatusBreakdown($items)];
    }
}
