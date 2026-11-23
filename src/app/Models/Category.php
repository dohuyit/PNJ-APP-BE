<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Danh mục cây — Chủng loại trong mega menu / breadcrumb / URL.
 * ancestors[] + path phục vụ query breadcrumb + nhánh con bằng 1 index.
 * icon_file_id, thumbnail_file_id, banner_file_ids[] → ref files.
 */
class Category extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'categories';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'slug',
        'parent_id',
        'ancestors',        // [{_id, name, slug}]
        'path',             // "/trang-suc-cuoi/nhan" — index prefix
        'type',             // jewelry | watch | diamond | gift | egift | collectible
        'audiences',        // ["female","male","kids","unisex"]
        'icon_file_id',
        'thumbnail_file_id',
        'banner_file_ids',  // [ObjectId]
        'description',
        'content_html',
        'attribute_set_id',
        'filter_codes',     // ["material","gold_karat",...]
        'default_sort',     // newest|best_selling|price_asc|price_desc|featured
        'size_guide_id',
        'sort',
        'status',           // draft|active|inactive
        'is_featured',
        'seo',              // {title, description, keywords, canonical, og_image_file_id, noindex}
        'created_by',
        'updated_by',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    public const TYPE_JEWELRY = 'jewelry';
    public const TYPE_WATCH = 'watch';
    public const TYPE_DIAMOND = 'diamond';
    public const TYPE_GIFT = 'gift';
    public const TYPE_EGIFT = 'egift';
    public const TYPE_COLLECTIBLE = 'collectible';

    public const AUDIENCE_FEMALE = 'female';
    public const AUDIENCE_MALE = 'male';
    public const AUDIENCE_KIDS = 'kids';
    public const AUDIENCE_UNISEX = 'unisex';

    public const SORT_NEWEST = 'newest';
    public const SORT_BEST_SELLING = 'best_selling';
    public const SORT_PRICE_ASC = 'price_asc';
    public const SORT_PRICE_DESC = 'price_desc';
    public const SORT_FEATURED = 'featured';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function getAllType(): array
    {
        return [
            self::TYPE_JEWELRY => 'Trang sức',
            self::TYPE_WATCH => 'Đồng hồ',
            self::TYPE_DIAMOND => 'Kim cương',
            self::TYPE_GIFT => 'Quà tặng',
            self::TYPE_EGIFT => 'E-Gift',
            self::TYPE_COLLECTIBLE => 'Sưu tầm',
        ];
    }

    public static function getAllAudience(): array
    {
        return [
            self::AUDIENCE_FEMALE => 'Nữ',
            self::AUDIENCE_MALE => 'Nam',
            self::AUDIENCE_KIDS => 'Trẻ em',
            self::AUDIENCE_UNISEX => 'Unisex',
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
    public function getParentId(): ?ObjectId { return BaseTransformer::normalizeId($this->parent_id ?? null); }
    public function setParentId(?ObjectId $v): void { $this->parent_id = $v; }
    public function getAncestors(): array { return $this->ancestors ?? []; }
    public function setAncestors(array $v): void { $this->ancestors = $v; }
    public function getPath(): ?string { return $this->path ?? null; }
    public function setPath(?string $v): void { $this->path = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getAudiences(): array { return $this->audiences ?? []; }
    public function setAudiences(array $v): void { $this->audiences = $v; }
    public function getIconFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->icon_file_id ?? null); }
    public function setIconFileId(?ObjectId $v): void { $this->icon_file_id = $v; }
    public function getThumbnailFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->thumbnail_file_id ?? null); }
    public function setThumbnailFileId(?ObjectId $v): void { $this->thumbnail_file_id = $v; }
    public function getBannerFileIds(): array { return $this->banner_file_ids ?? []; }
    public function setBannerFileIds(array $v): void { $this->banner_file_ids = $v; }
    public function getDescription(): ?string { return $this->description ?? null; }
    public function setDescription(?string $v): void { $this->description = $v; }
    public function getContentHtml(): ?string { return $this->content_html ?? null; }
    public function setContentHtml(?string $v): void { $this->content_html = $v; }
    public function getAttributeSetId(): ?ObjectId { return BaseTransformer::normalizeId($this->attribute_set_id ?? null); }
    public function setAttributeSetId(?ObjectId $v): void { $this->attribute_set_id = $v; }
    public function getFilterCodes(): array { return $this->filter_codes ?? []; }
    public function setFilterCodes(array $v): void { $this->filter_codes = $v; }
    public function getDefaultSort(): ?string { return $this->default_sort ?? null; }
    public function setDefaultSort(?string $v): void { $this->default_sort = $v; }
    public function getSizeGuideId(): ?ObjectId { return BaseTransformer::normalizeId($this->size_guide_id ?? null); }
    public function setSizeGuideId(?ObjectId $v): void { $this->size_guide_id = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getIsFeatured(): bool { return (bool) ($this->is_featured ?? false); }
    public function setIsFeatured(bool $v): void { $this->is_featured = $v; }
    public function getSeo(): array { return $this->seo ?? []; }
    public function setSeo(array $v): void { $this->seo = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
    public function getDeletedAt(): ?int { return isset($this->deleted_at) ? (int) $this->deleted_at : null; }
    public function setDeletedAt(?int $v): void { $this->deleted_at = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
