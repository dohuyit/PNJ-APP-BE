<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\EmailMarketingAudience;
use App\Repositories\EmailMarketingAudienceRepositoryInterface;
use App\Transformer\EmailMarketingAudienceRepositoryTransformer;
use Carbon\Carbon;

class EmailMarketingAudienceService
{
    protected EmailMarketingAudienceRepositoryInterface $repo;

    public function __construct(EmailMarketingAudienceRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getEmailMarketingAudienceList(array $params): ListAggregate
    {
        $items = $this->repo->getEmailMarketingAudienceList($params);
        $data = EmailMarketingAudienceRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 20));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createEmailMarketingAudience(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'name' => $data['name'],
            'criteria' => (array) ($data['criteria'] ?? []),
            'estimated_count' => (int) ($data['estimated_count'] ?? 0),
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới danh sách đối tượng thất bại');
            return $result;
        }
        $result->setResultSuccess(['audience' => EmailMarketingAudienceRepositoryTransformer::convertDetail($e)], 'Thêm mới danh sách đối tượng thành công!');
        return $result;
    }

    public function updateEmailMarketingAudience(EmailMarketingAudience $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        if (array_key_exists('name', $data)) $updateData['name'] = $data['name'];
        if (array_key_exists('criteria', $data)) $updateData['criteria'] = (array) $data['criteria'];
        if (array_key_exists('estimated_count', $data)) $updateData['estimated_count'] = (int) $data['estimated_count'];
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật danh sách đối tượng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật danh sách đối tượng thành công!');
        return $result;
    }

    public function deleteEmailMarketingAudience(EmailMarketingAudience $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá danh sách đối tượng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá danh sách đối tượng thành công!');
        return $result;
    }
}
