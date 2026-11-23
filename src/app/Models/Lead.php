<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Yêu cầu tư vấn — Gọi ngay, Đặt đơn tại cửa hàng, Quà tặng doanh nghiệp, Bán sỉ.
 */
class Lead extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'leads';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'type',                 // callback | store_order | corporate_gift | wholesale
        'full_name',
        'phone',
        'email',
        'company',
        'product_id',
        'store_id',
        'message',
        'status',               // new | contacted | converted | closed
        'assigned_admin_id',
        'notes',                // [{admin_id, content, at}]
        'source_url',
        'created_at',
        'updated_at',
    ];

    public const TYPE_CALLBACK = 'callback';
    public const TYPE_STORE_ORDER = 'store_order';
    public const TYPE_CORPORATE_GIFT = 'corporate_gift';
    public const TYPE_WHOLESALE = 'wholesale';

    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_CONVERTED = 'converted';
    public const STATUS_CLOSED = 'closed';

    public static function getAllType(): array
    {
        return [
            self::TYPE_CALLBACK => 'Gọi lại',
            self::TYPE_STORE_ORDER => 'Đặt đơn tại cửa hàng',
            self::TYPE_CORPORATE_GIFT => 'Quà doanh nghiệp',
            self::TYPE_WHOLESALE => 'Bán sỉ',
        ];
    }

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_NEW => 'Mới',
            self::STATUS_CONTACTED => 'Đã liên hệ',
            self::STATUS_CONVERTED => 'Đã chuyển đổi',
            self::STATUS_CLOSED => 'Đóng',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getFullName(): ?string { return $this->full_name ?? null; }
    public function setFullName(?string $v): void { $this->full_name = $v; }
    public function getPhone(): ?string { return $this->phone ?? null; }
    public function setPhone(?string $v): void { $this->phone = $v; }
    public function getEmail(): ?string { return $this->email ?? null; }
    public function setEmail(?string $v): void { $this->email = $v; }
    public function getCompany(): ?string { return $this->company ?? null; }
    public function setCompany(?string $v): void { $this->company = $v; }
    public function getProductId(): ?ObjectId { return BaseTransformer::normalizeId($this->product_id ?? null); }
    public function setProductId(?ObjectId $v): void { $this->product_id = $v; }
    public function getStoreId(): ?ObjectId { return BaseTransformer::normalizeId($this->store_id ?? null); }
    public function setStoreId(?ObjectId $v): void { $this->store_id = $v; }
    public function getMessage(): ?string { return $this->message ?? null; }
    public function setMessage(?string $v): void { $this->message = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getAssignedAdminId(): ?ObjectId { return BaseTransformer::normalizeId($this->assigned_admin_id ?? null); }
    public function setAssignedAdminId(?ObjectId $v): void { $this->assigned_admin_id = $v; }
    public function getNotes(): array { return $this->notes ?? []; }
    public function setNotes(array $v): void { $this->notes = $v; }
    public function getSourceUrl(): ?string { return $this->source_url ?? null; }
    public function setSourceUrl(?string $v): void { $this->source_url = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
