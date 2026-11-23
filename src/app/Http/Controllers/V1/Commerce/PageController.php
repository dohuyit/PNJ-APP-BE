<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Repositories\PageRepositoryInterface;
use App\Services\V1\Commerce\PageService;
use App\Transformer\BaseTransformer;
use App\Transformer\PageRepositoryTransformer;
use Illuminate\Http\Request;

class PageController extends Controller
{
    protected PageService $pageService;
    protected PageRepositoryInterface $pageRepository;

    public function __construct(PageService $pageService, PageRepositoryInterface $pageRepository)
    {
        $this->pageService = $pageService;
        $this->pageRepository = $pageRepository;
    }

    public function getPageList(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'type' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
        $result = $this->pageService->getPageList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getPageDetail(string $idOrSlug)
    {
        $p = MongoDBHelper::isObjectIdValid($idOrSlug)
            ? $this->pageRepository->getByConditions(['_id' => BaseTransformer::normalizeId($idOrSlug)])
            : $this->pageRepository->getByConditions(['slug' => $idOrSlug]);
        if (!$p) {
            return $this->responseFail(message: 'Trang không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['page' => PageRepositoryTransformer::convertDetail($p)]);
    }

    public function createPage(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:300',
            'slug' => 'nullable|string|max:300',
            'type' => 'nullable|string|in:about,guide,policy,service',
            'content_html' => 'nullable|string',
            'attachment_file_ids' => 'nullable|array',
            'seo' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);
        $result = $this->pageService->createPage($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updatePage(string $_id, Request $request)
    {
        $p = $this->getPageById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Trang không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'title' => 'nullable|string|max:300',
            'slug' => 'nullable|string|max:300',
            'type' => 'nullable|string|in:about,guide,policy,service',
            'content_html' => 'nullable|string',
            'attachment_file_ids' => 'nullable|array',
            'seo' => 'nullable|array',
            'sort' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);
        $result = $this->pageService->updatePage($p, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deletePage(string $_id)
    {
        $p = $this->getPageById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Trang không tồn tại', statusCode: 404);
        }
        $result = $this->pageService->deletePage($p);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getPageById(string $_id): ?Page
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->pageRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
