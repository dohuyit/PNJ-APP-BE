<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Bộ sưu tập (collections) — BST cưới, BST theo chủ đề, BST theo mùa...
 * Tên class là ProductCollection để tránh đụng Laravel Collection.
 */
class ProductCollection extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'collections';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'slug',
        'brand_id',
        'description',
        'cover_file_id',
        'banner_file_ids',   // [ObjectId]
        'launch_date',
        'is_wedding',        // BST cưới (hiện trong mega menu)
        'is_new_badge',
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
    public function getBrandId(): ?ObjectId { return BaseTransformer::normalizeId($this->brand_id ?? null); }
    public function setBrandId(?ObjectId $v): void { $this->brand_id = $v; }
    public function getDescription(): ?string { return $this->description ?? null; }
    public function setDescription(?string $v): void { $this->description = $v; }
    public function getCoverFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->cover_file_id ?? null); }
    public function setCoverFileId(?ObjectId $v): void { $this->cover_file_id = $v; }
    public function getBannerFileIds(): array { return $this->banner_file_ids ?? []; }
    public function setBannerFileIds(array $v): void { $this->banner_file_ids = $v; }
    public function getLaunchDate(): ?int { return isset($this->launch_date) ? (int) $this->launch_date : null; }
    public function setLaunchDate(?int $v): void { $this->launch_date = $v; }
    public function getIsWedding(): bool { return (bool) ($this->is_wedding ?? false); }
    public function setIsWedding(bool $v): void { $this->is_wedding = $v; }
    public function getIsNewBadge(): bool { return (bool) ($this->is_new_badge ?? false); }
    public function setIsNewBadge(bool $v): void { $this->is_new_badge = $v; }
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
