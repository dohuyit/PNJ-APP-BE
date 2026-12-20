<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Category\CreateCategoryRequest;
use App\Http\Requests\V1\Commerce\Category\UpdateCategoryRequest;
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

    public function createCategory(CreateCategoryRequest $request)
    {
        $data = $request->validated();
        $result = $this->categoryService->createCategory($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateCategory(string $_id, UpdateCategoryRequest $request)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Danh mục không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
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
