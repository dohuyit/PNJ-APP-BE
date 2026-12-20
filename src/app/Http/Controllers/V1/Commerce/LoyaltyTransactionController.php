<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\LoyaltyTransaction;
use App\Repositories\LoyaltyTransactionRepositoryInterface;
use App\Services\V1\Commerce\LoyaltyTransactionService;
use App\Transformer\BaseTransformer;
use App\Transformer\LoyaltyTransactionRepositoryTransformer;
use Illuminate\Http\Request;

class LoyaltyTransactionController extends Controller
{
    protected LoyaltyTransactionService $service;
    protected LoyaltyTransactionRepositoryInterface $repo;

    public function __construct(LoyaltyTransactionService $service, LoyaltyTransactionRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getLoyaltyTransactionList(Request $request)
    {
        $params = $request->validate([
            'page'        => 'nullable|integer|min:1',
            'limit'       => 'nullable|integer|min:1|max:200',
            'query'       => 'nullable|string|max:200',
            'type'        => 'nullable|string|max:50',
            'customer_id' => 'nullable|string',
            'order_id'    => 'nullable|string',
        ]);
        $result = $this->service->getLoyaltyTransactionList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getLoyaltyTransactionStatusCount(Request $request)
    {
        $counts = $this->repo->getLoyaltyTransactionStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getLoyaltyTransactionFilter(Request $request)
    {
        $items = $this->repo->getLoyaltyTransactionFilter($request->only('query'));
        return $this->responseSuccess(['items' => LoyaltyTransactionRepositoryTransformer::getList($items)]);
    }

    public function getLoyaltyTransactionDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Giao dịch điểm không tồn tại', statusCode: 404);
        return $this->responseSuccess(['loyalty_transaction' => LoyaltyTransactionRepositoryTransformer::convertDetail($e)]);
    }

    public function createLoyaltyTransaction(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|string',
            'type' => 'required|string|in:' . LoyaltyTransaction::TYPE_EARN . ',' . LoyaltyTransaction::TYPE_REDEEM . ',' . LoyaltyTransaction::TYPE_ADJUST . ',' . LoyaltyTransaction::TYPE_EXPIRE,
            'points' => 'required|integer',
            'order_id' => 'nullable|string',
            'reason' => 'nullable|string|max:500',
            'created_by' => 'nullable|string',
        ]);
        $result = $this->service->createLoyaltyTransaction($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function reverseLoyaltyTransaction(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Giao dịch điểm không tồn tại', statusCode: 404);
        $data = $request->validate([
            'reason' => 'nullable|string|max:500',
            'created_by' => 'nullable|string',
        ]);
        $result = $this->service->reverse($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?LoyaltyTransaction
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
