<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\Landing\LandingCatalogService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    protected LandingCatalogService $landingCatalogService;

    public function __construct(LandingCatalogService $landingCatalogService)
    {
        $this->landingCatalogService = $landingCatalogService;
    }

    public function getMegaMenuForLanding()
    {
        $result = $this->landingCatalogService->getMegaMenuForLanding();
        return $this->responseSuccess($result->getData());
    }

    public function getCategoryProductListForLanding(string $type, string $id, Request $request)
    {
        $params = $request->validate([
            'sort' => 'nullable|string|in:newest,price_asc,price_desc,bestseller,featured',
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:48',
            'material' => 'nullable|string|max:50',
            'audience' => 'nullable|string|max:20',
            'brand_id' => 'nullable|string',
            'price_min' => 'nullable|integer|min:0',
            'price_max' => 'nullable|integer|min:0',
        ]);
        $result = $this->landingCatalogService->getCategoryProductListForLanding($type, $id, $params);
        return $this->responseSuccess($result->getData());
    }

    public function getProductDetailForLanding(string $slug)
    {
        $result = $this->landingCatalogService->getProductDetailForLanding($slug);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage(), statusCode: 404);
        }
        return $this->responseSuccess($result->getData());
    }

    public function searchProductsForLanding(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
            'sort' => 'nullable|string|in:newest,price_asc,price_desc,bestseller,featured',
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:48',
            'type' => 'nullable|string',
            'audience' => 'nullable|string',
            'brand_id' => 'nullable|string',
            'price_min' => 'nullable|integer|min:0',
            'price_max' => 'nullable|integer|min:0',
        ]);
        $result = $this->landingCatalogService->searchProductsForLanding($params);
        return $this->responseSuccess($result->getData());
    }
}
