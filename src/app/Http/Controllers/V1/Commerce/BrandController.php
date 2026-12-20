<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Brand\CreateBrandRequest;
use App\Http\Requests\V1\Commerce\Brand\UpdateBrandRequest;
use App\Models\Brand;
use App\Repositories\BrandRepositoryInterface;
use App\Services\V1\Commerce\BrandService;
use App\Transformer\BaseTransformer;
use App\Transformer\BrandRepositoryTransformer;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    protected BrandService $brandService;
    protected BrandRepositoryInterface $brandRepository;

    public function __construct(BrandService $brandService, BrandRepositoryInterface $brandRepository)
    {
        $this->brandService = $brandService;
        $this->brandRepository = $brandRepository;
    }

    public function getBrandList(Request $request)
    {
        $params = $request->only('page', 'limit', 'query', 'status', 'group', 'is_featured', 'sort_by', 'sort_dir');
        $result = $this->brandService->getBrandList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getBrandFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
            'group' => 'nullable|string|max:50',
        ]);
        $result = $this->brandService->getBrandFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getBrandDetail(string $_id)
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return $this->responseFail(message: 'Thương hiệu không tồn tại', statusCode: 404);
        }
        $joined = $this->brandRepository->getBrandDetailJoined(BaseTransformer::normalizeId($_id));
        if (!$joined) {
            return $this->responseFail(message: 'Thương hiệu không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['brand' => BrandRepositoryTransformer::convertDetailJoined($joined)]);
    }

    public function createBrand(CreateBrandRequest $request)
    {
        $data = $request->validated();
        $result = $this->brandService->createBrand($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateBrand(string $_id, UpdateBrandRequest $request)
    {
        $brand = $this->getBrandById($_id);
        if (!$brand) {
            return $this->responseFail(message: 'Thương hiệu không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->brandService->updateBrand($brand, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteBrand(string $_id)
    {
        $brand = $this->getBrandById($_id);
        if (!$brand) {
            return $this->responseFail(message: 'Thương hiệu không tồn tại', statusCode: 404);
        }
        $result = $this->brandService->deleteBrand($brand);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function reorderBrandList(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|string',
            'items.*.sort' => 'required|integer',
        ]);
        $result = $this->brandService->reorder($data['items']);
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getBrandById(string $_id): ?Brand
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->brandRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
