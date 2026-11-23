<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Vùng kinh doanh — HCM, Miền Bắc, Miền Trung, Tây Nguyên, Đông Nam Bộ, Miền Tây.
 * Dùng cho khuyến mãi theo vùng (khác gold_price_regions).
 */
class Region extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'regions';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',
        'name',
        'province_codes',
        'banner_file_id',
        'sort',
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
    public function getBannerFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->banner_file_id ?? null); }
    public function setBannerFileId(?ObjectId $v): void { $this->banner_file_id = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
