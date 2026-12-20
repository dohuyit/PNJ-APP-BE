<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Commerce\Region\CreateRegionRequest;
use App\Http\Requests\V1\Commerce\Region\UpdateRegionRequest;
use App\Models\Region;
use App\Repositories\RegionRepositoryInterface;
use App\Services\V1\Commerce\RegionService;
use App\Transformer\BaseTransformer;
use App\Transformer\RegionRepositoryTransformer;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    protected RegionService $regionService;
    protected RegionRepositoryInterface $regionRepository;

    public function __construct(RegionService $regionService, RegionRepositoryInterface $regionRepository)
    {
        $this->regionService = $regionService;
        $this->regionRepository = $regionRepository;
    }

    public function getRegionList(Request $request)
    {
        $params = $request->validate([
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:200',
            'query' => 'nullable|string|max:200',
            'code' => 'nullable|string|max:50',
        ]);
        $result = $this->regionService->getRegionList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getRegionFilter(Request $request)
    {
        $params = $request->validate([
            'query' => 'nullable|string|max:200',
        ]);
        $result = $this->regionService->getRegionFilter($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getRegionDetail(string $_id)
    {
        $r = $this->getRegionById($_id);
        if (!$r) {
            return $this->responseFail(message: 'Vùng không tồn tại', statusCode: 404);
        }
        return $this->responseSuccess(['region' => RegionRepositoryTransformer::convertDetail($r)]);
    }

    public function createRegion(CreateRegionRequest $request)
    {
        $data = $request->validated();
        $result = $this->regionService->createRegion($data);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateRegion(string $_id, UpdateRegionRequest $request)
    {
        $r = $this->getRegionById($_id);
        if (!$r) {
            return $this->responseFail(message: 'Vùng không tồn tại', statusCode: 404);
        }
        $data = $request->validated();
        $result = $this->regionService->updateRegion($r, $data);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteRegion(string $_id)
    {
        $r = $this->getRegionById($_id);
        if (!$r) {
            return $this->responseFail(message: 'Vùng không tồn tại', statusCode: 404);
        }
        $result = $this->regionService->deleteRegion($r);
        if (!$result->isSuccessCode()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getRegionById(string $_id): ?Region
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) {
            return null;
        }
        return $this->regionRepository->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
