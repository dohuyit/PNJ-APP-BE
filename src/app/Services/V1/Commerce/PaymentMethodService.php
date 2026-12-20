<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\PaymentMethod;
use App\Repositories\PaymentMethodRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\PaymentMethodRepositoryTransformer;
use Carbon\Carbon;

class PaymentMethodService
{
    protected PaymentMethodRepositoryInterface $repo;

    public function __construct(PaymentMethodRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getPaymentMethodList(array $params): ListAggregate
    {
        $items = $this->repo->getPaymentMethodList($params);
        $data = PaymentMethodRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createPaymentMethod(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'code' => $data['code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'logo_file_id' => BaseTransformer::normalizeId($data['logo_file_id'] ?? null),
            'gateway' => $data['gateway'] ?? null,
            'config' => (array) ($data['config'] ?? []),
            'min_amount' => isset($data['min_amount']) ? (int) $data['min_amount'] : null,
            'max_amount' => isset($data['max_amount']) ? (int) $data['max_amount'] : null,
            'allowed_fulfillment' => (array) ($data['allowed_fulfillment'] ?? []),
            'notice_html' => $data['notice_html'] ?? null,
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? PaymentMethod::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới phương thức thanh toán thất bại');
            return $result;
        }
        $result->setResultSuccess(['payment_method' => PaymentMethodRepositoryTransformer::convertDetail($e)], 'Thêm mới phương thức thanh toán thành công!');
        return $result;
    }

    public function updatePaymentMethod(PaymentMethod $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['code', 'name', 'description', 'gateway', 'notice_html', 'status'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        if (array_key_exists('logo_file_id', $data)) {
            $updateData['logo_file_id'] = BaseTransformer::normalizeId($data['logo_file_id'] ?: null);
        }
        if (array_key_exists('config', $data)) {
            $updateData['config'] = (array) $data['config'];
        }
        foreach (['min_amount', 'max_amount', 'sort'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = (int) $data[$col];
        }
        if (array_key_exists('allowed_fulfillment', $data)) {
            $updateData['allowed_fulfillment'] = (array) $data['allowed_fulfillment'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->repo->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật phương thức thanh toán thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật phương thức thanh toán thành công!');
        return $result;
    }

    public function changeStatus(PaymentMethod $e, string $status): ErrorCodeAggregate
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

    public function reorder(array $order): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        foreach ($order as $idx => $id) {
            if (!$id) continue;
            $this->repo->updateByConditions(
                ['_id' => BaseTransformer::normalizeId((string) $id)],
                ['sort' => (int) $idx, 'updated_at' => $now]
            );
        }
        $result->setResultSuccess('Sắp xếp phương thức thanh toán thành công!');
        return $result;
    }

    public function deletePaymentMethod(PaymentMethod $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá phương thức thanh toán thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá phương thức thanh toán thành công!');
        return $result;
    }
}
