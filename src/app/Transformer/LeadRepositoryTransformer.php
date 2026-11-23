<?php

namespace App\Transformer;

use App\Models\Lead;
use Illuminate\Support\Collection;

class LeadRepositoryTransformer
{
    public static function getLeadList(Collection $items): array
    {
        $result = [];
        $types = Lead::getAllType();
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'type' => $it['type'] ?? null,
                'type_label' => $types[$it['type'] ?? ''] ?? null,
                'full_name' => $it['full_name'] ?? null,
                'phone' => $it['phone'] ?? null,
                'email' => $it['email'] ?? null,
                'company' => $it['company'] ?? null,
                'message' => $it['message'] ?? null,
                'product_id' => BaseTransformer::convertIdToString($it['product_id'] ?? null),
                'store_id' => BaseTransformer::convertIdToString($it['store_id'] ?? null),
                'status' => $it['status'] ?? null,
                'assigned_admin_id' => BaseTransformer::convertIdToString($it['assigned_admin_id'] ?? null),
                'source_url' => $it['source_url'] ?? null,
                'created_at' => $it['created_at'] ?? null,
            ];
        }
        return $result;
    }

    public static function convertDetail(Lead $l): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($l->getId()),
            'type' => $l->getType(),
            'full_name' => $l->getFullName(),
            'phone' => $l->getPhone(),
            'email' => $l->getEmail(),
            'company' => $l->getCompany(),
            'message' => $l->getMessage(),
            'product_id' => BaseTransformer::convertIdToString($l->getProductId()),
            'store_id' => BaseTransformer::convertIdToString($l->getStoreId()),
            'status' => $l->getStatus(),
            'assigned_admin_id' => BaseTransformer::convertIdToString($l->getAssignedAdminId()),
            'notes' => $l->getNotes(),
            'source_url' => $l->getSourceUrl(),
            'created_at' => $l->getCreatedAt(),
        ];
    }
}
