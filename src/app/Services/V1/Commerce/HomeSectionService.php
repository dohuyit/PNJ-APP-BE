<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\HomeSection;
use App\Repositories\HomeSectionRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\HomeSectionRepositoryTransformer;
use Carbon\Carbon;

class HomeSectionService
{
    protected HomeSectionRepositoryInterface $homeSectionRepository;

    public function __construct(HomeSectionRepositoryInterface $homeSectionRepository)
    {
        $this->homeSectionRepository = $homeSectionRepository;
    }

    public function getHomeSectionList(array $params): ListAggregate
    {
        $items = $this->homeSectionRepository->getHomeSectionList($params);
        $data = HomeSectionRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $page    = max(1, (int) ($params['page']  ?? 1));
        $perPage = max(1, (int) ($params['limit'] ?? 10));
        $result->setMeta(page: $page, perPage: $perPage, total: count($data));
        return $result;
    }

    public function createHomeSection(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $s = $this->homeSectionRepository->create([
            'type' => $data['type'] ?? null,
            'title' => $data['title'] ?? null,
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => $data['status'] ?? 'draft',
            'config' => (array) ($data['config'] ?? []),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$s) {
            $result->setResultError(message: 'Thêm mới khối trang chủ thất bại');
            return $result;
        }
        $result->setResultSuccess(['home_section' => HomeSectionRepositoryTransformer::convertDetail($s)], 'Thêm mới khối trang chủ thành công!');
        return $result;
    }

    public function updateHomeSection(HomeSection $s, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['type', 'title', 'status'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (array_key_exists('config', $data)) {
            $updateData['config'] = (array) $data['config'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->homeSectionRepository->updateByConditions(['_id' => $s->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật khối trang chủ thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật khối trang chủ thành công!');
        return $result;
    }

    public function changeStatus(HomeSection $s, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!$status) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $ok = $this->homeSectionRepository->updateByConditions(
            ['_id' => $s->getId()],
            ['status' => $status, 'updated_at' => Carbon::now()->getTimestamp()]
        );
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function reorderHomeSections(array $order): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        // FE sends `order` as an ordered list of ids; index = sort position.
        foreach ($order as $i => $id) {
            $this->homeSectionRepository->updateByConditions(
                ['_id' => BaseTransformer::normalizeId((string) $id)],
                ['sort' => (int) $i, 'updated_at' => $now]
            );
        }
        $result->setResultSuccess('Sắp xếp khối trang chủ thành công!');
        return $result;
    }

    public function deleteHomeSection(HomeSection $s): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->homeSectionRepository->deleteByConditions(['_id' => $s->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá khối trang chủ thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá khối trang chủ thành công!');
        return $result;
    }
}
