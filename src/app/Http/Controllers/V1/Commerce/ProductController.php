<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;
use App\Services\V1\Commerce\ProductService;
use App\Transformer\BaseTransformer;
use App\Transformer\ProductRepositoryTransformer;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductService $service;
    protected ProductRepositoryInterface $repo;

    public function __construct(ProductService $service, ProductRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getProductList(Request $request)
    {
        $params = $request->only(
            'page', 'limit', 'query', 'status', 'type', 'brand_id', 'product_line_id',
            'category_id', 'collection_id', 'audience', 'is_featured', 'is_best_seller',
            'is_new', 'price_min', 'price_max', 'sort_by', 'sort_dir'
        );
        $result = $this->service->getProductList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getProductStatusCount(Request $request)
    {
        $result = $this->service->getProductStatusCount($request->only('query'));
        return $this->responseSuccess($result->getData());
    }

    public function getProductDetail(string $_id)
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return $this->responseFail(message: 'ID không hợp lệ', statusCode: 400);
        }
        $raw = $this->repo->getProductDetailByIdOrSlug($_id);
        if (!$raw) {
            return $this->responseFail(message: 'Sản phẩm không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['product' => ProductRepositoryTransformer::toDetail($raw)]);
    }

    public function createProduct(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string|max:50',
            'display_code' => 'nullable|string|max:50',
            'name' => 'required|string|max:300',
            'slug' => 'nullable|string|max:300',
            'type' => 'nullable|string|in:jewelry,watch,diamond,gift,egift,collectible',
            'status' => 'nullable|string|in:draft,active,inactive,out_of_stock',
            'category_id' => 'nullable|string',
            'category_ids' => 'nullable|array',
            'brand_id' => 'nullable|string',
            'product_line_id' => 'nullable|string',
            'collection_ids' => 'nullable|array',
            'attribute_set_id' => 'nullable|string',
            'audiences' => 'nullable|array',
            'attrs' => 'nullable|array',
            'specs_display' => 'nullable|array',
            'variant_axis' => 'nullable|string',
            'variants' => 'nullable|array',
            'pricing_mode' => 'nullable|string|in:fixed,by_gold_rate',
            'pricing' => 'nullable|array',
            'price_note' => 'nullable|string',
            'card_note' => 'nullable|string',
            'media_file_ids' => 'nullable|array',
            'media_file_ids.*' => 'distinct|string',
            'short_description' => 'nullable|string',
            'description_html' => 'nullable|string',
            'after_sales_policy_id' => 'nullable|string',
            'faq_ids' => 'nullable|array',
            'size_guide_id' => 'nullable|string',
            'related_product_ids' => 'nullable|array',
            'set_product_ids' => 'nullable|array',
            'flags' => 'nullable|array',
            'certificate' => 'nullable|array',
            'seo' => 'nullable|array',
        ]);
        $result = $this->service->createProduct($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateProduct(string $_id, Request $request)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Sản phẩm không tồn tại', statusCode: 404);
        }
        if ($request->has('media_file_ids')) {
            $request->validate([
                'media_file_ids' => 'array',
                'media_file_ids.*' => 'distinct|string',
            ]);
        }
        $result = $this->service->updateProduct($p, $request->all());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeProductStatus(string $_id, Request $request)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Sản phẩm không tồn tại', statusCode: 404);
        }
        $status = (string) $request->input('status', '');
        $result = $this->service->changeStatus($p, $status);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteProduct(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Sản phẩm không tồn tại', statusCode: 404);
        }
        $result = $this->service->deleteProduct($p);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Product
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id), 'deleted_at' => null]);
    }
}
