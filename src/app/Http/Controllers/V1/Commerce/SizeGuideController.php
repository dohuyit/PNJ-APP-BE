<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\SizeGuide\CreateSizeGuideRequest;
use App\Http\Requests\V1\Commerce\SizeGuide\UpdateSizeGuideRequest;
use App\Models\SizeGuide;
use App\Repositories\SizeGuideRepositoryInterface;
use App\Services\V1\Commerce\SizeGuideService;
use App\Transformer\BaseTransformer;
use App\Transformer\SizeGuideRepositoryTransformer;
use Illuminate\Http\Request;

class SizeGuideController extends Controller
{
    protected SizeGuideService $sizeGuideService;
    protected SizeGuideRepositoryInterface $sizeGuideRepository;

    public function __construct(SizeGuideService $sizeGuideService, SizeGuideRepositoryInterface $sizeGuideRepository)
    {
        $this->sizeGuideService = $sizeGuideService;
        $this->sizeGuideRepository = $sizeGuideRepository;
    }

    public function getSizeGuideList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->sizeGuideService->getSizeGuideList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getSizeGuideDetail(string $_id)
    {
        $g = $this->getSizeGuideById($_id);
        if (!$g) {
            return $this->responseFail(message: 'Hướng dẫn size không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['sizeGuide' => SizeGuideRepositoryTransformer::convertDetail($g)]);
    }

    public function createSizeGuide(CreateSizeGuideRequest $request)
    {
        $data = $request->validated();
        $result = $this->sizeGuideService->createSizeGuide($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateSizeGuide(string $_id, UpdateSizeGuideRequest $request)
    {
        $g = $this->getSizeGuideById($_id);
        if (!$g) {
            return $this->responseFail(message: 'Hướng dẫn size không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->sizeGuideService->updateSizeGuide($g, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteSizeGuide(string $_id)
    {
        $g = $this->getSizeGuideById($_id);
        if (!$g) {
            return $this->responseFail(message: 'Hướng dẫn size không tồn tại', statusCode: 404);
        }
        $result = $this->sizeGuideService->deleteSizeGuide($g);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getSizeGuideById(string $_id): ?SizeGuide
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->sizeGuideRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
