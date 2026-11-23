<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Dòng hàng — Trang sức Ý, ECZ, CZ, Kim cương, Đá màu, Ngọc trai, Vỏ, Bạc...
 * short_description hiện trong tab "Dòng hàng nổi bật" trang chủ.
 */
class ProductLine extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'product_lines';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'slug',
        'short_description',
        'banner_file_id',
        'is_featured_home',
        'sort',
        'status',
        'seo',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_DRAFT => 'Nháp',
            self::STATUS_ACTIVE => 'Đang hoạt động',
            self::STATUS_INACTIVE => 'Tạm ẩn',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getSlug(): ?string { return $this->slug ?? null; }
    public function setSlug(?string $v): void { $this->slug = $v; }
    public function getShortDescription(): ?string { return $this->short_description ?? null; }
    public function setShortDescription(?string $v): void { $this->short_description = $v; }
    public function getBannerFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->banner_file_id ?? null); }
    public function setBannerFileId(?ObjectId $v): void { $this->banner_file_id = $v; }
    public function getIsFeaturedHome(): bool { return (bool) ($this->is_featured_home ?? false); }
    public function setIsFeaturedHome(bool $v): void { $this->is_featured_home = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getSeo(): array { return $this->seo ?? []; }
    public function setSeo(array $v): void { $this->seo = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
