<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Repositories\PostRepositoryInterface;
use App\Services\V1\Commerce\PostService;
use App\Transformer\BaseTransformer;
use App\Transformer\PostRepositoryTransformer;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected PostService $service;
    protected PostRepositoryInterface $repo;

    public function __construct(PostService $service, PostRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getPostList(Request $request)
    {
        $result = $this->service->getPostList($request->only(
            'page', 'limit', 'query', 'status', 'category_id', 'category_slug', 'tag',
            'is_featured', 'published_from', 'published_to', 'sort'
        ));
        return $this->responseSuccess($result->getResult());
    }

    public function getPostDetail(string $idOrSlug)
    {
        $raw = $this->repo->getPostDetail($idOrSlug);
        if (!$raw) {
            return $this->responseFail(message: 'Bài viết không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['post' => PostRepositoryTransformer::toDetail($raw)]);
    }

    public function createPost(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:300',
            'slug' => 'nullable|string|max:300',
            'excerpt' => 'nullable|string|max:1000',
            'content_html' => 'nullable|string',
            'thumbnail_file_id' => 'nullable|string',
            'category_id' => 'nullable|string',
            'category_ids' => 'nullable|array',
            'tags' => 'nullable|array',
            'author_admin_id' => 'nullable|string',
            'related_product_ids' => 'nullable|array',
            'is_featured' => 'nullable|boolean',
            'status' => 'nullable|string|in:draft,scheduled,published',
            'published_at' => 'nullable|integer',
            'seo' => 'nullable|array',
        ]);
        $result = $this->service->createPost($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updatePost(string $_id, Request $request)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Bài viết không tồn tại', statusCode: 404);
        }
        $result = $this->service->updatePost($p, $request->all());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deletePost(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Bài viết không tồn tại', statusCode: 404);
        }
        $result = $this->service->deletePost($p);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Post
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id), 'deleted_at' => null]);
    }
}
