<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Repositories\LeadRepositoryInterface;
use App\Services\V1\Commerce\LeadService;
use App\Transformer\BaseTransformer;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    protected LeadService $leadService;
    protected LeadRepositoryInterface $leadRepository;

    public function __construct(LeadService $leadService, LeadRepositoryInterface $leadRepository)
    {
        $this->leadService = $leadService;
        $this->leadRepository = $leadRepository;
    }

    public function getLeadList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:100',
            'query' => 'nullable|string|max:200',
            'type' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
        $page = (int) ($params['page'] ?? 1);
        $limit = (int) ($params['limit'] ?? 20);
        $filter = array_intersect_key($params, array_flip(['query', 'type', 'status']));
        $result = $this->leadService->getLeadList($page, $limit, $filter);
        return $this->responseSuccess($result->getResult());
    }

    public function changeLeadStatus(string $_id, Request $request)
    {
        $l = $this->getLeadById($_id);
        if (!$l) {
            return $this->responseFail(message: 'Lead không tồn tại', statusCode: 404);
        }
        $data = $request->validate(['status' => 'required|string']);
        $result = $this->leadService->changeLeadStatus($l, $data['status']);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function addLeadNote(string $_id, Request $request)
    {
        $l = $this->getLeadById($_id);
        if (!$l) {
            return $this->responseFail(message: 'Lead không tồn tại', statusCode: 404);
        }
        $data = $request->validate(['content' => 'required|string|max:2000']);
        $result = $this->leadService->addLeadNote($l, $data['content']);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getLeadById(string $_id): ?Lead
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->leadRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
