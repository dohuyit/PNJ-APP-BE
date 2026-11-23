<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Repositories\CategoryRepositoryInterface;
use App\Services\V1\Commerce\CategoryService;
use App\Transformer\BaseTransformer;
use App\Transformer\CategoryRepositoryTransformer;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;
    protected CategoryRepositoryInterface $categoryRepository;

    public function __construct(CategoryService $categoryService, CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryService = $categoryService;
        $this->categoryRepository = $categoryRepository;
    }

    public function getCategoryList(Request $request)
    {
        $params = $request->only('query', 'type', 'status', 'parent_id', 'only_root');
        $result = $this->categoryService->getCategoryList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getCategoryTree(Request $request)
    {
        $params = $request->only('type', 'status');
        $result = $this->categoryService->getCategoryTree($params);
        return $this->responseSuccess($result->getData());
    }

    public function getCategoryDetail(string $_id)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Danh mục không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['category' => CategoryRepositoryTransformer::convertDetail($c)]);
    }

    public function createCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'parent_id' => 'nullable|string',
            'type' => 'nullable|string|in:jewelry,watch,diamond,gift,egift,collectible',
            'audiences' => 'nullable|array',
            'icon_file_id' => 'nullable|string',
            'thumbnail_file_id' => 'nullable|string',
            'banner_file_ids' => 'nullable|array',
            'description' => 'nullable|string',
            'content_html' => 'nullable|string',
            'attribute_set_id' => 'nullable|string',
            'filter_codes' => 'nullable|array',
            'default_sort' => 'nullable|string',
            'size_guide_id' => 'nullable|string',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string|in:draft,active,inactive',
            'is_featured' => 'nullable|boolean',
            'seo' => 'nullable|array',
        ]);
        $result = $this->categoryService->createCategory($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateCategory(string $_id, Request $request)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Danh mục không tồn tại', statusCode: 404);
        }
        $data = $request->all();
        $result = $this->categoryService->updateCategory($c, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteCategory(string $_id)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Danh mục không tồn tại', statusCode: 404);
        }
        $result = $this->categoryService->deleteCategory($c);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Category
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->categoryRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
