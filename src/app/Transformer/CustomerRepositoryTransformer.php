<?php

namespace App\Transformer;

use App\Models\Customer;
use Illuminate\Support\Collection;

class CustomerRepositoryTransformer
{
    public static function getCustomerList(Collection $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $tier = $item['tier'] ?? null;
            $membership = (array) ($item['membership'] ?? []);
            $stats = (array) ($item['stats'] ?? []);
            $result[] = [
                'id' => BaseTransformer::convertIdToString($item['_id'] ?? null),
                'code' => $item['code'] ?? null,
                'full_name' => $item['full_name'] ?? null,
                'email' => $item['email'] ?? null,
                'phone' => $item['phone'] ?? null,
                'salutation' => $item['salutation'] ?? null,
                'gender' => $item['gender'] ?? null,
                'birthday' => $item['birthday'] ?? null,
                'source' => $item['source'] ?? null,
                'tags' => $item['tags'] ?? [],
                'status' => $item['status'] ?? null,
                'status_label' => Customer::getAllStatus()[$item['status'] ?? ''] ?? null,
                'membership' => [
                    'tier_code' => $membership['tier_code'] ?? null,
                    'tier_name' => $tier['name'] ?? null,
                    'points' => (int) ($membership['points'] ?? 0),
                    'lifetime_spent' => (int) ($membership['lifetime_spent'] ?? 0),
                ],
                'stats' => [
                    'order_count' => (int) ($stats['order_count'] ?? 0),
                    'total_spent' => (int) ($stats['total_spent'] ?? 0),
                    'last_order_at' => $stats['last_order_at'] ?? null,
                ],
                'last_login_at' => $item['last_login_at'] ?? null,
                'created_at' => $item['created_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Customer $c): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($c->getId()),
            'code' => $c->code ?? null,
            'full_name' => $c->full_name ?? null,
            'email' => $c->email ?? null,
            'phone' => $c->phone ?? null,
            'salutation' => $c->salutation ?? null,
            'gender' => $c->gender ?? null,
            'birthday' => $c->birthday ?? null,
            'avatar_file_id' => BaseTransformer::convertIdToString($c->avatar_file_id ?? null),
            'addresses' => $c->addresses ?? [],
            'company_invoice' => $c->company_invoice ?? [],
            'membership' => $c->membership ?? [],
            'marketing_opt_in' => (bool) ($c->marketing_opt_in ?? false),
            'stats' => $c->stats ?? [],
            'tags' => $c->tags ?? [],
            'source' => $c->source ?? null,
            'note' => $c->note ?? null,
            'status' => $c->status ?? null,
            'last_login_at' => $c->last_login_at ?? null,
            'created_at' => $c->created_at ?? null,
        ];
    }
}
