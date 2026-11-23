<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Chuyên mục blog — cây 2 cấp (Mix & Match → Cẩm nang cưới, Kiến thức, Cung – Mệnh, Tin tức, Giá vàng, Dịch vụ...).
 */
class PostCategory extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'post_categories';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'slug',
        'parent_id',
        'ancestors',
        'path',             // "/blog/thoi-trang/cam-nang-cuoi/"
        'description',
        'sort',
        'seo',
        'created_at',
        'updated_at',
    ];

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
    public function getDescription(): ?string { return $this->description ?? null; }
    public function setDescription(?string $v): void { $this->description = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getSeo(): array { return $this->seo ?? []; }
    public function setSeo(array $v): void { $this->seo = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
