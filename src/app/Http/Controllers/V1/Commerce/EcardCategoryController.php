<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\EcardCategory\CreateEcardCategoryRequest;
use App\Http\Requests\V1\Commerce\EcardCategory\UpdateEcardCategoryRequest;
use App\Models\EcardCategory;
use App\Repositories\EcardCategoryRepositoryInterface;
use App\Services\V1\Commerce\EcardCategoryService;
use App\Transformer\BaseTransformer;
use App\Transformer\EcardCategoryRepositoryTransformer;
use Illuminate\Http\Request;

class EcardCategoryController extends Controller
{
    protected EcardCategoryService $ecardCategoryService;
    protected EcardCategoryRepositoryInterface $ecardCategoryRepository;

    public function __construct(EcardCategoryService $ecardCategoryService, EcardCategoryRepositoryInterface $ecardCategoryRepository)
    {
        $this->ecardCategoryService = $ecardCategoryService;
        $this->ecardCategoryRepository = $ecardCategoryRepository;
    }

    public function getEcardCategoryList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->ecardCategoryService->getEcardCategoryList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEcardCategoryDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Chủ đề thiệp không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['ecard_category' => EcardCategoryRepositoryTransformer::convertDetail($e)]);
    }

    public function createEcardCategory(CreateEcardCategoryRequest $request)
    {
        $data = $request->validated();
        $result = $this->ecardCategoryService->createEcardCategory($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateEcardCategory(string $_id, UpdateEcardCategoryRequest $request)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Chủ đề thiệp không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->ecardCategoryService->updateEcardCategory($e, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteEcardCategory(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Chủ đề thiệp không tồn tại', statusCode: 404);
        }
        $result = $this->ecardCategoryService->deleteEcardCategory($e);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?EcardCategory
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->ecardCategoryRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
