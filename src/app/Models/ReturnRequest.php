<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Thu đổi 48h / hoàn tiền / bảo hành.
 * media[] mỗi item {file_id, type}. history[] theo trình tự xử lý.
 */
class ReturnRequest extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'return_requests';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'order_id',
        'customer_id',
        'items',            // [{sku, qty, reason}]
        'type',             // exchange | refund | warranty
        'media',            // [{file_id, type}]
        'status',           // requested | approved | rejected | received | refunded | closed
        'refund_amount',
        'refund_method',
        'handled_by',       // admin user_id
        'history',          // [{at, by, action, note}]
        'created_at',
        'updated_at',
    ];

    public const TYPE_EXCHANGE = 'exchange';
    public const TYPE_REFUND = 'refund';
    public const TYPE_WARRANTY = 'warranty';

    public const STATUS_REQUESTED = 'requested';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_RECEIVED = 'received';
    public const STATUS_REFUNDED = 'refunded';
    public const STATUS_CLOSED = 'closed';

    public static function getAllType(): array
    {
        return [
            self::TYPE_EXCHANGE => 'Thu đổi',
            self::TYPE_REFUND => 'Hoàn tiền',
            self::TYPE_WARRANTY => 'Bảo hành',
        ];
    }

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_REQUESTED => 'Mới yêu cầu',
            self::STATUS_APPROVED => 'Đã duyệt',
            self::STATUS_REJECTED => 'Từ chối',
            self::STATUS_RECEIVED => 'Đã nhận hàng',
            self::STATUS_REFUNDED => 'Đã hoàn',
            self::STATUS_CLOSED => 'Đã đóng',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getItems(): array { return $this->items ?? []; }
    public function setItems(array $v): void { $this->items = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getMedia(): array { return $this->media ?? []; }
    public function setMedia(array $v): void { $this->media = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getRefundAmount(): ?int { return isset($this->refund_amount) ? (int) $this->refund_amount : null; }
    public function setRefundAmount(?int $v): void { $this->refund_amount = $v; }
    public function getRefundMethod(): ?string { return $this->refund_method ?? null; }
    public function setRefundMethod(?string $v): void { $this->refund_method = $v; }
    public function getHandledBy(): ?ObjectId { return BaseTransformer::normalizeId($this->handled_by ?? null); }
    public function setHandledBy(?ObjectId $v): void { $this->handled_by = $v; }
    public function getHistory(): array { return $this->history ?? []; }
    public function setHistory(array $v): void { $this->history = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
