<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Đơn hàng — snapshot đầy đủ (items, địa chỉ, khuyến mãi áp dụng),
 * bất biến sau khi đặt. Payment transactions tách riêng.
 */
class Order extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'orders';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'order_no',             // "PNJ261112000123" unique
        'channel',              // web | app | store_order | hotline
        'customer_id',
        'buyer',                // {salutation, full_name, phone, email, birthday}
        'items',                // [{product_id, variant_id, sku, code, name, image_file_id, size, qty, unit_price, compare_at_price, discount, line_total, gold_weight, attrs_snapshot, gifts:[]}]
        'fulfillment',          // {method, shipping_address{}, pickup_store_id, pickup_store_snapshot{}, express_3h, shipping_fee, carrier, tracking_no, delivered_at}
        'ecard',                // {enabled, recipient_phone, send_mode, scheduled_at, template_id, category_code, message, sent_at, sms_status}
        'company_invoice',      // {requested, company_name, tax_code, phone, address, province_code, ward_code}
        'consents',             // {marketing, personal_data, consent_version}
        'payment',              // {method_code, status, installment{plan_id, bank_code, months, monthly_amount}, paid_amount, paid_at}
        'promotions_applied',   // [{promotion_id, coupon_code, name, type, discount_amount}]
        'amounts',              // {subtotal, discount, shipping_fee, points_redeemed_value, grand_total, vat_included}
        'loyalty',              // {points_earned, points_redeemed}
        'note',
        'admin_note',
        'status',
        'status_history',       // [{from, to, at, by_admin_id, by, note}]
        'assigned_store_id',
        'assigned_admin_id',
        'cancel_reason',
        'cancelled_at',
        'completed_at',
        'e_invoice_id',
        'source',               // {utm_source, utm_campaign, referrer, ip, user_agent}
        'created_at',
        'updated_at',
    ];

    public const CHANNEL_WEB = 'web';
    public const CHANNEL_APP = 'app';
    public const CHANNEL_STORE_ORDER = 'store_order';
    public const CHANNEL_HOTLINE = 'hotline';

    public const FULFILLMENT_DELIVERY = 'delivery';
    public const FULFILLMENT_STORE_PICKUP = 'store_pickup';

    public const PAYMENT_STATUS_PENDING = 'pending';
    public const PAYMENT_STATUS_PAID = 'paid';
    public const PAYMENT_STATUS_PARTIALLY_PAID = 'partially_paid';
    public const PAYMENT_STATUS_FAILED = 'failed';
    public const PAYMENT_STATUS_REFUNDED = 'refunded';

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY_FOR_PICKUP = 'ready_for_pickup';
    public const STATUS_SHIPPING = 'shipping';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_RETURNED = 'returned';

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_PENDING => 'Chờ xác nhận',
            self::STATUS_CONFIRMED => 'Đã xác nhận',
            self::STATUS_PROCESSING => 'Đang xử lý',
            self::STATUS_READY_FOR_PICKUP => 'Sẵn sàng nhận',
            self::STATUS_SHIPPING => 'Đang giao',
            self::STATUS_DELIVERED => 'Đã giao',
            self::STATUS_COMPLETED => 'Hoàn tất',
            self::STATUS_CANCELLED => 'Đã huỷ',
            self::STATUS_RETURNED => 'Đã trả',
        ];
    }

    public static function getAllChannel(): array
    {
        return [
            self::CHANNEL_WEB => 'Web',
            self::CHANNEL_APP => 'App',
            self::CHANNEL_STORE_ORDER => 'Đặt tại cửa hàng',
            self::CHANNEL_HOTLINE => 'Hotline',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getOrderNo(): ?string { return $this->order_no ?? null; }
    public function setOrderNo(?string $v): void { $this->order_no = $v; }
    public function getChannel(): ?string { return $this->channel ?? null; }
    public function setChannel(?string $v): void { $this->channel = $v; }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getBuyer(): array { return $this->buyer ?? []; }
    public function setBuyer(array $v): void { $this->buyer = $v; }
    public function getItems(): array { return $this->items ?? []; }
    public function setItems(array $v): void { $this->items = $v; }
    public function getFulfillment(): array { return $this->fulfillment ?? []; }
    public function setFulfillment(array $v): void { $this->fulfillment = $v; }
    public function getEcard(): array { return $this->ecard ?? []; }
    public function setEcard(array $v): void { $this->ecard = $v; }
    public function getCompanyInvoice(): array { return $this->company_invoice ?? []; }
    public function setCompanyInvoice(array $v): void { $this->company_invoice = $v; }
    public function getConsents(): array { return $this->consents ?? []; }
    public function setConsents(array $v): void { $this->consents = $v; }
    public function getPayment(): array { return $this->payment ?? []; }
    public function setPayment(array $v): void { $this->payment = $v; }
    public function getPromotionsApplied(): array { return $this->promotions_applied ?? []; }
    public function setPromotionsApplied(array $v): void { $this->promotions_applied = $v; }
    public function getAmounts(): array { return $this->amounts ?? []; }
    public function setAmounts(array $v): void { $this->amounts = $v; }
    public function getLoyalty(): array { return $this->loyalty ?? []; }
    public function setLoyalty(array $v): void { $this->loyalty = $v; }
    public function getNote(): ?string { return $this->note ?? null; }
    public function setNote(?string $v): void { $this->note = $v; }
    public function getAdminNote(): ?string { return $this->admin_note ?? null; }
    public function setAdminNote(?string $v): void { $this->admin_note = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getStatusHistory(): array { return $this->status_history ?? []; }
    public function setStatusHistory(array $v): void { $this->status_history = $v; }
    public function getAssignedStoreId(): ?ObjectId { return BaseTransformer::normalizeId($this->assigned_store_id ?? null); }
    public function setAssignedStoreId(?ObjectId $v): void { $this->assigned_store_id = $v; }
    public function getAssignedAdminId(): ?ObjectId { return BaseTransformer::normalizeId($this->assigned_admin_id ?? null); }
    public function setAssignedAdminId(?ObjectId $v): void { $this->assigned_admin_id = $v; }
    public function getCancelReason(): ?string { return $this->cancel_reason ?? null; }
    public function setCancelReason(?string $v): void { $this->cancel_reason = $v; }
    public function getCancelledAt(): ?int { return isset($this->cancelled_at) ? (int) $this->cancelled_at : null; }
    public function setCancelledAt(?int $v): void { $this->cancelled_at = $v; }
    public function getCompletedAt(): ?int { return isset($this->completed_at) ? (int) $this->completed_at : null; }
    public function setCompletedAt(?int $v): void { $this->completed_at = $v; }
    public function getEInvoiceId(): ?ObjectId { return BaseTransformer::normalizeId($this->e_invoice_id ?? null); }
    public function setEInvoiceId(?ObjectId $v): void { $this->e_invoice_id = $v; }
    public function getSource(): array { return $this->source ?? []; }
    public function setSource(array $v): void { $this->source = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
