<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\EcardTemplate\CreateEcardTemplateRequest;
use App\Http\Requests\V1\Commerce\EcardTemplate\UpdateEcardTemplateRequest;
use App\Models\EcardTemplate;
use App\Repositories\EcardTemplateRepositoryInterface;
use App\Services\V1\Commerce\EcardTemplateService;
use App\Transformer\BaseTransformer;
use App\Transformer\EcardTemplateRepositoryTransformer;
use Illuminate\Http\Request;

class EcardTemplateController extends Controller
{
    protected EcardTemplateService $ecardTemplateService;
    protected EcardTemplateRepositoryInterface $ecardTemplateRepository;

    public function __construct(EcardTemplateService $ecardTemplateService, EcardTemplateRepositoryInterface $ecardTemplateRepository)
    {
        $this->ecardTemplateService = $ecardTemplateService;
        $this->ecardTemplateRepository = $ecardTemplateRepository;
    }

    public function getEcardTemplateList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
            'category_id' => 'nullable|string|max:50',
        ]);
        $result = $this->ecardTemplateService->getEcardTemplateList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEcardTemplateFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->ecardTemplateService->getEcardTemplateFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEcardTemplateDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thiệp không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['ecard_template' => EcardTemplateRepositoryTransformer::convertDetail($e)]);
    }

    public function createEcardTemplate(CreateEcardTemplateRequest $request)
    {
        $data = $request->validated();
        $result = $this->ecardTemplateService->createEcardTemplate($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateEcardTemplate(string $_id, UpdateEcardTemplateRequest $request)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thiệp không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->ecardTemplateService->updateEcardTemplate($e, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteEcardTemplate(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) {
            return $this->responseFail(message: 'Mẫu thiệp không tồn tại', statusCode: 404);
        }
        $result = $this->ecardTemplateService->deleteEcardTemplate($e);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?EcardTemplate
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->ecardTemplateRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
