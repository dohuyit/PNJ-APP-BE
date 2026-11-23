<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Store;
use App\Repositories\StoreRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\StoreRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class StoreService
{
    protected StoreRepositoryInterface $storeRepository;

    public function __construct(StoreRepositoryInterface $repo)
    {
        $this->storeRepository = $repo;
    }

    public function getStoreList(array $params): ListAggregate
    {
        $items = $this->storeRepository->getStoreList($params);
        $data = StoreRepositoryTransformer::getStoreList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: 1, perPage: count($data), total: count($data));
        return $result;
    }

    public function createStore(array $data): DataAggregate
    {
        $result = new DataAggregate();
        if (!empty($data['code']) && $this->storeRepository->getByConditions(['code' => $data['code']])) {
            $result->setResultError(message: 'Mã cửa hàng đã tồn tại');
            return $result;
        }
        $now = Carbon::now()->getTimestamp();
        $location = null;
        if (isset($data['lng']) && isset($data['lat'])) {
            $location = ['type' => 'Point', 'coordinates' => [(float) $data['lng'], (float) $data['lat']]];
        }
        $s = $this->storeRepository->create([
            'code' => $data['code'] ?? null,
            'name' => $data['name'],
            'type' => $data['type'] ?? Store::TYPE_STORE,
            'address' => $data['address'] ?? null,
            'province_code' => $data['province_code'] ?? null,
            'ward_code' => $data['ward_code'] ?? null,
            'region_code' => $data['region_code'] ?? null,
            'location' => $location,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'manager_admin_id' => BaseTransformer::normalizeId($data['manager_admin_id'] ?? null),
            'opening_hours' => (array) ($data['opening_hours'] ?? []),
            'services' => (array) ($data['services'] ?? []),
            'image_file_ids' => BaseTransformer::normalizeListId((array) ($data['image_file_ids'] ?? [])),
            'map_url' => $data['map_url'] ?? null,
            'accept_store_order' => (bool) ($data['accept_store_order'] ?? false),
            'status' => $data['status'] ?? Store::STATUS_ACTIVE,
            'sort' => (int) ($data['sort'] ?? 0),
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$s) {
            $result->setResultError(message: 'Thêm mới cửa hàng thất bại');
            return $result;
        }
        $result->setResultSuccess(['store' => ['id' => (string) $s->getId()]], 'Thêm mới cửa hàng thành công!');
        return $result;
    }

    public function updateStore(Store $s, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'type', 'address', 'province_code', 'ward_code', 'region_code', 'phone', 'email', 'map_url'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (array_key_exists('opening_hours', $data)) {
            $updateData['opening_hours'] = (array) $data['opening_hours'];
        }
        if (array_key_exists('services', $data)) {
            $updateData['services'] = (array) $data['services'];
        }
        if (array_key_exists('image_file_ids', $data)) {
            $updateData['image_file_ids'] = BaseTransformer::normalizeListId((array) $data['image_file_ids']);
        }
        if (array_key_exists('accept_store_order', $data)) {
            $updateData['accept_store_order'] = (bool) $data['accept_store_order'];
        }
        if (array_key_exists('status', $data)) {
            $updateData['status'] = (string) $data['status'];
        }
        if (array_key_exists('sort', $data)) {
            $updateData['sort'] = (int) $data['sort'];
        }
        if (isset($data['lng']) && isset($data['lat'])) {
            $updateData['location'] = ['type' => 'Point', 'coordinates' => [(float) $data['lng'], (float) $data['lat']]];
        }
        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_by'] = BaseTransformer::normalizeId((string) Auth::id());
        $updateData['updated_at'] = Carbon::now()->getTimestamp();
        $ok = $this->storeRepository->updateByConditions(['_id' => $s->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật cửa hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật cửa hàng thành công!');
        return $result;
    }

    public function deleteStore(Store $s): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $ok = $this->storeRepository->deleteByConditions(['_id' => $s->getId()]);
        if (!$ok) {
            $result->setMessage('Xoá cửa hàng thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá cửa hàng thành công!');
        return $result;
    }
}
