<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Landing page tuỳ biến — /disneypnj/, /trang-suc-thang-11/...
 * blocks[] cùng cấu trúc home_sections.config.
 */
class LandingPage extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'landing_pages';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'slug',
        'title',
        'blocks',           // [{type, config}]
        'product_query',    // {category_ids, brand_ids, collection_ids, attrs}
        'seo',
        'start_at',
        'end_at',
        'status',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getSlug(): ?string { return $this->slug ?? null; }
    public function setSlug(?string $v): void { $this->slug = $v; }
    public function getTitle(): ?string { return $this->title ?? null; }
    public function setTitle(?string $v): void { $this->title = $v; }
    public function getBlocks(): array { return $this->blocks ?? []; }
    public function setBlocks(array $v): void { $this->blocks = $v; }
    public function getProductQuery(): array { return $this->product_query ?? []; }
    public function setProductQuery(array $v): void { $this->product_query = $v; }
    public function getSeo(): array { return $this->seo ?? []; }
    public function setSeo(array $v): void { $this->seo = $v; }
    public function getStartAt(): ?int { return isset($this->start_at) ? (int) $this->start_at : null; }
    public function setStartAt(?int $v): void { $this->start_at = $v; }
    public function getEndAt(): ?int { return isset($this->end_at) ? (int) $this->end_at : null; }
    public function setEndAt(?int $v): void { $this->end_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
