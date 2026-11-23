<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Nhật ký đồng ý dữ liệu cá nhân — bằng chứng tuân thủ (NĐ 13).
 * Append-only: chỉ thêm, không sửa.
 */
class Consent extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'consents';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'customer_id',
        'phone',
        'type',             // marketing | personal_data
        'granted',
        'policy_version',
        'source',           // checkout | register | account
        'order_id',
        'ip',
        'user_agent',
        'created_at',
    ];

    public const TYPE_MARKETING = 'marketing';
    public const TYPE_PERSONAL_DATA = 'personal_data';

    public const SOURCE_CHECKOUT = 'checkout';
    public const SOURCE_REGISTER = 'register';
    public const SOURCE_ACCOUNT = 'account';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getPhone(): ?string { return $this->phone ?? null; }
    public function setPhone(?string $v): void { $this->phone = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getGranted(): bool { return (bool) ($this->granted ?? false); }
    public function setGranted(bool $v): void { $this->granted = $v; }
    public function getPolicyVersion(): ?string { return $this->policy_version ?? null; }
    public function setPolicyVersion(?string $v): void { $this->policy_version = $v; }
    public function getSource(): ?string { return $this->source ?? null; }
    public function setSource(?string $v): void { $this->source = $v; }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getIp(): ?string { return $this->ip ?? null; }
    public function setIp(?string $v): void { $this->ip = $v; }
    public function getUserAgent(): ?string { return $this->user_agent ?? null; }
    public function setUserAgent(?string $v): void { $this->user_agent = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
}
