<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\UrlRedirect;
use App\Repositories\UrlRedirectRepositoryInterface;
use App\Services\V1\Commerce\UrlRedirectService;
use App\Transformer\BaseTransformer;
use App\Transformer\UrlRedirectRepositoryTransformer;
use Illuminate\Http\Request;

class UrlRedirectController extends Controller
{
    protected UrlRedirectService $urlRedirectService;
    protected UrlRedirectRepositoryInterface $urlRedirectRepository;

    public function __construct(UrlRedirectService $urlRedirectService, UrlRedirectRepositoryInterface $urlRedirectRepository)
    {
        $this->urlRedirectService = $urlRedirectService;
        $this->urlRedirectRepository = $urlRedirectRepository;
    }

    public function getUrlRedirectList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|in:active,inactive',
            'code' => 'nullable|integer|in:301,302,307,308',
        ]);
        $result = $this->urlRedirectService->getUrlRedirectList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getUrlRedirectStatusCount(Request $request)
    {
        $counts = $this->urlRedirectRepository->getUrlRedirectStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getUrlRedirectFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->urlRedirectService->getUrlRedirectFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getUrlRedirectDetail(string $_id)
    {
        $u = $this->getUrlRedirectById($_id);
        if (!$u) {
            return $this->responseFail(message: 'Chuyển hướng không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['urlRedirect' => UrlRedirectRepositoryTransformer::convertDetail($u)]);
    }

    public function createUrlRedirect(Request $request)
    {
        $data = $request->validate([
            'from_path' => 'required|string|max:500',
            'to_path' => 'required|string|max:500',
            'code' => 'nullable|integer|in:301,302,307,308',
            'is_active' => 'nullable|boolean',
            'status' => 'nullable|string|in:active,inactive',
        ]);
        $result = $this->urlRedirectService->createUrlRedirect($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateUrlRedirect(string $_id, Request $request)
    {
        $u = $this->getUrlRedirectById($_id);
        if (!$u) {
            return $this->responseFail(message: 'Chuyển hướng không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'from_path' => 'nullable|string|max:500',
            'to_path' => 'nullable|string|max:500',
            'code' => 'nullable|integer|in:301,302,307,308',
            'is_active' => 'nullable|boolean',
            'status' => 'nullable|string|in:active,inactive',
        ]);
        $result = $this->urlRedirectService->updateUrlRedirect($u, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeUrlRedirectStatus(string $_id, Request $request)
    {
        $u = $this->getUrlRedirectById($_id);
        if (!$u) {
            return $this->responseFail(message: 'Chuyển hướng không tồn tại', statusCode: 404);
        }
        $status = (string) $request->input('status', '');
        $result = $this->urlRedirectService->changeStatus($u, $status);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteUrlRedirect(string $_id)
    {
        $u = $this->getUrlRedirectById($_id);
        if (!$u) {
            return $this->responseFail(message: 'Chuyển hướng không tồn tại', statusCode: 404);
        }
        $result = $this->urlRedirectService->deleteUrlRedirect($u);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getUrlRedirectById(string $_id): ?UrlRedirect
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->urlRedirectRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
