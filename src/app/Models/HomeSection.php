<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Khối trang chủ — admin kéo thả để sắp xếp.
 * config phụ thuộc type: product_tabs, product_line_tabs, category_icons, usp, html...
 */
class HomeSection extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'home_sections';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'type',             // hero_slider | usp | category_icons | brand_carousel | product_tabs | collection_products | product_line_tabs | post_list | html
        'title',
        'sort',
        'status',
        'config',           // depends on type
        'created_at',
        'updated_at',
    ];

    public const TYPE_HERO_SLIDER = 'hero_slider';
    public const TYPE_USP = 'usp';
    public const TYPE_CATEGORY_ICONS = 'category_icons';
    public const TYPE_BRAND_CAROUSEL = 'brand_carousel';
    public const TYPE_PRODUCT_TABS = 'product_tabs';
    public const TYPE_COLLECTION_PRODUCTS = 'collection_products';
    public const TYPE_PRODUCT_LINE_TABS = 'product_line_tabs';
    public const TYPE_POST_LIST = 'post_list';
    public const TYPE_HTML = 'html';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getTitle(): ?string { return $this->title ?? null; }
    public function setTitle(?string $v): void { $this->title = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getConfig(): array { return $this->config ?? []; }
    public function setConfig(array $v): void { $this->config = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
