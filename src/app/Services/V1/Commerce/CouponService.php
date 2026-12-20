<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Coupon;
use App\Repositories\CouponRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\CouponRepositoryTransformer;
use Carbon\Carbon;

class CouponService
{
    protected CouponRepositoryInterface $repo;

    public function __construct(CouponRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getCouponList(array $params): ListAggregate
    {
        $items = $this->repo->getCouponList($params);
        $data = CouponRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total   = $this->repo->countCouponList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        $result->setStatusCount($this->repo->getCouponStatusCount($params));
        return $result;
    }

    public function createCoupon(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'code' => isset($data['code']) ? mb_strtoupper((string) $data['code']) : null,
            'promotion_id' => BaseTransformer::normalizeId($data['promotion_id'] ?? null),
            'type' => $data['type'] ?? Coupon::TYPE_PUBLIC,
            'customer_id' => BaseTransformer::normalizeId($data['customer_id'] ?? null),
            'usage_limit_total' => isset($data['usage_limit_total']) ? (int) $data['usage_limit_total'] : null,
            'usage_limit_per_customer' => isset($data['usage_limit_per_customer']) ? (int) $data['usage_limit_per_customer'] : null,
            'used_count' => 0,
            'is_listed' => (bool) ($data['is_listed'] ?? false),
            'start_at' => isset($data['start_at']) ? (int) $data['start_at'] : null,
            'end_at' => isset($data['end_at']) ? (int) $data['end_at'] : null,
            'status' => $data['status'] ?? Coupon::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->repo->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới coupon thất bại');
            return $result;
        }
        $result->setResultSuccess(['coupon' => CouponRepositoryTransformer::convertDetail($e)], 'Thêm mới coupon thành công!');
        return $result;
    }

    public function updateCoupon(Coupon $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['type', 'status'] as $col) {
            if (array_key_exists($col, $data)) $updateData[$col] = $data[$col];
        }
        if (array_key_exists('code', $data)) {
            $updateData['code'] = $data['code'] ? mb_strtoupper((string) $data['code']) : null;
        }
        if (array_key_exists('promotion_id', $data)) {
            $updateData['promotion_id'] = BaseTransformer::normalizeId($data['promotion_id']);
        }
        if (array_key_exists('customer_id', $data)) {
            $updateData['customer_id'] = BaseTransformer::normalizeId($data['customer_id']);
        }
        if (array_key_exists('usage_limit_total', $data)) {
            $updateData['usage_limit_total'] = $data['usage_limit_total'] !== null ? (int) $data['usage_limit_total'] : null;
        }
        if (array_key_exists('usage_limit_per_customer', $data)) {
            $updateData['usage_limit_per_customer'] = $data['usage_limit_per_customer'] !== null ? (int) $data['usage_limit_per_customer'] : null;
        }
        if (array_key_exists('is_listed', $data)) {
            $updateData['is_listed'] = (bool) $data['is_listed'];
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
            $result->setMessage('Cập nhật coupon thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật coupon thành công!');
        return $result;
    }

    public function changeStatus(Coupon $e, string $status): ErrorCodeAggregate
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

    public function duplicateCoupon(Coupon $e): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        // TODO: business logic — generate a unique code (e.g. source code + "-COPY-xxxx"); ensure uniqueness in DB.
        $newCode = mb_strtoupper((string) $e->getCode()) . '-COPY-' . substr((string) $now, -6);
        $payload = [
            'code' => $newCode,
            'promotion_id' => $e->getPromotionId(),
            'type' => $e->getType(),
            'customer_id' => $e->getCustomerId(),
            'usage_limit_total' => $e->getUsageLimitTotal(),
            'usage_limit_per_customer' => $e->getUsageLimitPerCustomer(),
            'used_count' => 0,
            'is_listed' => $e->getIsListed(),
            'start_at' => $e->getStartAt(),
            'end_at' => $e->getEndAt(),
            'status' => Coupon::STATUS_INACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $new = $this->repo->create($payload);
        if (!$new) {
            $result->setResultError(message: 'Nhân bản coupon thất bại');
            return $result;
        }
        $result->setResultSuccess(['coupon' => CouponRepositoryTransformer::convertDetail($new)], 'Nhân bản coupon thành công!');
        return $result;
    }

    public function deleteCoupon(Coupon $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->repo->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá coupon thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá coupon thành công!');
        return $result;
    }
}
