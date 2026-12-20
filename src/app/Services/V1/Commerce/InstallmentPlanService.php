<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\InstallmentPlan;
use App\Repositories\InstallmentPlanRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\InstallmentPlanRepositoryTransformer;
use Carbon\Carbon;

class InstallmentPlanService
{
    protected InstallmentPlanRepositoryInterface $repo;

    public function __construct(InstallmentPlanRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getInstallmentPlanList(array $params): ListAggregate
    {
        $items = $this->repo->getInstallmentPlanList($params);
        $data = InstallmentPlanRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total   = $this->repo->countInstallmentPlanList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        return $result;
    }

    public function createInstallmentPlan(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'provider' => $data['provider'] ?? null,
            'bank_code' => $data['bank_code'] ?? null,
            'months' => (array) ($data['months'] ?? []),
            'interest_rate' => $data['interest_rate'] ?? null,
            'fee_pct' => $data['fee_pct'] ?? null,
            'min_order_amount' => isset($data['min_order_amount']) ? (int) $data['min_order_amount'] : null,
            'applies_to' => (array) ($data['applies_to'] ?? []),
            'excluded_category_ids' => BaseTransformer::normalizeListId((array) ($data['excluded_category_ids'] ?? [])),
            'start_at' => isset($data['start_at']) ? (int) $data['start_at'] : null,
            'end_at' => isset($data['end_at']) ? (int) $data['end_at'] : null,
            'status' => $data['status'] ?? InstallmentPlan::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới kế hoạch trả góp thất bại');
            return $result;
        }
        $result->setResultSuccess(['installment_plan' => InstallmentPlanRepositoryTransformer::convertDetail($e)], 'Thêm mới kế hoạch trả góp thành công!');
        return $result;
    }

    public function updateInstallmentPlan(InstallmentPlan $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['provider', 'bank_code', 'interest_rate', 'fee_pct', 'status'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        if (array_key_exists('months', $data)) {
            $updateData['months'] = (array) $data['months'];
        }
        if (array_key_exists('min_order_amount', $data)) {
            $updateData['min_order_amount'] = $data['min_order_amount'] !== null ? (int) $data['min_order_amount'] : null;
        }
        if (array_key_exists('applies_to', $data)) {
            $updateData['applies_to'] = (array) $data['applies_to'];
        }
        if (array_key_exists('excluded_category_ids', $data)) {
            $updateData['excluded_category_ids'] = BaseTransformer::normalizeListId((array) $data['excluded_category_ids']);
        }
        if (array_key_exists('start_at', $data)) {
            $updateData['start_at'] = $data['start_at'] !== null ? (int) $data['start_at'] : null;
        }
        if (array_key_exists('end_at', $data)) {
            $updateData['end_at'] = $data['end_at'] !== null ? (int) $data['end_at'] : null;
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật kế hoạch trả góp thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật kế hoạch trả góp thành công!');
        return $result;
    }

    public function changeStatus(InstallmentPlan $e, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->repo->updateByConditions(
            ['_id' => $e->getId()],
            ['status' => $status, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function deleteInstallmentPlan(InstallmentPlan $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá kế hoạch trả góp thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá kế hoạch trả góp thành công!');
        return $result;
    }
}
