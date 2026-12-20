<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Region;
use App\Repositories\RegionRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\RegionRepositoryTransformer;
use Carbon\Carbon;

class RegionService
{
    protected RegionRepositoryInterface $regionRepository;

    public function __construct(RegionRepositoryInterface $regionRepository)
    {
        $this->regionRepository = $regionRepository;
    }

    public function getRegionList(array $params): ListAggregate
    {
        $items = $this->regionRepository->getRegionList($params);
        $data = RegionRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page = max(1, (int) ($params['page'] ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $total = $this->regionRepository->countRegionList($params);
        $result->setMeta(page: $page, perPage: $perPage, total: $total);
        return $result;
    }

    public function getRegionFilter(array $params): ListAggregate
    {
        $items = $this->regionRepository->getRegionFilter($params);
        $data = RegionRepositoryTransformer::getFilter($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createRegion(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $r = $this->regionRepository->create([
            'code' => $data['code'],
            'name' => $data['name'],
            'province_codes' => (array) ($data['province_codes'] ?? []),
            'banner_file_id' => BaseTransformer::normalizeId($data['banner_file_id'] ?? null),
            'sort' => (int) ($data['sort'] ?? 0),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$r) {
            $result->setResultError(message: 'Thêm mới vùng thất bại');
            return $result;
        }
        $result->setResultSuccess(['region' => RegionRepositoryTransformer::convertDetail($r)], 'Thêm mới vùng thành công!');
        return $result;
    }

    public function updateRegion(Region $r, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['code', 'name'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('province_codes', $data)) {
            $updateData['province_codes'] = (array) $data['province_codes'];
        }
        if (array_key_exists('banner_file_id', $data)) {
            $updateData['banner_file_id'] = BaseTransformer::normalizeId($data['banner_file_id']);
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->regionRepository->updateByConditions(['_id' => $r->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật vùng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật vùng thành công!');
        return $result;
    }

    public function deleteRegion(Region $r): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->regionRepository->deleteByConditions(['_id' => $r->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá vùng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá vùng thành công!');
        return $result;
    }
}
