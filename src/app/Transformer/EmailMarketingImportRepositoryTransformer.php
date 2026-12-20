<?php

namespace App\Transformer;

use App\Models\EmailMarketingImport;
use Illuminate\Support\Collection;

class EmailMarketingImportRepositoryTransformer
{
    public static function getList(Collection $items): array
    {
        $result = [];
        foreach ($items as $it) {
            $result[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'type' => $it['type'] ?? null,
                'status' => $it['status'] ?? null,
                'total' => (int) ($it['total'] ?? 0),
                'processed' => (int) ($it['processed'] ?? 0),
                'failed' => (int) ($it['failed'] ?? 0),
                'file_id' => BaseTransformer::convertIdToString($it['file_id'] ?? null),
                'created_at' => isset($it['created_at']) ? (int) $it['created_at'] : null,
                'updated_at' => isset($it['updated_at']) ? (int) $it['updated_at'] : null,
            ];
        }
        return $result;
    }

    public static function convertDetail(EmailMarketingImport $e): array
    {
        return [
            'id' => BaseTransformer::convertIdToString($e->getId()),
            'type' => $e->getType(),
            'status' => $e->getStatus(),
            'total' => $e->getTotal(),
            'processed' => $e->getProcessed(),
            'failed' => $e->getFailed(),
            'file_id' => BaseTransformer::convertIdToString($e->getFileId()),
            'created_at' => $e->getCreatedAt(),
            'updated_at' => $e->getUpdatedAt(),
        ];
    }
}
