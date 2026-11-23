<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Giỏ hàng — khách đăng nhập (customer_id) hoặc vãng lai (session_id).
 * items[] có cờ selected để UI checkbox từng dòng.
 * expires_at TTL 30 ngày cho giỏ vãng lai.
 */
class Cart extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'carts';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'customer_id',
        'session_id',
        'items',          // [{_id, product_id, variant_id, sku, size, qty, selected, price_snapshot, added_at}]
        'coupon_codes',
        'expires_at',     // TTL
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getSessionId(): ?string { return $this->session_id ?? null; }
    public function setSessionId(?string $v): void { $this->session_id = $v; }
    public function getItems(): array { return $this->items ?? []; }
    public function setItems(array $v): void { $this->items = $v; }
    public function getCouponCodes(): array { return $this->coupon_codes ?? []; }
    public function setCouponCodes(array $v): void { $this->coupon_codes = $v; }
    public function getExpiresAt(): ?int { return isset($this->expires_at) ? (int) $this->expires_at : null; }
    public function setExpiresAt(?int $v): void { $this->expires_at = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
