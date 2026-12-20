<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Http\Controllers\Controller;
use App\Repositories\EmailMarketingUnsubscribeRepositoryInterface;
use App\Services\V1\Commerce\EmailMarketingUnsubscribeService;
use App\Transformer\EmailMarketingUnsubscribeRepositoryTransformer;
use Illuminate\Http\Request;

class EmailMarketingUnsubscribeController extends Controller
{
    protected EmailMarketingUnsubscribeService $service;
    protected EmailMarketingUnsubscribeRepositoryInterface $repo;

    public function __construct(EmailMarketingUnsubscribeService $service, EmailMarketingUnsubscribeRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getEmailMarketingUnsubscribeList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->service->getEmailMarketingUnsubscribeList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getEmailMarketingUnsubscribeFilter(Request $request)
    {
        $items = $this->repo->getEmailMarketingUnsubscribeFilter($request->only('query'));
        return $this->responseSuccess(['items' => EmailMarketingUnsubscribeRepositoryTransformer::getList($items)]);
    }

    public function getEmailMarketingUnsubscribeSummary()
    {
        return $this->responseSuccess($this->repo->getEmailMarketingUnsubscribeSummary());
    }

    public function createEmailMarketingUnsubscribe(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:200',
            'reason' => 'nullable|string|max:300',
        ]);
        $result = $this->service->createEmailMarketingUnsubscribe($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function restoreEmailMarketingUnsubscribe(Request $request)
    {
        $data = $request->validate([
            'email' => 'nullable|email|max:200',
            'emails' => 'nullable|array',
            'emails.*' => 'email',
        ]);
        $result = $this->service->restoreEmailMarketingUnsubscribe($data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }
}
