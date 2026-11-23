<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Promotion;
use App\Repositories\PromotionRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\PromotionRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PromotionService
{
    protected PromotionRepositoryInterface $promotionRepository;

    public function __construct(PromotionRepositoryInterface $repo)
    {
        $this->promotionRepository = $repo;
    }

    public function getPromotionList(array $params): ListAggregate
    {
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) ? (int) $params['limit'] : 20;
        $items = $this->promotionRepository->getPromotionList($page, $limit, $params);
        $total = $this->promotionRepository->getPromotionTotal($params);
        $data = PromotionRepositoryTransformer::getPromotionList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function createPromotion(array $data): DataAggregate
    {
        $result = new DataAggregate();
        if (!empty($data['code']) && $this->promotionRepository->getByConditions(['code' => $data['code']])) {
            $result->setResultError(message: 'Mã KM đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $p = $this->promotionRepository->create([
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'description_html' => $data['description_html'] ?? null,
            'terms_url' => $data['terms_url'] ?? null,
            'type' => $data['type'] ?? Promotion::TYPE_PRODUCT_DISCOUNT,
            'scope' => (array) ($data['scope'] ?? []),
            'conditions' => (array) ($data['conditions'] ?? []),
            'actions' => (array) ($data['actions'] ?? []),
            'badge' => (array) ($data['badge'] ?? []),
            'priority' => (int) ($data['priority'] ?? 0),
            'stackable' => (bool) ($data['stackable'] ?? false),
            'usage_limit' => isset($data['usage_limit']) ? (int) $data['usage_limit'] : null,
            'used_count' => 0,
            'start_at' => isset($data['start_at']) ? (int) $data['start_at'] : $now,
            'end_at' => isset($data['end_at']) ? (int) $data['end_at'] : null,
            'status' => $data['status'] ?? Promotion::STATUS_DRAFT,
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$p) {
            $result->setResultError(message: 'Thêm mới KM thất bại');
            return $result;
        }
        $result->setResultSuccess(['promotion' => PromotionRepositoryTransformer::convertDetail($p)], 'Thêm mới KM thành công!');
        return $result;
    }

    public function updatePromotion(Promotion $p, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'description_html', 'terms_url'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('code', $data) && $data['code'] !== $p->code) {
            if (!empty($data['code']) && $this->promotionRepository->getByConditions(['code' => $data['code']])) {
                $result->setMessage('Mã KM đã tồn tại');
                return $result;
            }
            $updateData['code'] = $data['code'];
        }
        if (!empty($data['type']) && in_array($data['type'], array_keys(Promotion::getAllType()), true)) {
            $updateData['type'] = $data['type'];
        }
        foreach (['scope', 'conditions', 'actions', 'badge'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (array) $data[$col];
            }
        }
        if (array_key_exists('priority', $data)) {
            $updateData['priority'] = (int) $data['priority'];
        }
        if (array_key_exists('stackable', $data)) {
            $updateData['stackable'] = (bool) $data['stackable'];
        }
        if (array_key_exists('usage_limit', $data)) {
            $updateData['usage_limit'] = $data['usage_limit'] !== null ? (int) $data['usage_limit'] : null;
        }
        foreach (['start_at', 'end_at'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col] !== null ? (int) $data[$col] : null;
            }
        }
        if (!empty($data['status']) && in_array($data['status'], array_keys(Promotion::getAllStatus()), true)) {
            $updateData['status'] = $data['status'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_by'] = BaseTransformer::normalizeId((string) Auth::id());
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->promotionRepository->updateByConditions(['_id' => $p->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật KM thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật KM thành công!');
        return $result;
    }

    public function duplicatePromotion(Promotion $p): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $newCode = $p->code ? ($p->code . '_' . substr((string) $now, -5)) : null;
        $data = $p->toArray();
        unset($data['_id']);
        $data['name'] = ($p->name ?? '') . ' (Copy)';
        $data['code'] = $newCode;
        $data['status'] = Promotion::STATUS_DRAFT;
        $data['used_count'] = 0;
        $data['created_by'] = BaseTransformer::normalizeId((string) Auth::id());
        $data['created_at'] = $now;
        $data['updated_at'] = $now;
        $clone = $this->promotionRepository->create($data);
        if (!$clone) {
            $result->setResultError(message: 'Nhân bản KM thất bại');
            return $result;
        }
        $result->setResultSuccess(['promotion' => PromotionRepositoryTransformer::convertDetail($clone)], 'Nhân bản KM thành công!');
        return $result;
    }

    public function deletePromotion(Promotion $p): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->promotionRepository->deleteByConditions(['_id' => $p->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá KM thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá KM thành công!');
        return $result;
    }
}
