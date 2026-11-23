<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Repositories\StoreRepositoryInterface;
use App\Services\V1\Commerce\StoreService;
use App\Transformer\BaseTransformer;
use App\Transformer\StoreRepositoryTransformer;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    protected StoreService $service;
    protected StoreRepositoryInterface $repo;

    public function __construct(StoreService $service, StoreRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getStoreList(Request $request)
    {
        $result = $this->service->getStoreList($request->only('query', 'status', 'province_code', 'type', 'service', 'accept_store_order'));
        return $this->responseSuccess($result->getResult());
    }

    public function getProvinceList()
    {
        $items = $this->repo->getProvinceList();
        return $this->responseSuccess(['items' => StoreRepositoryTransformer::getProvinceList($items)]);
    }

    public function getStoreDetail(string $_id)
    {
        $s = $this->getById($_id);
        if (!$s) {
            return $this->responseFail(message: 'Cửa hàng không tồn tại', statusCode: 404);
        }
        $items = StoreRepositoryTransformer::getStoreList(collect([(array) $s->getAttributes()]));
        return $this->responseSuccess(['store' => $items[0] ?? null]);
    }

    public function createStore(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:200',
            'type' => 'nullable|string',
            'address' => 'nullable|string|max:300',
            'province_code' => 'nullable|string|max:20',
            'ward_code' => 'nullable|string|max:20',
            'region_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email',
            'manager_admin_id' => 'nullable|string',
            'opening_hours' => 'nullable|array',
            'services' => 'nullable|array',
            'image_file_ids' => 'nullable|array',
            'map_url' => 'nullable|string|max:500',
            'accept_store_order' => 'nullable|boolean',
            'status' => 'nullable|string|in:active,inactive,closed',
            'sort' => 'nullable|integer',
            'lng' => 'nullable|numeric',
            'lat' => 'nullable|numeric',
        ]);
        $result = $this->service->createStore($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateStore(string $_id, Request $request)
    {
        $s = $this->getById($_id);
        if (!$s) {
            return $this->responseFail(message: 'Cửa hàng không tồn tại', statusCode: 404);
        }
        $result = $this->service->updateStore($s, $request->all());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteStore(string $_id)
    {
        $s = $this->getById($_id);
        if (!$s) {
            return $this->responseFail(message: 'Cửa hàng không tồn tại', statusCode: 404);
        }
        $result = $this->service->deleteStore($s);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Store
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
