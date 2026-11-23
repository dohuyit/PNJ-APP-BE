<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use App\Repositories\ReturnRequestRepositoryInterface;
use App\Services\V1\Commerce\ReturnRequestService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class ReturnRequestController extends Controller
{
    protected ReturnRequestService $returnRequestService;
    protected ReturnRequestRepositoryInterface $returnRequestRepository;

    public function __construct(ReturnRequestService $returnRequestService, ReturnRequestRepositoryInterface $returnRequestRepository)
    {
        $this->returnRequestService = $returnRequestService;
        $this->returnRequestRepository = $returnRequestRepository;
    }

    public function getReturnRequestList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:100',
            'status' => 'nullable|string',
            'type' => 'nullable|string',
            'order_id' => 'nullable|string',
        ]);
        $page = (int) ($params['page'] ?? 1);
        $limit = (int) ($params['limit'] ?? 20);
        $filter = array_intersect_key($params, array_flip(['status', 'type', 'order_id']));
        $result = $this->returnRequestService->getReturnRequestList($page, $limit, $filter);
        return $this->responseSuccess($result->getResult());
    }

    public function changeReturnRequestStatus(string $_id, Request $request)
    {
        $rr = $this->getReturnRequestById($_id);
        if (!$rr) {
            return $this->responseFail(message: 'Yêu cầu không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'status' => 'required|string',
            'note' => 'nullable|string|max:1000',
        ]);
        $result = $this->returnRequestService->changeReturnRequestStatus($rr, $data['status'], $data['note'] ?? null);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getReturnRequestById(string $_id): ?ReturnRequest
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->returnRequestRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
