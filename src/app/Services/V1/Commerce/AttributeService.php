<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Attribute;
use App\Repositories\AttributeRepositoryInterface;
use App\Transformer\AttributeRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AttributeService
{
    protected AttributeRepositoryInterface $attributeRepository;

    public function __construct(AttributeRepositoryInterface $repo)
    {
        $this->attributeRepository = $repo;
    }

    public function getAttributeList(array $params): ListAggregate
    {
        $items = $this->attributeRepository->getAttributeList($params);
        $data = AttributeRepositoryTransformer::getAttributeList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createAttribute(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $code = Str::slug($data['code'] ?? $data['name'], '_');
        if ($this->attributeRepository->getByConditions(['code' => $code])) {
            $result->setResultError(message: 'Mã thuộc tính đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $a = $this->attributeRepository->create([
            'code' => $code,
            'name' => $data['name'],
            'input_type' => $data['input_type'] ?? Attribute::INPUT_SELECT,
            'unit' => $data['unit'] ?? null,
            'options' => (array) ($data['options'] ?? []),
            'is_filterable' => (bool) ($data['is_filterable'] ?? false),
            'is_visible_on_detail' => (bool) ($data['is_visible_on_detail'] ?? true),
            'is_variant_axis' => (bool) ($data['is_variant_axis'] ?? false),
            'filter_display' => $data['filter_display'] ?? null,
            'sort' => (int) ($data['sort'] ?? 0),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$a) {
            $result->setResultError(message: 'Thêm mới thuộc tính thất bại');
            return $result;
        }
        $result->setResultSuccess(['attribute' => AttributeRepositoryTransformer::convertDetail($a)], 'Thêm mới thuộc tính thành công!');
        return $result;
    }

    public function updateAttribute(Attribute $a, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'unit', 'input_type', 'filter_display'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('options', $data)) {
            $updateData['options'] = (array) $data['options'];
        }
        foreach (['is_filterable', 'is_visible_on_detail', 'is_variant_axis'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (bool) $data[$col];
            }
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->attributeRepository->updateByConditions(['_id' => $a->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật thuộc tính thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật thuộc tính thành công!');
        return $result;
    }

    public function deleteAttribute(Attribute $a): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->attributeRepository->deleteByConditions(['_id' => $a->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá thuộc tính thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá thuộc tính thành công!');
        return $result;
    }
}
