<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Giao dịch điểm — earn / redeem / adjust / expire.
 * balance_after = số dư sau giao dịch; reason + order_id để truy nguồn.
 */
class LoyaltyTransaction extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'loyalty_transactions';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'customer_id',
        'type',             // earn | redeem | adjust | expire
        'points',           // +/-
        'balance_after',
        'order_id',
        'reason',
        'created_by',
        'created_at',
    ];

    public const TYPE_EARN = 'earn';
    public const TYPE_REDEEM = 'redeem';
    public const TYPE_ADJUST = 'adjust';
    public const TYPE_EXPIRE = 'expire';

    public static function getAllType(): array
    {
        return [
            self::TYPE_EARN => 'Tích điểm',
            self::TYPE_REDEEM => 'Dùng điểm',
            self::TYPE_ADJUST => 'Điều chỉnh',
            self::TYPE_EXPIRE => 'Hết hạn',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getPoints(): int { return (int) ($this->points ?? 0); }
    public function setPoints(int $v): void { $this->points = $v; }
    public function getBalanceAfter(): int { return (int) ($this->balance_after ?? 0); }
    public function setBalanceAfter(int $v): void { $this->balance_after = $v; }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getReason(): ?string { return $this->reason ?? null; }
    public function setReason(?string $v): void { $this->reason = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
}
