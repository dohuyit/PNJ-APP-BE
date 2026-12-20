<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Bank\CreateBankRequest;
use App\Http\Requests\V1\Commerce\Bank\UpdateBankRequest;
use App\Models\Bank;
use App\Repositories\BankRepositoryInterface;
use App\Services\V1\Commerce\BankService;
use App\Transformer\BankRepositoryTransformer;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class BankController extends Controller
{
    protected BankService $bankService;
    protected BankRepositoryInterface $bankRepository;

    public function __construct(BankService $bankService, BankRepositoryInterface $bankRepository)
    {
        $this->bankService = $bankService;
        $this->bankRepository = $bankRepository;
    }

    public function getBankList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
            'supports_installment' => 'nullable|boolean',
        ]);
        $result = $this->bankService->getBankList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getBankStatusCount(Request $request)
    {
        $counts = $this->bankRepository->getBankStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getBankFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->bankService->getBankFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getBankDetail(string $_id)
    {
        $b = $this->getBankById($_id);
        if (!$b) {
            return $this->responseFail(message: 'Ngân hàng không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['bank' => BankRepositoryTransformer::convertDetail($b)]);
    }

    public function createBank(CreateBankRequest $request)
    {
        $data = $request->validated();
        $result = $this->bankService->createBank($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateBank(string $_id, UpdateBankRequest $request)
    {
        $b = $this->getBankById($_id);
        if (!$b) {
            return $this->responseFail(message: 'Ngân hàng không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->bankService->updateBank($b, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeBankStatus(string $_id, Request $request)
    {
        $b = $this->getBankById($_id);
        if (!$b) {
            return $this->responseFail(message: 'Ngân hàng không tồn tại', statusCode: 404);
        }
        $status = (string) $request->input('status', '');
        $result = $this->bankService->changeStatus($b, $status);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteBank(string $_id)
    {
        $b = $this->getBankById($_id);
        if (!$b) {
            return $this->responseFail(message: 'Ngân hàng không tồn tại', statusCode: 404);
        }
        $result = $this->bankService->deleteBank($b);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getBankById(string $_id): ?Bank
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->bankRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
