<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\EmailMarketingTemplate;
use App\Repositories\EmailMarketingTemplateRepositoryInterface;
use App\Transformer\EmailMarketingTemplateRepositoryTransformer;
use Carbon\Carbon;

class EmailMarketingTemplateService
{
    protected EmailMarketingTemplateRepositoryInterface $repo;

    public function __construct(EmailMarketingTemplateRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getEmailMarketingTemplateList(array $params): ListAggregate
    {
        $items = $this->repo->getEmailMarketingTemplateList($params);
        $data = EmailMarketingTemplateRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 20));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createEmailMarketingTemplate(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'name' => $data['name'],
            'subject' => $data['subject'] ?? null,
            'html' => $data['html'] ?? null,
            'status' => $data['status'] ?? 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới mẫu email thất bại');
            return $result;
        }
        $result->setResultSuccess(['template' => EmailMarketingTemplateRepositoryTransformer::convertDetail($e)], 'Thêm mới mẫu email thành công!');
        return $result;
    }

    public function updateEmailMarketingTemplate(EmailMarketingTemplate $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'subject', 'html', 'status'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật mẫu email thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật mẫu email thành công!');
        return $result;
    }

    public function deleteEmailMarketingTemplate(EmailMarketingTemplate $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá mẫu email thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá mẫu email thành công!');
        return $result;
    }
}
