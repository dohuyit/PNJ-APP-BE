<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function getDashboardKpi(Request $request)
    {
        $params = $request->validate(['days' => 'nullable|integer|min:1|max:90']);
        $days = max(1, min(90, (int) ($params['days'] ?? 30)));
        return $this->responseSuccess($this->dashboardService->getDashboardKpi($days));
    }

    public function getRevenueSeries(Request $request)
    {
        $params = $request->validate(['days' => 'nullable|integer|min:1|max:90']);
        $days = max(1, min(90, (int) ($params['days'] ?? 30)));
        return $this->responseSuccess($this->dashboardService->getRevenueSeries($days));
    }

    public function getTopProducts(Request $request)
    {
        $params = $request->validate([
            'days' => 'nullable|integer|min:1|max:90',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);
        $days = max(1, min(90, (int) ($params['days'] ?? 30)));
        $limit = max(1, min(50, (int) ($params['limit'] ?? 10)));
        return $this->responseSuccess($this->dashboardService->getTopProducts($days, $limit));
    }

    public function getOrderStatusBreakdown()
    {
        return $this->responseSuccess($this->dashboardService->getOrderStatusBreakdown());
    }
}
