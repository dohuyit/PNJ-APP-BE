<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\PostAuthor\CreatePostAuthorRequest;
use App\Http\Requests\V1\Commerce\PostAuthor\UpdatePostAuthorRequest;
use App\Models\PostAuthor;
use App\Repositories\PostAuthorRepositoryInterface;
use App\Services\V1\Commerce\PostAuthorService;
use App\Transformer\BaseTransformer;
use App\Transformer\PostAuthorRepositoryTransformer;
use Illuminate\Http\Request;

class PostAuthorController extends Controller
{
    protected PostAuthorService $service;
    protected PostAuthorRepositoryInterface $repo;

    public function __construct(PostAuthorService $service, PostAuthorRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getPostAuthorList(Request $request)
    {
        $params = $request->validate([
            'page'   => 'nullable|integer|min:1',
            'limit'  => 'nullable|integer|min:1|max:200',
            'query'  => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
            'role'   => 'nullable|string|max:50',
        ]);
        $result = $this->service->getPostAuthorList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getPostAuthorStatusCount(Request $request)
    {
        $counts = $this->repo->getPostAuthorStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getPostAuthorFilter(Request $request)
    {
        $items = $this->repo->getPostAuthorFilter($request->only('query'));
        return $this->responseSuccess(['items' => $items->toArray()]);
    }

    public function getPostAuthorDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Tác giả không tồn tại', statusCode: 404);
        return $this->responseSuccess(['post_author' => PostAuthorRepositoryTransformer::convertDetail($e)]);
    }

    public function createPostAuthor(CreatePostAuthorRequest $request)
    {
        $data = $request->validated();
        $result = $this->service->createPostAuthor($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updatePostAuthor(string $_id, UpdatePostAuthorRequest $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Tác giả không tồn tại', statusCode: 404);
        $data = $request->validated();
        $result = $this->service->updatePostAuthor($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changePostAuthorStatus(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Tác giả không tồn tại', statusCode: 404);
        $status = (string) $request->input('status', '');
        $result = $this->service->changeStatus($e, $status);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deletePostAuthor(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Tác giả không tồn tại', statusCode: 404);
        $result = $this->service->deletePostAuthor($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?PostAuthor
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
