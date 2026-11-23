<?php

namespace App\Transformer;

use App\Models\ReturnRequest;
use Illuminate\Support\Collection;

class ReturnRequestRepositoryTransformer
{
    public static function getReturnRequestList(Collection $items): array
    {
        $result = [];
        $types = ReturnRequest::getAllType();
        $statuses = ReturnRequest::getAllStatus();
        foreach ($items as $it) {
            $order = $it['order'] ?? null;
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'order' => $order ? [
                    'id' => BaseTransformer::convertIdToString($order['_id'] ?? null),
                    'order_no' => $order['order_no'] ?? null,
                ] : null,
                'items' => $it['items'] ?? [],
                'type' => $it['type'] ?? null,
                'type_label' => $types[$it['type'] ?? ''] ?? null,
                'status' => $it['status'] ?? null,
                'status_label' => $statuses[$it['status'] ?? ''] ?? null,
                'refund_amount' => (int) ($it['refund_amount'] ?? 0),
                'refund_method' => $it['refund_method'] ?? null,
                'media' => $it['media'] ?? [],
                'created_at' => $it['created_at'] ?? null,
            ];
        }
        return $result;
    }
}
