<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\GoldPriceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GoldPriceController extends Controller
{
    protected GoldPriceService $goldPriceService;

    public function __construct(GoldPriceService $goldPriceService)
    {
        $this->goldPriceService = $goldPriceService;
    }

    public function getGoldPriceCurrent(Request $request)
    {
        $params = $request->validate([
            'region_code' => 'nullable|string|max:20',
        ]);
        $data = $this->goldPriceService->getGoldPriceCurrent($params['region_code'] ?? 'HCM');
        return $this->responseSuccess($data);
    }

    public function getGoldPriceHistory(Request $request)
    {
        $params = $request->validate([
            'region_code' => 'nullable|string|max:20',
            'gold_type_code' => 'nullable|string|max:20',
            'from_ts' => 'nullable|integer',
            'to_ts' => 'nullable|integer',
        ]);
        $data = $this->goldPriceService->getGoldPriceHistory(
            $params['region_code'] ?? 'HCM',
            $params['gold_type_code'] ?? '24k',
            isset($params['from_ts']) ? (int) $params['from_ts'] : Carbon::now()->subDays(30)->getTimestamp(),
            isset($params['to_ts']) ? (int) $params['to_ts'] : Carbon::now()->getTimestamp(),
        );
        return $this->responseSuccess($data);
    }

    public function pushGoldPrice(Request $request)
    {
        $data = $request->validate([
            'region_code' => 'required|string|max:20',
            'gold_type_code' => 'required|string|max:20',
            'buy' => 'required|integer',
            'sell' => 'required|integer',
            'ts' => 'nullable|integer',
            'unit' => 'nullable|string|max:20',
        ]);
        $result = $this->goldPriceService->pushGoldPrice($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }
}
