<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Coupon — mã giảm giá cụ thể gắn với 1 promotion.
 * public = dùng chung; personal = gán customer_id cụ thể.
 * is_listed = hiển trong "Chọn ưu đãi có sẵn" ở checkout.
 */
class Coupon extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'coupons';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',                         // unique, upper-case
        'promotion_id',
        'type',                         // public | personal
        'customer_id',                  // null nếu public
        'usage_limit_total',
        'usage_limit_per_customer',
        'used_count',
        'is_listed',
        'start_at',
        'end_at',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public const TYPE_PUBLIC = 'public';
    public const TYPE_PERSONAL = 'personal';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_EXPIRED = 'expired';

    public static function getAllType(): array
    {
        return [
            self::TYPE_PUBLIC => 'Công khai',
            self::TYPE_PERSONAL => 'Cá nhân',
        ];
    }

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_ACTIVE => 'Đang hoạt động',
            self::STATUS_INACTIVE => 'Tạm ẩn',
            self::STATUS_EXPIRED => 'Hết hạn',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v ? mb_strtoupper($v) : $v; }
    public function getPromotionId(): ?ObjectId { return BaseTransformer::normalizeId($this->promotion_id ?? null); }
    public function setPromotionId(?ObjectId $v): void { $this->promotion_id = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getUsageLimitTotal(): ?int { return isset($this->usage_limit_total) ? (int) $this->usage_limit_total : null; }
    public function setUsageLimitTotal(?int $v): void { $this->usage_limit_total = $v; }
    public function getUsageLimitPerCustomer(): ?int { return isset($this->usage_limit_per_customer) ? (int) $this->usage_limit_per_customer : null; }
    public function setUsageLimitPerCustomer(?int $v): void { $this->usage_limit_per_customer = $v; }
    public function getUsedCount(): int { return (int) ($this->used_count ?? 0); }
    public function setUsedCount(int $v): void { $this->used_count = $v; }
    public function getIsListed(): bool { return (bool) ($this->is_listed ?? false); }
    public function setIsListed(bool $v): void { $this->is_listed = $v; }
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
