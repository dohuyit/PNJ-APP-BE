<?php

namespace App\Transformer;

use App\Models\ActivityLog;
use Illuminate\Support\Collection;

class ActivityLogRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'admin_id' => BaseTransformer::convertIdToString($it['admin_id'] ?? null),
                'action' => $it['action'] ?? null,
                'subject_type' => $it['subject_type'] ?? null,
                'subject_id' => $it['subject_id'] ?? null,
                'ip' => $it['ip'] ?? null,
                'user_agent' => $it['user_agent'] ?? null,
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(ActivityLog $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'admin_id' => BaseTransformer::convertIdToString($e->getAdminId()),
            'action' => $e->getAction(),
            'subject_type' => $e->getSubjectType(),
            'subject_id' => $e->getSubjectId(),
            'changes' => $e->getChanges(),
            'ip' => $e->getIp(),
            'user_agent' => $e->getUserAgent(),
            'created_at' => $e->getCreatedAt(),
        ];
    }
}
