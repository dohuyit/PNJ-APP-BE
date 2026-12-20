<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Http\Controllers\Controller;
use App\Services\V1\Commerce\LocationService;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    protected LocationService $service;

    public function __construct(LocationService $service)
    {
        $this->service = $service;
    }

    public function getProvinces(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->service->getProvinces($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getDistricts(Request $request)
    {
        $params = $request->validate([
            'province_code' => 'nullable|string|max:20',
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->service->getDistricts($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getWards(Request $request)
    {
        $params = $request->validate([
            'district_code' => 'nullable|string|max:20',
            'province_code' => 'nullable|string|max:20',
            'query' => 'nullable|string|max:200',
        ]);
        // Model is 2-level: wards' parent_code is the province code. district_code is accepted for FE compat.
        $params['parent_code'] = $params['province_code'] ?? $params['district_code'] ?? null;
        $result = $this->service->getWards($params);
        return $this->responseSuccess($result->getResult());
    }
}
