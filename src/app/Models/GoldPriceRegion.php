<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Vùng niêm yết giá vàng — HCM, Hà Nội, Đà Nẵng, Miền Tây, Tây Nguyên, Đông Nam Bộ.
 * Khác với `regions` (vùng kinh doanh khuyến mãi).
 */
class GoldPriceRegion extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'gold_price_regions';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',
        'name',
        'province_codes',
        'sort',
        'is_default',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getProvinceCodes(): array { return $this->province_codes ?? []; }
    public function setProvinceCodes(array $v): void { $this->province_codes = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getIsDefault(): bool { return (bool) ($this->is_default ?? false); }
    public function setIsDefault(bool $v): void { $this->is_default = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
