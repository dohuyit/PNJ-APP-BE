<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Khuyến mãi — engine "điều kiện + hành động".
 * Thay vì mỗi kiểu 1 bảng, tất cả dùng chung schema:
 *  - type: product_discount | gift_with_purchase | tiered_quantity | order_threshold_gift | payment_method | coupon
 *  - scope: sản phẩm áp dụng
 *  - conditions: ngưỡng + ràng buộc
 *  - actions: discount/gift
 *  - badge: hiển thị trên card / chi tiết
 */
class Promotion extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'promotions';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'code',
        'description_html',
        'terms_url',
        'type',
        'scope',            // {product_ids, category_ids, brand_ids, collection_ids, product_line_ids, exclude_product_ids, all_products}
        'conditions',       // {min_order_amount, min_qty, payment_method_codes, customer_tier_codes, channels, region_codes, first_order_only}
        'actions',          // {discount_type: percent|fixed, discount_value, max_discount, tiers:[{min_qty, percent}], gifts:[{product_id, qty, max_value}]}
        'badge',            // {text, style: gift|discount|star, show_on_card, show_on_detail}
        'priority',
        'stackable',
        'usage_limit',
        'used_count',
        'start_at',
        'end_at',
        'status',           // draft | scheduled | running | paused | ended
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public const TYPE_PRODUCT_DISCOUNT = 'product_discount';
    public const TYPE_GIFT_WITH_PURCHASE = 'gift_with_purchase';
    public const TYPE_TIERED_QUANTITY = 'tiered_quantity';
    public const TYPE_ORDER_THRESHOLD_GIFT = 'order_threshold_gift';
    public const TYPE_PAYMENT_METHOD = 'payment_method';
    public const TYPE_COUPON = 'coupon';

    public const DISCOUNT_PERCENT = 'percent';
    public const DISCOUNT_FIXED = 'fixed';

    public const BADGE_STYLE_GIFT = 'gift';
    public const BADGE_STYLE_DISCOUNT = 'discount';
    public const BADGE_STYLE_STAR = 'star';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_RUNNING = 'running';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_ENDED = 'ended';

    public static function getAllType(): array
    {
        return [
            self::TYPE_PRODUCT_DISCOUNT => 'Giảm giá sản phẩm',
            self::TYPE_GIFT_WITH_PURCHASE => 'Mua kèm quà',
            self::TYPE_TIERED_QUANTITY => 'Mua càng nhiều giá càng yêu',
            self::TYPE_ORDER_THRESHOLD_GIFT => 'Tặng quà theo hoá đơn',
            self::TYPE_PAYMENT_METHOD => 'Giảm theo ví thanh toán',
            self::TYPE_COUPON => 'Mã giảm giá',
        ];
    }

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_DRAFT => 'Nháp',
            self::STATUS_SCHEDULED => 'Đã lên lịch',
            self::STATUS_RUNNING => 'Đang chạy',
            self::STATUS_PAUSED => 'Tạm dừng',
            self::STATUS_ENDED => 'Đã kết thúc',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getDescriptionHtml(): ?string { return $this->description_html ?? null; }
    public function setDescriptionHtml(?string $v): void { $this->description_html = $v; }
    public function getTermsUrl(): ?string { return $this->terms_url ?? null; }
    public function setTermsUrl(?string $v): void { $this->terms_url = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getScope(): array { return $this->scope ?? []; }
    public function setScope(array $v): void { $this->scope = $v; }
    public function getConditions(): array { return $this->conditions ?? []; }
    public function setConditions(array $v): void { $this->conditions = $v; }
    public function getActions(): array { return $this->actions ?? []; }
    public function setActions(array $v): void { $this->actions = $v; }
    public function getBadge(): array { return $this->badge ?? []; }
    public function setBadge(array $v): void { $this->badge = $v; }
    public function getPriority(): int { return (int) ($this->priority ?? 0); }
    public function setPriority(int $v): void { $this->priority = $v; }
    public function getStackable(): bool { return (bool) ($this->stackable ?? false); }
    public function setStackable(bool $v): void { $this->stackable = $v; }
    public function getUsageLimit(): ?int { return isset($this->usage_limit) ? (int) $this->usage_limit : null; }
    public function setUsageLimit(?int $v): void { $this->usage_limit = $v; }
    public function getUsedCount(): int { return (int) ($this->used_count ?? 0); }
    public function setUsedCount(int $v): void { $this->used_count = $v; }
    public function getStartAt(): ?int { return isset($this->start_at) ? (int) $this->start_at : null; }
    public function setStartAt(?int $v): void { $this->start_at = $v; }
    public function getEndAt(): ?int { return isset($this->end_at) ? (int) $this->end_at : null; }
    public function setEndAt(?int $v): void { $this->end_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
