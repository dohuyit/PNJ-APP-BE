<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Consent;
use App\Repositories\ConsentRepositoryInterface;
use App\Services\V1\Commerce\ConsentService;
use App\Transformer\BaseTransformer;
use App\Transformer\ConsentRepositoryTransformer;
use Illuminate\Http\Request;

class ConsentController extends Controller
{
    protected ConsentService $consentService;
    protected ConsentRepositoryInterface $consentRepository;

    public function __construct(ConsentService $consentService, ConsentRepositoryInterface $consentRepository)
    {
        $this->consentService = $consentService;
        $this->consentRepository = $consentRepository;
    }

    public function getConsentList(Request $request)
    {
        $params = $request->validate([
            'page'    => 'nullable|integer|min:1',
            'limit'   => 'nullable|integer|min:1|max:200',
            'query'   => 'nullable|string|max:200',
            'type'    => 'nullable|string|max:50',
            'source'  => 'nullable|string|max:50',
            'granted' => 'nullable|boolean',
        ]);
        $result = $this->consentService->getConsentList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getConsentFilter(Request $request)
    {
        $items = $this->consentRepository->getConsentFilter($request->only('query'));
        return $this->responseSuccess(['items' => $items]);
    }

    public function getConsentDetail(string $_id)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Consent không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['consent' => ConsentRepositoryTransformer::convertDetail($c)]);
    }

    public function revokeConsent(string $_id, Request $request)
    {
        $c = $this->getById($_id);
        if (!$c) {
            return $this->responseFail(message: 'Consent không tồn tại', statusCode: 404);
        }
        $data = $request->validate([
            'reason' => 'nullable|string|max:300',
        ]);
        $result = $this->consentService->revokeConsent($c, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function exportConsent(Request $request)
    {
        $params = $request->validate([
            'query'   => 'nullable|string|max:200',
            'type'    => 'nullable|string|max:50',
            'source'  => 'nullable|string|max:50',
            'granted' => 'nullable|boolean',
        ]);
        $result = $this->consentService->exportConsent($params);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    private function getById(string $_id): ?Consent
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->consentRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
