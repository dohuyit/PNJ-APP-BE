<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Promotion\CreatePromotionRequest;
use App\Http\Requests\V1\Commerce\Promotion\UpdatePromotionRequest;
use App\Models\Promotion;
use App\Repositories\PromotionRepositoryInterface;
use App\Services\V1\Commerce\PromotionService;
use App\Transformer\BaseTransformer;
use App\Transformer\PromotionRepositoryTransformer;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    protected PromotionService $service;
    protected PromotionRepositoryInterface $repo;

    public function __construct(PromotionService $service, PromotionRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getPromotionList(Request $request)
    {
        $params = $request->only('page', 'limit', 'query', 'status', 'type', 'active_at');
        $result = $this->service->getPromotionList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getPromotionDetail(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'KM không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['promotion' => PromotionRepositoryTransformer::convertDetail($p)]);
    }

    public function createPromotion(CreatePromotionRequest $request)
    {
        $data = $request->validated();
        $result = $this->service->createPromotion($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updatePromotion(string $_id, UpdatePromotionRequest $request)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'KM không tồn tại', statusCode: 404);
        }
        $result = $this->service->updatePromotion($p, $request->validated());
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function duplicatePromotion(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'KM không tồn tại', statusCode: 404);
        }
        $result = $this->service->duplicatePromotion($p);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function deletePromotion(string $_id)
    {
        $p = $this->getById($_id);
        if (!$p) {
            return $this->responseFail(message: 'KM không tồn tại', statusCode: 404);
        }
        $result = $this->service->deletePromotion($p);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Promotion
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
