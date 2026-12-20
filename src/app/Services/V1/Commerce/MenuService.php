<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Menu;
use App\Repositories\MenuRepositoryInterface;
use App\Transformer\MenuRepositoryTransformer;
use Carbon\Carbon;

class MenuService
{
    protected MenuRepositoryInterface $menuRepository;

    public function __construct(MenuRepositoryInterface $menuRepository)
    {
        $this->menuRepository = $menuRepository;
    }

    public function getMenuList(array $params): ListAggregate
    {
        $items = $this->menuRepository->getMenuList($params);
        $data = MenuRepositoryTransformer::getList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createMenu(array $data): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $payload = [
            'location' => $data['location'],
            'items' => (array) ($data['items'] ?? []),
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $e = $this->menuRepository->create($payload);
        if (!$e) {
            $result->setResultError(message: 'Thêm mới menu thất bại');
            return $result;
        }
        $result->setResultSuccess(['menu' => MenuRepositoryTransformer::convertDetail($e)], 'Thêm mới menu thành công!');
        return $result;
    }

    public function updateMenu(Menu $e, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        if (array_key_exists('location', $data)) {
            $updateData['location'] = $data['location'];
        }
        if (array_key_exists('items', $data)) {
            $updateData['items'] = (array) $data['items'];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->menuRepository->updateByConditions(['_id' => $e->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật menu thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật menu thành công!');
        return $result;
    }

    public function deleteMenu(Menu $e): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->menuRepository->deleteByConditions(['_id' => $e->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá menu thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá menu thành công!');
        return $result;
    }
}
