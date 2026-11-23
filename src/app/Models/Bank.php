<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Danh sách ngân hàng — hỗ trợ trả góp 0%, chuyển khoản.
 */
class Bank extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'banks';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',
        'name',
        'short_name',
        'logo_file_id',
        'supports_installment',
        'sort',
        'status',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getShortName(): ?string { return $this->short_name ?? null; }
    public function setShortName(?string $v): void { $this->short_name = $v; }
    public function getLogoFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->logo_file_id ?? null); }
    public function setLogoFileId(?ObjectId $v): void { $this->logo_file_id = $v; }
    public function getSupportsInstallment(): bool { return (bool) ($this->supports_installment ?? false); }
    public function setSupportsInstallment(bool $v): void { $this->supports_installment = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
