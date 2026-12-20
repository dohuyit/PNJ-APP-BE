<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Repositories\PaymentTransactionRepositoryInterface;
use App\Services\V1\Commerce\PaymentTransactionService;
use App\Transformer\BaseTransformer;
use App\Transformer\PaymentTransactionRepositoryTransformer;
use Illuminate\Http\Request;

class PaymentTransactionController extends Controller
{
    protected PaymentTransactionService $service;
    protected PaymentTransactionRepositoryInterface $repo;

    public function __construct(PaymentTransactionService $service, PaymentTransactionRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getPaymentTransactionList(Request $request)
    {
        $params = $request->validate([
            'page'        => 'nullable|integer|min:1',
            'limit'       => 'nullable|integer|min:1|max:200',
            'query'       => 'nullable|string|max:200',
            'status'      => 'nullable|string|max:50',
            'gateway'     => 'nullable|string|max:50',
            'method_code' => 'nullable|string|max:50',
            'order_id'    => 'nullable|string',
        ]);
        $result = $this->service->getPaymentTransactionList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getPaymentTransactionStatusCount(Request $request)
    {
        $counts = $this->repo->getPaymentTransactionStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getPaymentTransactionFilter(Request $request)
    {
        $items = $this->repo->getPaymentTransactionFilter($request->only('query'));
        return $this->responseSuccess(['items' => PaymentTransactionRepositoryTransformer::getList($items)]);
    }

    public function getPaymentTransactionDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Giao dịch thanh toán không tồn tại', statusCode: 404);
        return $this->responseSuccess(['payment_transaction' => PaymentTransactionRepositoryTransformer::convertDetail($e)]);
    }

    public function refundPaymentTransaction(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Giao dịch thanh toán không tồn tại', statusCode: 404);
        $data = $request->validate([
            'amount' => 'nullable|integer|min:0',
            'reason' => 'nullable|string|max:500',
        ]);
        $result = $this->service->refund($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function capturePaymentTransaction(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Giao dịch thanh toán không tồn tại', statusCode: 404);
        $data = $request->validate([
            'amount' => 'nullable|integer|min:0',
        ]);
        $result = $this->service->capture($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function voidPaymentTransaction(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Giao dịch thanh toán không tồn tại', statusCode: 404);
        $data = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);
        $result = $this->service->void($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?PaymentTransaction
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
