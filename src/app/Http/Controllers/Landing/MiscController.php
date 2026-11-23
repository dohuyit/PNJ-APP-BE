<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\Landing\LandingMiscService;
use Illuminate\Http\Request;

class MiscController extends Controller
{
    protected LandingMiscService $landingMiscService;

    public function __construct(LandingMiscService $landingMiscService)
    {
        $this->landingMiscService = $landingMiscService;
    }

    public function getStoreListForLanding(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'province_code' => 'nullable|string|max:20',
            'type' => 'nullable|string|max:50',
            'service' => 'nullable|string|max:50',
        ]);
        $result = $this->landingMiscService->getStoreListForLanding($params);
        return $this->responseSuccess($result->getData());
    }

    public function getProvinceListForLanding()
    {
        $result = $this->landingMiscService->getProvinceListForLanding();
        return $this->responseSuccess($result->getData());
    }

    public function getFaqListForLanding(Request $request)
    {
        $data = $request->validate(['search' => 'nullable|string|max:200']);
        $result = $this->landingMiscService->getFaqListForLanding($data['search'] ?? null);
        return $this->responseSuccess($result->getData());
    }

    public function getPolicyForLanding(string $key)
    {
        $result = $this->landingMiscService->getPolicyForLanding($key);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage(), statusCode: 404);
        }
        return $this->responseSuccess($result->getData());
    }

    public function getGoldPriceCurrentForLanding(Request $request)
    {
        $data = $request->validate(['region_code' => 'nullable|string|max:20']);
        $result = $this->landingMiscService->getGoldPriceCurrentForLanding($data['region_code'] ?? 'HCM');
        return $this->responseSuccess($result->getData());
    }

    public function submitContactFromLanding(Request $request)
    {
        $data = $request->validate([
            'type' => 'nullable|string|in:callback,store_order,corporate_gift,wholesale',
            'full_name' => 'required|string|max:200',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email',
            'company' => 'nullable|string|max:200',
            'product_id' => 'nullable|string',
            'store_id' => 'nullable|string',
            'message' => 'nullable|string|max:2000',
            'source_url' => 'nullable|string|max:500',
        ]);
        $result = $this->landingMiscService->submitContactFromLanding($data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function subscribeNewsletterFromLanding(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:200',
            'full_name' => 'nullable|string|max:200',
            'source_url' => 'nullable|string|max:500',
        ]);
        $result = $this->landingMiscService->subscribeNewsletterFromLanding($data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }
}
