<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\PaymentMethod\CreatePaymentMethodRequest;
use App\Http\Requests\V1\Commerce\PaymentMethod\UpdatePaymentMethodRequest;
use App\Models\PaymentMethod;
use App\Repositories\PaymentMethodRepositoryInterface;
use App\Services\V1\Commerce\PaymentMethodService;
use App\Transformer\BaseTransformer;
use App\Transformer\PaymentMethodRepositoryTransformer;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    protected PaymentMethodService $service;
    protected PaymentMethodRepositoryInterface $repo;

    public function __construct(PaymentMethodService $service, PaymentMethodRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getPaymentMethodList(Request $request)
    {
        $params = $request->validate([
            'page'    => 'nullable|integer|min:1',
            'limit'   => 'nullable|integer|min:1|max:200',
            'query'   => 'nullable|string|max:200',
            'status'  => 'nullable|string|max:50',
            'code'    => 'nullable|string|max:50',
            'gateway' => 'nullable|string|max:50',
        ]);
        $result = $this->service->getPaymentMethodList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getPaymentMethodFilter(Request $request)
    {
        $items = $this->repo->getPaymentMethodFilter($request->only('query'));
        return $this->responseSuccess(['items' => PaymentMethodRepositoryTransformer::getList($items)]);
    }

    public function getPaymentMethodDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Phương thức thanh toán không tồn tại', statusCode: 404);
        return $this->responseSuccess(['payment_method' => PaymentMethodRepositoryTransformer::convertDetail($e)]);
    }

    public function createPaymentMethod(CreatePaymentMethodRequest $request)
    {
        $data = $request->validated();
        $result = $this->service->createPaymentMethod($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updatePaymentMethod(string $_id, UpdatePaymentMethodRequest $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Phương thức thanh toán không tồn tại', statusCode: 404);
        $data = $request->validated();
        $result = $this->service->updatePaymentMethod($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changePaymentMethodStatus(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Phương thức thanh toán không tồn tại', statusCode: 404);
        $status = (string) $request->input('status', '');
        $result = $this->service->changeStatus($e, $status);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function reorderPaymentMethods(Request $request)
    {
        $data = $request->validate([
            'order' => 'required|array',
            'order.*' => 'required|string',
        ]);
        $result = $this->service->reorder($data['order']);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deletePaymentMethod(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Phương thức thanh toán không tồn tại', statusCode: 404);
        $result = $this->service->deletePaymentMethod($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?PaymentMethod
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
