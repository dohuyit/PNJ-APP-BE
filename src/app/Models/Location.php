<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Địa chỉ hành chính 2 cấp sau sáp nhập (tỉnh / phường).
 * old_codes[]: mapping mã cũ → phục vụ "Tra cứu nhanh địa chỉ sau sáp nhập".
 * express_3h_available: có giao 3H hay không.
 */
class Location extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'locations';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',                     // mã hành chính
        'name',
        'full_name',
        'level',                    // province | ward
        'parent_code',
        'old_codes',                // mapping trước sáp nhập
        'shipping_zone',
        'express_3h_available',
        'sort',
        'created_at',
        'updated_at',
    ];

    public const LEVEL_PROVINCE = 'province';
    public const LEVEL_WARD = 'ward';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getFullName(): ?string { return $this->full_name ?? null; }
    public function setFullName(?string $v): void { $this->full_name = $v; }
    public function getLevel(): ?string { return $this->level ?? null; }
    public function setLevel(?string $v): void { $this->level = $v; }
    public function getParentCode(): ?string { return $this->parent_code ?? null; }
    public function setParentCode(?string $v): void { $this->parent_code = $v; }
    public function getOldCodes(): array { return $this->old_codes ?? []; }
    public function setOldCodes(array $v): void { $this->old_codes = $v; }
    public function getShippingZone(): ?string { return $this->shipping_zone ?? null; }
    public function setShippingZone(?string $v): void { $this->shipping_zone = $v; }
    public function getExpress3hAvailable(): bool { return (bool) ($this->express_3h_available ?? false); }
    public function setExpress3hAvailable(bool $v): void { $this->express_3h_available = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
