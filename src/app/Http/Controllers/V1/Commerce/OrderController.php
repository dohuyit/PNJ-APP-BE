<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Repositories\OrderRepositoryInterface;
use App\Services\V1\Commerce\OrderService;
use App\Transformer\BaseTransformer;
use App\Transformer\OrderRepositoryTransformer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderService $service;
    protected OrderRepositoryInterface $repo;

    public function __construct(OrderService $service, OrderRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getOrderList(Request $request)
    {
        $params = $request->only('page', 'limit', 'query', 'status', 'channel', 'payment_status', 'customer_id', 'created_from', 'created_to', 'sort_by', 'sort_dir');
        $result = $this->service->getOrderList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getOrderStatusCount(Request $request)
    {
        $result = $this->service->getOrderStatusCount($request->only('query'));
        return $this->responseSuccess($result->getData());
    }

    public function getOrderDetail(string $idOrNo)
    {
        $raw = $this->repo->getOrderDetail($idOrNo);
        if (!$raw) {
            return $this->responseFail(message: 'Đơn hàng không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['order' => OrderRepositoryTransformer::toDetail($raw)]);
    }

    public function changeOrderStatus(string $_id, Request $request)
    {
        $o = $this->getById($_id);
        if (!$o) {
            return $this->responseFail(message: 'Đơn hàng không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'status' => 'required|string',
            'note' => 'nullable|string|max:500',
        ]);
        $result = $this->service->changeStatus($o, $data['status'], $data['note'] ?? null);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function updateOrderAdminNote(string $_id, Request $request)
    {
        $o = $this->getById($_id);
        if (!$o) {
            return $this->responseFail(message: 'Đơn hàng không tồn tại', statusCode: 404);
        }
        $result = $this->service->updateAdminNote($o, $request->input('admin_note'));
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Order
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
