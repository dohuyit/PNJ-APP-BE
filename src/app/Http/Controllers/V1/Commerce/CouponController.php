<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Repositories\CouponRepositoryInterface;
use App\Services\V1\Commerce\CouponService;
use App\Transformer\BaseTransformer;
use App\Transformer\CouponRepositoryTransformer;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    protected CouponService $service;
    protected CouponRepositoryInterface $repo;

    public function __construct(CouponService $service, CouponRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getCouponList(Request $request)
    {
        $params = $request->validate([
            'page'   => 'nullable|integer|min:1',
            'limit'  => 'nullable|integer|min:1|max:200',
            'query'  => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
            'type'   => 'nullable|string|max:50',
        ]);
        $result = $this->service->getCouponList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getCouponStatusCount(Request $request)
    {
        $counts = $this->repo->getCouponStatusCount($request->only(['query', 'type']));
        return $this->responseSuccess($counts);
    }

    public function getCouponFilter(Request $request)
    {
        $items = $this->repo->getCouponFilter($request->only(['query']));
        $data = [];
        foreach ($items as $it) {
            $data[] = [
                'id' => BaseTransformer::convertIdToString($it['_id'] ?? null),
                'code' => $it['code'] ?? null,
                'status' => $it['status'] ?? null,
            ];
        }
        return $this->responseSuccess(['items' => $data]);
    }

    public function getCouponDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Coupon không tồn tại', statusCode: 404);
        return $this->responseSuccess(['coupon' => CouponRepositoryTransformer::convertDetail($e)]);
    }

    public function createCoupon(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:100',
            'promotion_id' => 'nullable|string',
            'type' => 'nullable|string|in:' . implode(',', array_keys(Coupon::getAllType())),
            'customer_id' => 'nullable|string',
            'usage_limit_total' => 'nullable|integer|min:0',
            'usage_limit_per_customer' => 'nullable|integer|min:0',
            'is_listed' => 'nullable|boolean',
            'start_at' => 'nullable|integer',
            'end_at' => 'nullable|integer',
            'status' => 'nullable|string|in:' . implode(',', array_keys(Coupon::getAllStatus())),
        ]);
        $result = $this->service->createCoupon($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateCoupon(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Coupon không tồn tại', statusCode: 404);
        $data = $request->validate([
            'code' => 'nullable|string|max:100',
            'promotion_id' => 'nullable|string',
            'type' => 'nullable|string|in:' . implode(',', array_keys(Coupon::getAllType())),
            'customer_id' => 'nullable|string',
            'usage_limit_total' => 'nullable|integer|min:0',
            'usage_limit_per_customer' => 'nullable|integer|min:0',
            'is_listed' => 'nullable|boolean',
            'start_at' => 'nullable|integer',
            'end_at' => 'nullable|integer',
            'status' => 'nullable|string|in:' . implode(',', array_keys(Coupon::getAllStatus())),
        ]);
        $result = $this->service->updateCoupon($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeCouponStatus(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Coupon không tồn tại', statusCode: 404);
        $status = (string) $request->input('status', '');
        $result = $this->service->changeStatus($e, $status);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function duplicateCoupon(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Coupon không tồn tại', statusCode: 404);
        $result = $this->service->duplicateCoupon($e);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function deleteCoupon(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Coupon không tồn tại', statusCode: 404);
        $result = $this->service->deleteCoupon($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?Coupon
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
