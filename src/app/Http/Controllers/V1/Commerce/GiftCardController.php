<?php

namespace App\Http\Controllers\V1\Commerce;

use App\Helpers\MongoDBHelper;
use App\Http\Controllers\Controller;
use App\Models\GiftCard;
use App\Repositories\GiftCardRepositoryInterface;
use App\Services\V1\Commerce\GiftCardService;
use App\Transformer\BaseTransformer;
use App\Transformer\GiftCardRepositoryTransformer;
use Illuminate\Http\Request;

class GiftCardController extends Controller
{
    protected GiftCardService $service;
    protected GiftCardRepositoryInterface $repo;

    public function __construct(GiftCardService $service, GiftCardRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function getGiftCardList(Request $request)
    {
        $params = $request->validate([
            'page'   => 'nullable|integer|min:1',
            'limit'  => 'nullable|integer|min:1|max:200',
            'query'  => 'nullable|string|max:200',
            'status' => 'nullable|string|max:50',
        ]);
        $result = $this->service->getGiftCardList($params);
        return $this->responseSuccess($result->getResult());
    }

    public function getGiftCardStatusCount(Request $request)
    {
        $counts = $this->repo->getGiftCardStatusCount($request->only('query'));
        return $this->responseSuccess($counts);
    }

    public function getGiftCardFilter(Request $request)
    {
        $items = $this->repo->getGiftCardFilter($request->only(['query']));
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

    public function getGiftCardDetail(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Thẻ quà tặng không tồn tại', statusCode: 404);
        return $this->responseSuccess(['gift_card' => GiftCardRepositoryTransformer::convertDetail($e)]);
    }

    public function createGiftCard(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:100',
            'pin' => 'nullable|string|max:100',
            'product_id' => 'nullable|string',
            'order_id' => 'nullable|string',
            'face_value' => 'required|integer|min:0',
            'purchaser_customer_id' => 'nullable|string',
            'recipient' => 'nullable|array',
            'issued_at' => 'nullable|integer',
            'expires_at' => 'nullable|integer',
            'status' => 'nullable|string|in:active,redeemed,expired,void',
        ]);
        $result = $this->service->createGiftCard($data);
        if (!$result->isSuccess()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function updateGiftCard(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Thẻ quà tặng không tồn tại', statusCode: 404);
        $data = $request->validate([
            'code' => 'nullable|string|max:100',
            'product_id' => 'nullable|string',
            'order_id' => 'nullable|string',
            'face_value' => 'nullable|integer|min:0',
            'balance' => 'nullable|integer|min:0',
            'purchaser_customer_id' => 'nullable|string',
            'recipient' => 'nullable|array',
            'issued_at' => 'nullable|integer',
            'expires_at' => 'nullable|integer',
            'status' => 'nullable|string|in:active,redeemed,expired,void',
        ]);
        $result = $this->service->updateGiftCard($e, $data);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function changeGiftCardStatus(string $_id, Request $request)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Thẻ quà tặng không tồn tại', statusCode: 404);
        $status = (string) $request->input('status', '');
        $result = $this->service->changeStatus($e, $status);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function resendGiftCard(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Thẻ quà tặng không tồn tại', statusCode: 404);
        $result = $this->service->resendGiftCard($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    public function deleteGiftCard(string $_id)
    {
        $e = $this->getById($_id);
        if (!$e) return $this->responseFail(message: 'Thẻ quà tặng không tồn tại', statusCode: 404);
        $result = $this->service->deleteGiftCard($e);
        if (!$result->isSuccessCode()) return $this->responseFail(message: $result->getMessage());
        return $this->responseSuccess(message: $result->getMessage());
    }

    private function getById(string $_id): ?GiftCard
    {
        if (!MongoDBHelper::isObjectIdValid($_id)) return null;
        return $this->repo->getByConditions(['_id' => BaseTransformer::normalizeId($_id)]);
    }
}
