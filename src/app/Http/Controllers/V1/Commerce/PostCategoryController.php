<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use App\Repositories\PostCategoryRepositoryInterface;
use App\Services\V1\Commerce\PostCategoryService;
use App\Transformer\BaseTransformer;
use App\Transformer\PostCategoryRepositoryTransformer;
use Illuminate\Http\Request;

class PostCategoryController extends Controller
{
    protected PostCategoryService $postCategoryService;
    protected PostCategoryRepositoryInterface $postCategoryRepository;

    public function __construct(PostCategoryService $service, PostCategoryRepositoryInterface $repo)
    {
        $this->postCategoryService = $service;
        $this->postCategoryRepository = $repo;
    }

    public function getPostCategoryList()
    {
        $result = $this->postCategoryService->getPostCategoryList();
        return $this->responseSuccess($result->getResult());
    }

    public function getPostCategoryDetail(string $_id)
    {
        $c = $this->getPostCategoryById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Chuyên mục không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['post_category' => PostCategoryRepositoryTransformer::convertDetail($c)]);
    }

    public function createPostCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'parent_id' => 'nullable|string',
            'description' => 'nullable|string',
            'sort' => 'nullable|integer',
            'seo' => 'nullable|array',
        ]);
        $result = $this->postCategoryService->createPostCategory($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updatePostCategory(string $_id, Request $request)
    {
        $c = $this->getPostCategoryById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Chuyên mục không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'name' => 'nullable|string|max:200',
            'slug' => 'nullable|string|max:200',
            'parent_id' => 'nullable|string',
            'description' => 'nullable|string',
            'sort' => 'nullable|integer',
        ]);
        $result = $this->postCategoryService->updatePostCategory($c, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deletePostCategory(string $_id)
    {
        $c = $this->getPostCategoryById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Chuyên mục không tồn tại', statusCode: 404);
        }
        $result = $this->postCategoryService->deletePostCategory($c);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getPostCategoryById(string $_id): ?PostCategory
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->postCategoryRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
