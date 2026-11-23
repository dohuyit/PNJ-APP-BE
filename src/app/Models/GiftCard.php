<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Phiếu quà tặng điện tử (E-Gift). Mệnh giá bán = product type: egift.
 * code mã hoá, pin_hash → bảo vệ. balance giảm dần khi dùng.
 * redemptions[] theo dõi mỗi lần sử dụng.
 */
class GiftCard extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'gift_cards';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',                     // unique, mã hoá
        'pin_hash',
        'product_id',
        'order_id',
        'face_value',
        'balance',
        'purchaser_customer_id',
        'recipient',                // {name, phone, email, message}
        'issued_at',
        'expires_at',
        'status',                   // active | redeemed | expired | void
        'redemptions',              // [{order_id, amount, at}]
        'created_at',
        'updated_at',
    ];

    protected $hidden = ['pin_hash'];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_REDEEMED = 'redeemed';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_VOID = 'void';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getPinHash(): ?string { return $this->pin_hash ?? null; }
    public function setPinHash(?string $v): void { $this->pin_hash = $v; }
    public function getProductId(): ?ObjectId { return BaseTransformer::normalizeId($this->product_id ?? null); }
    public function setProductId(?ObjectId $v): void { $this->product_id = $v; }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getFaceValue(): ?int { return isset($this->face_value) ? (int) $this->face_value : null; }
    public function setFaceValue(?int $v): void { $this->face_value = $v; }
    public function getBalance(): ?int { return isset($this->balance) ? (int) $this->balance : null; }
    public function setBalance(?int $v): void { $this->balance = $v; }
    public function getPurchaserCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->purchaser_customer_id ?? null); }
    public function setPurchaserCustomerId(?ObjectId $v): void { $this->purchaser_customer_id = $v; }
    public function getRecipient(): array { return $this->recipient ?? []; }
    public function setRecipient(array $v): void { $this->recipient = $v; }
    public function getIssuedAt(): ?int { return isset($this->issued_at) ? (int) $this->issued_at : null; }
    public function setIssuedAt(?int $v): void { $this->issued_at = $v; }
    public function getExpiresAt(): ?int { return isset($this->expires_at) ? (int) $this->expires_at : null; }
    public function setExpiresAt(?int $v): void { $this->expires_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getRedemptions(): array { return $this->redemptions ?? []; }
    public function setRedemptions(array $v): void { $this->redemptions = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
