<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Bài viết blog — title, excerpt (sapo), content_html.
 * related_product_ids gắn SP trong bài.
 * Text index {title, excerpt} cho tìm kiếm.
 */
class Post extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'posts';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'title',
        'slug',
        'excerpt',              // sapo
        'content_html',
        'thumbnail_file_id',
        'category_id',
        'category_ids',
        'tags',
        'author_admin_id',
        'related_product_ids',
        'is_featured',
        'view_count',
        'published_at',
        'status',               // draft | scheduled | published
        'seo',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_PUBLISHED = 'published';

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_DRAFT => 'Nháp',
            self::STATUS_SCHEDULED => 'Hẹn lịch',
            self::STATUS_PUBLISHED => 'Đã đăng',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getTitle(): ?string { return $this->title ?? null; }
    public function setTitle(?string $v): void { $this->title = $v; }
    public function getSlug(): ?string { return $this->slug ?? null; }
    public function setSlug(?string $v): void { $this->slug = $v; }
    public function getExcerpt(): ?string { return $this->excerpt ?? null; }
    public function setExcerpt(?string $v): void { $this->excerpt = $v; }
    public function getContentHtml(): ?string { return $this->content_html ?? null; }
    public function setContentHtml(?string $v): void { $this->content_html = $v; }
    public function getThumbnailFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->thumbnail_file_id ?? null); }
    public function setThumbnailFileId(?ObjectId $v): void { $this->thumbnail_file_id = $v; }
    public function getCategoryId(): ?ObjectId { return BaseTransformer::normalizeId($this->category_id ?? null); }
    public function setCategoryId(?ObjectId $v): void { $this->category_id = $v; }
    public function getCategoryIds(): array { return $this->category_ids ?? []; }
    public function setCategoryIds(array $v): void { $this->category_ids = $v; }
    public function getTags(): array { return $this->tags ?? []; }
    public function setTags(array $v): void { $this->tags = $v; }
    public function getAuthorAdminId(): ?ObjectId { return BaseTransformer::normalizeId($this->author_admin_id ?? null); }
    public function setAuthorAdminId(?ObjectId $v): void { $this->author_admin_id = $v; }
    public function getRelatedProductIds(): array { return $this->related_product_ids ?? []; }
    public function setRelatedProductIds(array $v): void { $this->related_product_ids = $v; }
    public function getIsFeatured(): bool { return (bool) ($this->is_featured ?? false); }
    public function setIsFeatured(bool $v): void { $this->is_featured = $v; }
    public function getViewCount(): int { return (int) ($this->view_count ?? 0); }
    public function setViewCount(int $v): void { $this->view_count = $v; }
    public function getPublishedAt(): ?int { return isset($this->published_at) ? (int) $this->published_at : null; }
    public function setPublishedAt(?int $v): void { $this->published_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getSeo(): array { return $this->seo ?? []; }
    public function setSeo(array $v): void { $this->seo = $v; }
    public function getDeletedAt(): ?int { return isset($this->deleted_at) ? (int) $this->deleted_at : null; }
    public function setDeletedAt(?int $v): void { $this->deleted_at = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
