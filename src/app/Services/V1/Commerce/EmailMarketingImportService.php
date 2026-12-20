<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Models\EmailMarketingImport;
use App\Repositories\EmailMarketingImportRepositoryInterface;
use App\Transformer\EmailMarketingImportRepositoryTransformer;
use Carbon\Carbon;

class EmailMarketingImportService
{
    protected EmailMarketingImportRepositoryInterface $repo;

    public function __construct(EmailMarketingImportRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function createEmailMarketingImport(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        // TODO: wire importer — enqueue a job that parses $data['file_id'] and writes rows.
        $payload = [
            'type' => $data['type'] ?? 'customers',
            'status' => EmailMarketingImport::STATUS_PENDING,
            'total' => (int) ($data['total'] ?? 0),
            'processed' => 0,
            'failed' => 0,
            'file_id' => $data['file_id'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Tạo lệnh nhập thất bại');
            return $result;
        }
        $result->setResultSuccess(['import' => EmailMarketingImportRepositoryTransformer::convertDetail($e)], 'Tạo lệnh nhập thành công!');
        return $result;
    }

    public function updateEmailMarketingImport(EmailMarketingImport $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['type', 'status', 'file_id'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        foreach (['total', 'processed', 'failed'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = (int) $data[$col];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật lệnh nhập thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật lệnh nhập thành công!');
        return $result;
    }
}
