<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\EmailMarketingTemplate;
use App\Repositories\EmailMarketingTemplateRepositoryInterface;
use App\Services\V1\Commerce\EmailMarketingTemplateService;
use App\Transformer\BaseTransformer;
use App\Transformer\EmailMarketingTemplateRepositoryTransformer;
use Illuminate\Http\Request;

class EmailMarketingTemplateController extends Controller
{
    protected EmailMarketingTemplateService $service;
    protected EmailMarketingTemplateRepositoryInterface $repo;

    public function __construct(EmailMarketingTemplateService $service, EmailMarketingTemplateRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getEmailMarketingTemplateList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->service->getEmailMarketingTemplateList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEmailMarketingTemplateFilter(Request $request)
    {
        $items = $this->repo->getEmailMarketingTemplateFilter($request->only('query'));
        return $this->responseSuccess(['items' => EmailMarketingTemplateRepositoryTransformer::getList($items)]);
    }

    public function getEmailMarketingTemplateDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Mẫu email không tồn tại', statusCode: 404);
        return $this->responseSuccess(['template' => EmailMarketingTemplateRepositoryTransformer::convertDetail($e)]);
    }

    public function createEmailMarketingTemplate(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:300',
            'subject' => 'nullable|string|max:300',
            'html' => 'nullable|string',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->service->createEmailMarketingTemplate($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateEmailMarketingTemplate(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Mẫu email không tồn tại', statusCode: 404);
        $data = $request->validate([
            'name' => 'nullable|string|max:300',
            'subject' => 'nullable|string|max:300',
            'html' => 'nullable|string',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->service->updateEmailMarketingTemplate($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteEmailMarketingTemplate(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Mẫu email không tồn tại', statusCode: 404);
        $result = $this->service->deleteEmailMarketingTemplate($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?EmailMarketingTemplate
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
