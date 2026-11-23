<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Banner — nhiều vị trí (home_hero, home_brand_carousel, category_top, mega_menu, popup...).
 * image_desktop_file_id + image_mobile_file_id responsive riêng.
 */
class Banner extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'banners';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'position',             // home_hero | home_brand_carousel | category_top | mega_menu | popup | promo_page | store_page
        'title',
        'image_desktop_file_id',
        'image_mobile_file_id',
        'link_url',
        'target_ids',
        'region_codes',
        'sort',
        'start_at',
        'end_at',
        'status',
        'click_count',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public const POSITION_HOME_HERO = 'home_hero';
    public const POSITION_HOME_BRAND_CAROUSEL = 'home_brand_carousel';
    public const POSITION_CATEGORY_TOP = 'category_top';
    public const POSITION_MEGA_MENU = 'mega_menu';
    public const POSITION_POPUP = 'popup';
    public const POSITION_PROMO_PAGE = 'promo_page';
    public const POSITION_STORE_PAGE = 'store_page';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getPosition(): ?string { return $this->position ?? null; }
    public function setPosition(?string $v): void { $this->position = $v; }
    public function getTitle(): ?string { return $this->title ?? null; }
    public function setTitle(?string $v): void { $this->title = $v; }
    public function getImageDesktopFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->image_desktop_file_id ?? null); }
    public function setImageDesktopFileId(?ObjectId $v): void { $this->image_desktop_file_id = $v; }
    public function getImageMobileFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->image_mobile_file_id ?? null); }
    public function setImageMobileFileId(?ObjectId $v): void { $this->image_mobile_file_id = $v; }
    public function getLinkUrl(): ?string { return $this->link_url ?? null; }
    public function setLinkUrl(?string $v): void { $this->link_url = $v; }
    public function getTargetIds(): array { return $this->target_ids ?? []; }
    public function setTargetIds(array $v): void { $this->target_ids = $v; }
    public function getRegionCodes(): array { return $this->region_codes ?? []; }
    public function setRegionCodes(array $v): void { $this->region_codes = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStartAt(): ?int { return isset($this->start_at) ? (int) $this->start_at : null; }
    public function setStartAt(?int $v): void { $this->start_at = $v; }
    public function getEndAt(): ?int { return isset($this->end_at) ? (int) $this->end_at : null; }
    public function setEndAt(?int $v): void { $this->end_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getClickCount(): int { return (int) ($this->click_count ?? 0); }
    public function setClickCount(int $v): void { $this->click_count = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
