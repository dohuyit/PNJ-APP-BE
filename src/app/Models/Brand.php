<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Thương hiệu — PNJ / STYLE / ARTA / Disney / Rado / Citizen...
 * Landing /disneypnj/, /sanrio/ dùng slug này.
 */
class Brand extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'brands';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'slug',
        'logo_file_id',
        'showcase_image_file_id',
        'cover_file_ids',
        'description',
        'group',          // product | retail | partnership | watch_maker
        'origin',         // swiss | japan | fashion
        'is_new_badge',
        'is_featured',
        'sort',
        'status',
        'seo',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public const GROUP_PRODUCT = 'product';
    public const GROUP_RETAIL = 'retail';
    public const GROUP_PARTNERSHIP = 'partnership';
    public const GROUP_WATCH_MAKER = 'watch_maker';

    public const ORIGIN_SWISS = 'swiss';
    public const ORIGIN_JAPAN = 'japan';
    public const ORIGIN_FASHION = 'fashion';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function getAllGroup(): array
    {
        return [
            self::GROUP_PRODUCT => 'Thương hiệu sản phẩm',
            self::GROUP_RETAIL => 'Chuỗi bán lẻ',
            self::GROUP_PARTNERSHIP => 'Hợp tác',
            self::GROUP_WATCH_MAKER => 'Hãng đồng hồ',
        ];
    }

    public static function getAllOrigin(): array
    {
        return [
            self::ORIGIN_SWISS => 'Thụy Sĩ',
            self::ORIGIN_JAPAN => 'Nhật Bản',
            self::ORIGIN_FASHION => 'Thời trang',
        ];
    }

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
    public function getLogoFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->logo_file_id ?? null); }
    public function setLogoFileId(?ObjectId $v): void { $this->logo_file_id = $v; }
    public function getShowcaseImageFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->showcase_image_file_id ?? null); }
    public function setShowcaseImageFileId(?ObjectId $v): void { $this->showcase_image_file_id = $v; }
    public function getCoverFileIds(): array
    {
        $ids = $this->cover_file_ids ?? [];
        if (!is_array($ids)) { return []; }
        return array_values(array_filter(array_map(fn($x) => BaseTransformer::normalizeId($x), $ids)));
    }
    public function setCoverFileIds(array $v): void { $this->cover_file_ids = $v; }
    public function getDescription(): ?string { return $this->description ?? null; }
    public function setDescription(?string $v): void { $this->description = $v; }
    public function getGroup(): ?string { return $this->group ?? null; }
    public function setGroup(?string $v): void { $this->group = $v; }
    public function getOrigin(): ?string { return $this->origin ?? null; }
    public function setOrigin(?string $v): void { $this->origin = $v; }
    public function getIsNewBadge(): bool { return (bool) ($this->is_new_badge ?? false); }
    public function setIsNewBadge(bool $v): void { $this->is_new_badge = $v; }
    public function getIsFeatured(): bool { return (bool) ($this->is_featured ?? false); }
    public function setIsFeatured(bool $v): void { $this->is_featured = $v; }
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
