<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\AttributeSet;
use App\Repositories\AttributeSetRepositoryInterface;
use App\Transformer\AttributeSetRepositoryTransformer;
use App\Transformer\BaseTransformer;
use Carbon\Carbon;

class AttributeSetService
{
    protected AttributeSetRepositoryInterface $attributeSetRepository;

    public function __construct(AttributeSetRepositoryInterface $repo)
    {
        $this->attributeSetRepository = $repo;
    }

    public function getAttributeSetList(array $params): ListAggregate
    {
        $items = $this->attributeSetRepository->getAttributeSetList($params);
        $data = AttributeSetRepositoryTransformer::getAttributeSetList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createAttributeSet(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $attributes = [];
        foreach ((array) ($data['attributes'] ?? []) as $row) {
            $attributes[] = [
                'attribute_id' => BaseTransformer::normalizeId($row['attribute_id'] ?? null),
                'code' => $row['code'] ?? null,
                'required' => (bool) ($row['required'] ?? false),
                'sort' => (int) ($row['sort'] ?? 0),
            ];
        }
        $now = Carbon::now()->getTimestamp();
        $a = $this->attributeSetRepository->create([
            'name' => $data['name'],
            'attributes' => $attributes,
            'sort' => (int) ($data['sort'] ?? 0),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$a) {
            $result->setResultError(message: 'Thêm mới bộ thuộc tính thất bại');
            return $result;
        }
        $result->setResultSuccess(['attribute_set' => AttributeSetRepositoryTransformer::convertDetail($a)], 'Thêm mới thành công!');
        return $result;
    }

    public function updateAttributeSet(AttributeSet $a, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        if (array_key_exists('name', $data) && $data['name'] !== '') {
            $updateData['name'] = $data['name'];
        }
        if (array_key_exists('attributes', $data)) {
            $attributes = [];
            foreach ((array) $data['attributes'] as $row) {
                $attributes[] = [
                    'attribute_id' => BaseTransformer::normalizeId($row['attribute_id'] ?? null),
                    'code' => $row['code'] ?? null,
                    'required' => (bool) ($row['required'] ?? false),
                    'sort' => (int) ($row['sort'] ?? 0),
                ];
            }
            $updateData['attributes'] = $attributes;
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->attributeSetRepository->updateByConditions(['_id' => $a->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật thành công!');
        return $result;
    }

    public function deleteAttributeSet(AttributeSet $a): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->attributeSetRepository->deleteByConditions(['_id' => $a->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá thành công!');
        return $result;
    }
}
