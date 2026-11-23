<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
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

    public function getBrandDetail(string $_id)
    {
        $brand = $this->getBrandById($_id);
        if (!$brand) {
            return $this->responseFail(message: 'Thương hiệu không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['brand' => BrandRepositoryTransformer::convertDetail($brand)]);
    }

    public function createBrand(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:2000',
            'group' => 'nullable|string|max:50',
            'origin' => 'nullable|string|max:50',
            'is_new_badge' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'logo_file_id' => 'nullable|string',
            'cover_file_id' => 'nullable|string',
            'seo' => 'nullable|array',
        ]);
        $result = $this->brandService->createBrand($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateBrand(string $_id, Request $request)
    {
        $brand = $this->getBrandById($_id);
        if (!$brand) {
            return $this->responseFail(message: 'Thương hiệu không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'name' => 'nullable|string|max:200',
            'slug' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:2000',
            'group' => 'nullable|string|max:50',
            'origin' => 'nullable|string|max:50',
            'is_new_badge' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'logo_file_id' => 'nullable|string',
            'cover_file_id' => 'nullable|string',
            'seo' => 'nullable|array',
        ]);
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
