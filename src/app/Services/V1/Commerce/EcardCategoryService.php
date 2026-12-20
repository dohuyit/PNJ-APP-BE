<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\EcardCategory;
use App\Repositories\EcardCategoryRepositoryInterface;
use App\Transformer\EcardCategoryRepositoryTransformer;
use Carbon\Carbon;

class EcardCategoryService
{
    protected EcardCategoryRepositoryInterface $ecardCategoryRepository;

    public function __construct(EcardCategoryRepositoryInterface $ecardCategoryRepository)
    {
        $this->ecardCategoryRepository = $ecardCategoryRepository;
    }

    public function getEcardCategoryList(array $params): ListAggregate
    {
        $items = $this->ecardCategoryRepository->getEcardCategoryList($params);
        $data = EcardCategoryRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createEcardCategory(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'code' => $data['code'] ?? null,
            'name' => $data['name'],
            'sort' => (int) ($data['sort'] ?? 0),
            'active_from' => isset($data['active_from']) ? (int) $data['active_from'] : null,
            'active_to' => isset($data['active_to']) ? (int) $data['active_to'] : null,
            'status' => $data['status'] ?? 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->ecardCategoryRepository->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới chủ đề thiệp thất bại');
            return $result;
        }
        $result->setResultSuccess(['ecard_category' => EcardCategoryRepositoryTransformer::convertDetail($e)], 'Thêm mới chủ đề thiệp thành công!');
        return $result;
    }

    public function updateEcardCategory(EcardCategory $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['code', 'name', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (array_key_exists('active_from', $data)) {
            $updateData['active_from'] = $data['active_from'] !== null ? (int) $data['active_from'] : null;
        }
        if (array_key_exists('active_to', $data)) {
            $updateData['active_to'] = $data['active_to'] !== null ? (int) $data['active_to'] : null;
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->ecardCategoryRepository->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật chủ đề thiệp thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật chủ đề thiệp thành công!');
        return $result;
    }

    public function deleteEcardCategory(EcardCategory $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->ecardCategoryRepository->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá chủ đề thiệp thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá chủ đề thiệp thành công!');
        return $result;
    }
}
