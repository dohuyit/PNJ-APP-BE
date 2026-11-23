<?php

namespace App\Services\Landing;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Models\Order;
use App\Models\Promotion;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\PromotionRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\OrderRepositoryTransformer;
use Carbon\Carbon;

/**
 * Order public (landing storefront) — create, lookup, validate voucher.
 * Toàn bộ logic nghiệp vụ checkout (snapshot item, áp promo, tính total) ở đây.
 */
class LandingOrderService
{
    protected OrderRepositoryInterface $orderRepository;
    protected ProductRepositoryInterface $productRepository;
    protected PromotionRepositoryInterface $promotionRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ProductRepositoryInterface $productRepository,
        PromotionRepositoryInterface $promotionRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
        $this->promotionRepository = $promotionRepository;
    }

    /**
     * Tạo đơn từ landing checkout.
     * Build items snapshot, áp promotion, tính amounts, insert.
     */
    public function createOrderFromLanding(array $data, array $source): DataAggregate
    {
        $result = new DataAggregate();

        ## Build items snapshot + subtotal
        $itemsOut = [];
        $subtotal = 0;
        foreach ($data['items'] as $row) {
            $product = $this->productRepository->getByConditions([
                '_id' => BaseTransformer::normalizeId($row['product_id']),
                'deleted_at' => null,
            ]);
            if (!$product) {
                $result->setResultError(message: 'Sản phẩm không tồn tại: ' . $row['product_id']);
                return $result;
            }
            $size = $row['size'] ?? null;
            $variant = null;
            foreach ($product->getVariants() as $v) {
                if ($v['size'] === $size || ($size === null && !empty($v['is_default']))) {
                    $variant = $v;
                    break;
                }
            }
            if (!$variant && count($product->getVariants()) > 0) {
                $variant = $product->getVariants()[0];
            }
            $qty = max(1, (int) ($row['qty'] ?? 1));
            $unitPrice = (int) ($variant['price'] ?? $product->getPriceMin() ?? 0);
            $compareAt = $variant['compare_at_price'] ?? null;
            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;

            $primaryMediaId = ($product->getMediaFileIds()[0] ?? null);
            $itemsOut[] = [
                'product_id' => $product->getId(),
                'variant_id' => $variant['_id'] ?? null,
                'sku' => $variant['sku'] ?? null,
                'code' => $product->getCode(),
                'name' => $product->getName(),
                'image_file_id' => $primaryMediaId,
                'size' => $variant['size'] ?? null,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'compare_at_price' => $compareAt,
                'discount' => 0,
                'line_total' => $lineTotal,
                'gold_weight' => $variant['gold_weight'] ?? null,
                'attrs_snapshot' => $product->getAttrs(),
                'gifts' => [],
            ];
        }

        ## Áp promotion theo code (đơn giản: percent/fixed trên subtotal)
        $discountTotal = 0;
        $promotionsApplied = [];
        foreach ((array) ($data['promotions_applied'] ?? []) as $code) {
            if (!is_string($code) || $code === '') {
                continue;
            }
            $promo = $this->promotionRepository->getByConditions([
                'code' => $code,
                'status' => Promotion::STATUS_RUNNING,
            ]);
            if (!$promo) {
                continue;
            }
            $actions = (array) $promo->actions;
            $disc = 0;
            if (($actions['discount_type'] ?? '') === 'percent') {
                $disc = (int) round($subtotal * (float) ($actions['discount_value'] ?? 0) / 100);
                if (!empty($actions['max_discount'])) {
                    $disc = min($disc, (int) $actions['max_discount']);
                }
            } elseif (($actions['discount_type'] ?? '') === 'fixed') {
                $disc = (int) ($actions['discount_value'] ?? 0);
            }
            $discountTotal += $disc;
            $promotionsApplied[] = [
                'promotion_id' => $promo->getId(),
                'coupon_code' => $promo->code,
                'name' => $promo->name,
                'type' => $promo->type,
                'discount_amount' => $disc,
            ];
        }

        $shippingFee = $data['fulfillment']['method'] === 'delivery' ? 30000 : 0;
        if ($subtotal - $discountTotal >= 1000000) {
            $shippingFee = 0;
        }
        $grandTotal = max(0, $subtotal - $discountTotal) + $shippingFee;

        $now = Carbon::now()->getTimestamp();
        $orderNo = 'PNJ' . date('ymd', $now) . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $order = $this->orderRepository->create([
            'order_no' => $orderNo,
            'channel' => Order::CHANNEL_WEB,
            'customer_id' => BaseTransformer::normalizeId($data['customer_id'] ?? null),
            'buyer' => (array) $data['buyer'],
            'items' => $itemsOut,
            'fulfillment' => array_merge((array) $data['fulfillment'], [
                'pickup_store_id' => BaseTransformer::normalizeId($data['fulfillment']['pickup_store_id'] ?? null),
                'shipping_fee' => $shippingFee,
            ]),
            'ecard' => (array) ($data['ecard'] ?? []),
            'company_invoice' => (array) ($data['company_invoice'] ?? []),
            'consents' => (array) ($data['consents'] ?? []),
            'payment' => array_merge((array) $data['payment'], ['status' => Order::PAYMENT_STATUS_PENDING]),
            'promotions_applied' => $promotionsApplied,
            'amounts' => [
                'subtotal' => $subtotal,
                'discount' => $discountTotal,
                'shipping_fee' => $shippingFee,
                'points_redeemed_value' => 0,
                'grand_total' => $grandTotal,
                'vat_included' => true,
            ],
            'loyalty' => ['points_earned' => (int) floor($grandTotal / 100000), 'points_redeemed' => 0],
            'note' => $data['note'] ?? null,
            'status' => Order::STATUS_PENDING,
            'status_history' => [[
                'from' => null,
                'to' => Order::STATUS_PENDING,
                'at' => $now,
                'by' => 'customer',
            ]],
            'source' => $source,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$order) {
            $result->setResultError(message: 'Tạo đơn hàng thất bại, vui lòng thử lại');
            return $result;
        }
        $result->setResultSuccess([
            'order_no' => $orderNo,
            'order_id' => (string) $order->getId(),
            'grand_total' => $grandTotal,
            'status' => Order::STATUS_PENDING,
        ], 'Đặt hàng thành công!');
        return $result;
    }

    public function lookupOrderFromLanding(string $orderNo): DataAggregate
    {
        $result = new DataAggregate();
        $raw = $this->orderRepository->getOrderDetail($orderNo);
        if (!$raw) {
            $result->setResultError(message: 'Không tìm thấy đơn hàng', code: 'NOT_FOUND');
            return $result;
        }
        $detail = OrderRepositoryTransformer::toDetail($raw);
        ## Guest view — ẩn trường nhạy cảm admin
        unset($detail['admin_note'], $detail['assigned_store']);
        $result->setResultSuccess(['order' => $detail]);
        return $result;
    }

    public function validateVoucherFromLanding(string $code, int $subtotal): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();
        $promo = $this->promotionRepository->getByConditions([
            'code' => $code,
            'status' => Promotion::STATUS_RUNNING,
            'start_at' => ['$lte' => $now],
            'end_at' => ['$gte' => $now],
        ]);
        if (!$promo) {
            $result->setResultError(message: 'Mã không hợp lệ hoặc đã hết hạn');
            return $result;
        }
        $conditions = (array) $promo->conditions;
        $minOrder = (int) ($conditions['min_order_amount'] ?? 0);
        if ($minOrder > 0 && $subtotal < $minOrder) {
            $result->setResultError(message: 'Chưa đạt giá trị đơn tối thiểu ' . number_format($minOrder, 0, ',', '.') . 'đ');
            return $result;
        }
        if ($promo->usage_limit !== null && (int) $promo->used_count >= (int) $promo->usage_limit) {
            $result->setResultError(message: 'Mã đã hết lượt sử dụng');
            return $result;
        }
        $actions = (array) $promo->actions;
        $disc = 0;
        if (($actions['discount_type'] ?? '') === 'percent') {
            $disc = (int) round($subtotal * (float) ($actions['discount_value'] ?? 0) / 100);
            if (!empty($actions['max_discount'])) {
                $disc = min($disc, (int) $actions['max_discount']);
            }
        } elseif (($actions['discount_type'] ?? '') === 'fixed') {
            $disc = (int) ($actions['discount_value'] ?? 0);
        }
        $result->setResultSuccess([
            'valid' => true,
            'promotion' => [
                'id' => (string) $promo->getId(),
                'code' => $promo->code,
                'name' => $promo->name,
            ],
            'discount_amount' => $disc,
        ]);
        return $result;
    }
}
