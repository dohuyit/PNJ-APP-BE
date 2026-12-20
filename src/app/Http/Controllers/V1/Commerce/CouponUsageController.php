<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\CouponUsage;
use App\Repositories\CouponUsageRepositoryInterface;
use App\Services\V1\Commerce\CouponUsageService;
use App\Transformer\BaseTransformer;
use App\Transformer\CouponUsageRepositoryTransformer;
use Illuminate\Http\Request;

class CouponUsageController extends Controller
{
    protected CouponUsageService $service;
    protected CouponUsageRepositoryInterface $repo;

    public function __construct(CouponUsageService $service, CouponUsageRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getCouponUsageList(Request $request)
    {
        $params = $request->validate([
            'page'        => 'nullable|integer|min:1',
            'limit'       => 'nullable|integer|min:1|max:200',
            'query'       => 'nullable|string|max:200',
            'coupon_id'   => 'nullable|string',
            'customer_id' => 'nullable|string',
            'order_id'    => 'nullable|string',
        ]);
        $result = $this->service->getCouponUsageList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getCouponUsageFilter(Request $request)
    {
        $items = $this->repo->getCouponUsageFilter($request->only(['query']));
        $data = [];
        foreach ($items as $it) {
            $data[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'phone' => $it['phone'] ?? null,
            ];
        }
        return $this->responseSuccess(['items' => $data]);
    }

    public function getCouponUsageDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Lịch sử dùng coupon không tồn tại', statusCode: 404);
        return $this->responseSuccess(['coupon_usage' => CouponUsageRepositoryTransformer::convertDetail($e)]);
    }

    private function getById(string $_id): ?CouponUsage
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
