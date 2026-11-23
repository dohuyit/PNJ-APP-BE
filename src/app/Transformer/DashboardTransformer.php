<?php

namespace App\Transformer;

use App\Models\Order;
use Illuminate\Support\Collection;

class DashboardTransformer
{
    public static function getRevenueSeries(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'date' => $it['_id'] ?? null,
                'revenue' => (int) ($it['revenue'] ?? 0),
                'order_count' => (int) ($it['order_count'] ?? 0),
            ];
        }
        return $result;
    }

    public static function getTopProducts(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'product_id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'name' => $it['name'] ?? null,
                'image_file_id' => BaseTransformer::convertIdToString($it['image_file_id'] ?? null),
                'total_qty' => (int) ($it['total_qty'] ?? 0),
                'total_revenue' => (int) ($it['total_revenue'] ?? 0),
            ];
        }
        return $result;
    }

    public static function getStatusBreakdown(Collection $items): array
    {
        $result = [];
        $statuses = Order::getAllStatus();
        foreach ($items as $it) {
            $code = $it['_id'] ?? null;
            $result[] = [
                'status' => $code,
                'status_label' => $statuses[$code ?? ''] ?? null,
                'total' => (int) ($it['total'] ?? 0),
            ];
        }
        return $result;
    }
}
