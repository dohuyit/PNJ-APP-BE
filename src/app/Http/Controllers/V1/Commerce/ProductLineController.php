<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\ProductLine;
use App\Repositories\ProductLineRepositoryInterface;
use App\Services\V1\Commerce\ProductLineService;
use App\Transformer\BaseTransformer;
use App\Transformer\ProductLineRepositoryTransformer;
use Illuminate\Http\Request;

class ProductLineController extends Controller
{
    protected ProductLineService $productLineService;
    protected ProductLineRepositoryInterface $productLineRepository;

    public function __construct(ProductLineService $service, ProductLineRepositoryInterface $repo)
    {
        $this->productLineService = $service;
        $this->productLineRepository = $repo;
    }

    public function getProductLineList(Request $request)
    {
        $params = $request->only('query', 'status', 'is_featured_home');
        $result = $this->productLineService->getProductLineList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getProductLineDetail(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Dòng hàng không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['product_line' => ProductLineRepositoryTransformer::convertDetail($p)]);
    }

    public function createProductLine(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'short_description' => 'nullable|string|max:500',
            'banner_file_id' => 'nullable|string',
            'is_featured_home' => 'nullable|boolean',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'seo' => 'nullable|array',
        ]);
        $result = $this->productLineService->createProductLine($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateProductLine(string $_id, Request $request)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Dòng hàng không tồn tại', statusCode: 404);
        }
        $result = $this->productLineService->updateProductLine($p, $request->all());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteProductLine(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Dòng hàng không tồn tại', statusCode: 404);
        }
        $result = $this->productLineService->deleteProductLine($p);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?ProductLine
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->productLineRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
