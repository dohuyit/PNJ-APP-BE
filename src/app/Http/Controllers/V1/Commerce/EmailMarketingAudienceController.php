<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\EmailMarketingAudience;
use App\Repositories\EmailMarketingAudienceRepositoryInterface;
use App\Services\V1\Commerce\EmailMarketingAudienceService;
use App\Transformer\BaseTransformer;
use App\Transformer\EmailMarketingAudienceRepositoryTransformer;
use Illuminate\Http\Request;

class EmailMarketingAudienceController extends Controller
{
    protected EmailMarketingAudienceService $service;
    protected EmailMarketingAudienceRepositoryInterface $repo;

    public function __construct(EmailMarketingAudienceService $service, EmailMarketingAudienceRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getEmailMarketingAudienceList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->service->getEmailMarketingAudienceList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEmailMarketingAudienceDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Danh sách đối tượng không tồn tại', statusCode: 404);
        return $this->responseSuccess(['audience' => EmailMarketingAudienceRepositoryTransformer::convertDetail($e)]);
    }

    public function previewEmailMarketingAudience(Request $request)
    {
        $data = $request->validate([
            'criteria' => 'nullable|array',
        ]);
        // TODO: business logic — run segment query against customers and return estimated_count + sample rows.
        return $this->responseSuccess([
            'estimated_count' => 0,
            'sample' => [],
            'criteria' => (array) ($data['criteria'] ?? []),
        ]);
    }

    public function createEmailMarketingAudience(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:300',
            'criteria' => 'nullable|array',
            'estimated_count' => 'nullable|integer',
        ]);
        $result = $this->service->createEmailMarketingAudience($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateEmailMarketingAudience(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Danh sách đối tượng không tồn tại', statusCode: 404);
        $data = $request->validate([
            'name' => 'nullable|string|max:300',
            'criteria' => 'nullable|array',
            'estimated_count' => 'nullable|integer',
        ]);
        $result = $this->service->updateEmailMarketingAudience($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteEmailMarketingAudience(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Danh sách đối tượng không tồn tại', statusCode: 404);
        $result = $this->service->deleteEmailMarketingAudience($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?EmailMarketingAudience
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
