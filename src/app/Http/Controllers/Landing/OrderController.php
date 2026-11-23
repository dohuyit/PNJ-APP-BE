<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\Landing\LandingOrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected LandingOrderService $landingOrderService;

    public function __construct(LandingOrderService $landingOrderService)
    {
        $this->landingOrderService = $landingOrderService;
    }

    public function createOrderFromLanding(Request $request)
    {
        $data = $request->validate([
            'buyer' => 'required|array',
            'buyer.full_name' => 'required|string|max:200',
            'buyer.phone' => 'required|string|max:30',
            'buyer.email' => 'nullable|email',
            'buyer.salutation' => 'nullable|string|in:mr,ms',
            'fulfillment' => 'required|array',
            'fulfillment.method' => 'required|string|in:delivery,store_pickup',
            'fulfillment.shipping_address' => 'nullable|array',
            'fulfillment.pickup_store_id' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|string',
            'items.*.size' => 'nullable|string',
            'items.*.qty' => 'required|integer|min:1',
            'payment' => 'required|array',
            'payment.method_code' => 'required|string',
            'promotions_applied' => 'nullable|array',
            'note' => 'nullable|string|max:500',
            'company_invoice' => 'nullable|array',
            'ecard' => 'nullable|array',
            'consents' => 'nullable|array',
            'customer_id' => 'nullable|string',
        ]);
        $source = ['ip' => $request->ip(), 'user_agent' => $request->userAgent()];
        $result = $this->landingOrderService->createOrderFromLanding($data, $source);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess(data: $result->getData(), message: $result->getMessage());
    }

    public function lookupOrderFromLanding(string $orderNo)
    {
        $result = $this->landingOrderService->lookupOrderFromLanding($orderNo);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage(), statusCode: 404);
        }
        return $this->responseSuccess($result->getData());
    }

    public function validateVoucherFromLanding(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50',
            'subtotal' => 'required|integer|min:0',
        ]);
        $result = $this->landingOrderService->validateVoucherFromLanding($data['code'], (int) $data['subtotal']);
        if (!$result->isSuccess()) {
            return $this->responseFail(message: $result->getMessage());
        }
        return $this->responseSuccess($result->getData());
    }
}
