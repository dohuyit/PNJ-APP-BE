<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\MembershipTier;
use App\Repositories\MembershipTierRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\MembershipTierRepositoryTransformer;
use Carbon\Carbon;

class MembershipTierService
{
    protected MembershipTierRepositoryInterface $membershipTierRepository;

    public function __construct(MembershipTierRepositoryInterface $membershipTierRepository)
    {
        $this->membershipTierRepository = $membershipTierRepository;
    }

    public function getMembershipTierList(array $params): ListAggregate
    {
        $items = $this->membershipTierRepository->getMembershipTierList($params);
        $data = MembershipTierRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createMembershipTier(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $t = $this->membershipTierRepository->create([
            'code' => $data['code'] ?? null,
            'name' => $data['name'] ?? null,
            'min_spent' => isset($data['min_spent']) ? (int) $data['min_spent'] : null,
            'point_rate' => $data['point_rate'] ?? null,
            'benefits_html' => $data['benefits_html'] ?? null,
            'discount_pct' => $data['discount_pct'] ?? null,
            'card_file_id' => BaseTransformer::normalizeId($data['card_file_id'] ?? null),
            'sort' => (int) ($data['sort'] ?? 0),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$t) {
            $result->setResultError(message: 'Thêm mới hạng thẻ thất bại');
            return $result;
        }
        $result->setResultSuccess(['membership_tier' => MembershipTierRepositoryTransformer::convertDetail($t)], 'Thêm mới hạng thẻ thành công!');
        return $result;
    }

    public function updateMembershipTier(MembershipTier $t, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['code', 'name', 'benefits_html', 'point_rate', 'discount_pct'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('min_spent', $data)) {
            $updateData['min_spent'] = $data['min_spent'] === null ? null : (int) $data['min_spent'];
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (array_key_exists('card_file_id', $data)) {
            $updateData['card_file_id'] = BaseTransformer::normalizeId($data['card_file_id']);
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->membershipTierRepository->updateByConditions(['_id' => $t->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật hạng thẻ thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật hạng thẻ thành công!');
        return $result;
    }

    public function reorderMembershipTiers(array $orderedIds): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        foreach ($orderedIds as $i => $id) {
            $this->membershipTierRepository->updateByConditions(
                ['_id' => BaseTransformer::normalizeId((string) $id)],
                ['sort' => (int) $i, 'updated_at' => $now]
            );
        }
        $result->setResultSuccess('Sắp xếp hạng thẻ thành công!');
        return $result;
    }

    public function deleteMembershipTier(MembershipTier $t): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->membershipTierRepository->deleteByConditions(['_id' => $t->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá hạng thẻ thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá hạng thẻ thành công!');
        return $result;
    }
}
