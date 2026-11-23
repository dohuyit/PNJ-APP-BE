<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Lịch sử dùng coupon — unique {coupon_id, order_id}; đếm theo khách bằng {coupon_id, customer_id}.
 */
class CouponUsage extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'coupon_usages';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'coupon_id',
        'code',
        'customer_id',
        'phone',
        'order_id',
        'discount_amount',
        'used_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCouponId(): ?ObjectId { return BaseTransformer::normalizeId($this->coupon_id ?? null); }
    public function setCouponId(?ObjectId $v): void { $this->coupon_id = $v; }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getPhone(): ?string { return $this->phone ?? null; }
    public function setPhone(?string $v): void { $this->phone = $v; }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getDiscountAmount(): ?int { return isset($this->discount_amount) ? (int) $this->discount_amount : null; }
    public function setDiscountAmount(?int $v): void { $this->discount_amount = $v; }
    public function getUsedAt(): ?int { return isset($this->used_at) ? (int) $this->used_at : null; }
    public function setUsedAt(?int $v): void { $this->used_at = $v; }
}
