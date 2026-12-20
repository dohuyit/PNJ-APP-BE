<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\LandingPage\CreateLandingPageRequest;
use App\Http\Requests\V1\Commerce\LandingPage\UpdateLandingPageRequest;
use App\Models\LandingPage;
use App\Repositories\LandingPageRepositoryInterface;
use App\Services\V1\Commerce\LandingPageService;
use App\Transformer\BaseTransformer;
use App\Transformer\LandingPageRepositoryTransformer;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    protected LandingPageService $landingPageService;
    protected LandingPageRepositoryInterface $landingPageRepository;

    public function __construct(LandingPageService $landingPageService, LandingPageRepositoryInterface $landingPageRepository)
    {
        $this->landingPageService = $landingPageService;
        $this->landingPageRepository = $landingPageRepository;
    }

    public function getLandingPageList(Request $request)
    {
        $params = $request->validate([
            'page'   => 'nullable|integer|min:1',
            'limit'  => 'nullable|integer|min:1|max:200',
            'query'  => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->landingPageService->getLandingPageList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getLandingPageStatusCount(Request $request)
    {
        $counts = $this->landingPageRepository->getLandingPageStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getLandingPageDetail(string $_id)
    {
        // FE accepts both ObjectId and slug.
        $p = MongoDBHelper::isObjectIdValid($_id)
            ? $this->landingPageRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)])
            : $this->landingPageRepository->getByConditions(['slug' => $_id]);
        if (!$p) {
            return $this->responseFail(message: 'Landing page không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['landing_page' => LandingPageRepositoryTransformer::convertDetail($p)]);
    }

    public function createLandingPage(CreateLandingPageRequest $request)
    {
        $data = $request->validated();
        $result = $this->landingPageService->createLandingPage($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateLandingPage(string $_id, UpdateLandingPageRequest $request)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Landing page không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->landingPageService->updateLandingPage($p, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeLandingPageStatus(string $_id, Request $request)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Landing page không tồn tại', statusCode: 404);
        }
        $status = (string) $request->input('status', '');
        $result = $this->landingPageService->changeStatus($p, $status);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function duplicateLandingPage(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Landing page không tồn tại', statusCode: 404);
        }
        $result = $this->landingPageService->duplicateLandingPage($p);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function publishLandingPage(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Landing page không tồn tại', statusCode: 404);
        }
        $result = $this->landingPageService->publishLandingPage($p);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteLandingPage(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'Landing page không tồn tại', statusCode: 404);
        }
        $result = $this->landingPageService->deleteLandingPage($p);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?LandingPage
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->landingPageRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
