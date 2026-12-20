<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\InstallmentPlan\CreateInstallmentPlanRequest;
use App\Http\Requests\V1\Commerce\InstallmentPlan\UpdateInstallmentPlanRequest;
use App\Models\InstallmentPlan;
use App\Repositories\InstallmentPlanRepositoryInterface;
use App\Services\V1\Commerce\InstallmentPlanService;
use App\Transformer\BaseTransformer;
use App\Transformer\InstallmentPlanRepositoryTransformer;
use Illuminate\Http\Request;

class InstallmentPlanController extends Controller
{
    protected InstallmentPlanService $service;
    protected InstallmentPlanRepositoryInterface $repo;

    public function __construct(InstallmentPlanService $service, InstallmentPlanRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getInstallmentPlanList(Request $request)
    {
        $params = $request->validate([
            'page'      => 'nullable|integer|min:1',
            'limit'     => 'nullable|integer|min:1|max:200',
            'query'     => 'nullable|string|max:200',
            'status'    => 'nullable|string|max:50',
            'provider'  => 'nullable|string|max:50',
            'bank_code' => 'nullable|string|max:50',
        ]);
        $result = $this->service->getInstallmentPlanList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getInstallmentPlanFilter(Request $request)
    {
        $items = $this->repo->getInstallmentPlanFilter($request->only(['query']));
        $data = [];
        foreach ($items as $it) {
            $data[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'provider' => $it['provider'] ?? null,
                'bank_code' => $it['bank_code'] ?? null,
                'status' => $it['status'] ?? null,
            ];
        }
        return $this->responseSuccess(['items' => $data]);
    }

    public function getInstallmentPlanDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Kế hoạch trả góp không tồn tại', statusCode: 404);
        return $this->responseSuccess(['installment_plan' => InstallmentPlanRepositoryTransformer::convertDetail($e)]);
    }

    public function createInstallmentPlan(CreateInstallmentPlanRequest $request)
    {
        $data = $request->validated();
        $result = $this->service->createInstallmentPlan($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateInstallmentPlan(string $_id, UpdateInstallmentPlanRequest $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Kế hoạch trả góp không tồn tại', statusCode: 404);
        $data = $request->validated();
        $result = $this->service->updateInstallmentPlan($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeInstallmentPlanStatus(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Kế hoạch trả góp không tồn tại', statusCode: 404);
        $status = (string) $request->input('status', '');
        $result = $this->service->changeStatus($e, $status);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteInstallmentPlan(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Kế hoạch trả góp không tồn tại', statusCode: 404);
        $result = $this->service->deleteInstallmentPlan($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?InstallmentPlan
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
