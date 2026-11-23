<?php

namespace App\Transformer;

use App\Models\Order;
use Illuminate\Support\Collection;

class OrderRepositoryTransformer
{
    public static function getOrderList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $amounts = (array) ($item['amounts'] ?? []);
            $payment = (array) ($item['payment'] ?? []);
            $customer = $item['customer'] ?? null;
            $buyer = (array) ($item['buyer'] ?? []);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'order_no' => $item['order_no'] ?? null,
                'channel' => $item['channel'] ?? null,
                'channel_label' => Order::getAllChannel()[$item['channel'] ?? ''] ?? null,
                'buyer' => [
                    'full_name' => $buyer['full_name'] ?? null,
                    'phone' => $buyer['phone'] ?? null,
                    'email' => $buyer['email'] ?? null,
                ],
                'customer' => $customer ? [
                    'id' => BaseTransformer::convertIdToString($customer['_id'] ?? null),
                    'full_name' => $customer['full_name'] ?? null,
                    'phone' => $customer['phone'] ?? null,
                ] : null,
                'item_count' => (int) ($item['item_count'] ?? 0),
                'amounts' => [
                    'subtotal' => (int) ($amounts['subtotal'] ?? 0),
                    'discount' => (int) ($amounts['discount'] ?? 0),
                    'shipping_fee' => (int) ($amounts['shipping_fee'] ?? 0),
                    'grand_total' => (int) ($amounts['grand_total'] ?? 0),
                ],
                'payment' => [
                    'method_code' => $payment['method_code'] ?? null,
                    'status' => $payment['status'] ?? null,
                ],
                'status' => $item['status'] ?? null,
                'status_label' => Order::getAllStatus()[$item['status'] ?? ''] ?? null,
                'created_at' => $item['created_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function toDetail(array $raw): array
    {
        $customer = $raw['customer'] ?? null;
        $store = $raw['assigned_store'] ?? null;
        return [
            'id' => BaseTransformer::convertIdToString($raw['_id'] ?? null),
            'order_no' => $raw['order_no'] ?? null,
            'channel' => $raw['channel'] ?? null,
            'channel_label' => Order::getAllChannel()[$raw['channel'] ?? ''] ?? null,
            'buyer' => (array) ($raw['buyer'] ?? []),
            'customer' => $customer ? [
                'id' => BaseTransformer::convertIdToString($customer['_id'] ?? null),
                'full_name' => $customer['full_name'] ?? null,
                'phone' => $customer['phone'] ?? null,
                'email' => $customer['email'] ?? null,
            ] : null,
            'items' => (array) ($raw['items'] ?? []),
            'fulfillment' => (array) ($raw['fulfillment'] ?? []),
            'ecard' => (array) ($raw['ecard'] ?? []),
            'company_invoice' => (array) ($raw['company_invoice'] ?? []),
            'consents' => (array) ($raw['consents'] ?? []),
            'payment' => (array) ($raw['payment'] ?? []),
            'promotions_applied' => (array) ($raw['promotions_applied'] ?? []),
            'amounts' => (array) ($raw['amounts'] ?? []),
            'loyalty' => (array) ($raw['loyalty'] ?? []),
            'note' => $raw['note'] ?? null,
            'admin_note' => $raw['admin_note'] ?? null,
            'status' => $raw['status'] ?? null,
            'status_label' => Order::getAllStatus()[$raw['status'] ?? ''] ?? null,
            'status_history' => (array) ($raw['status_history'] ?? []),
            'assigned_store' => $store ? [
                'id' => BaseTransformer::convertIdToString($store['_id'] ?? null),
                'name' => $store['name'] ?? null,
                'code' => $store['code'] ?? null,
            ] : null,
            'cancel_reason' => $raw['cancel_reason'] ?? null,
            'cancelled_at' => $raw['cancelled_at'] ?? null,
            'completed_at' => $raw['completed_at'] ?? null,
            'created_at' => $raw['created_at'] ?? null,
            'updated_at' => $raw['updated_at'] ?? null,
        ];
    }
}
