<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Trang tĩnh — Về PNJ, hướng dẫn, chính sách, dịch vụ.
 * Chính sách hậu mãi ở trang SP ref vào đây.
 * attachments[] file_id để đính kèm.
 */
class Page extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'pages';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'slug',
        'title',
        'type',             // about | guide | policy | service
        'content_html',
        'attachment_file_ids',
        'seo',
        'sort',
        'status',
        'created_at',
        'updated_at',
    ];

    public const TYPE_ABOUT = 'about';
    public const TYPE_GUIDE = 'guide';
    public const TYPE_POLICY = 'policy';
    public const TYPE_SERVICE = 'service';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getSlug(): ?string { return $this->slug ?? null; }
    public function setSlug(?string $v): void { $this->slug = $v; }
    public function getTitle(): ?string { return $this->title ?? null; }
    public function setTitle(?string $v): void { $this->title = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getContentHtml(): ?string { return $this->content_html ?? null; }
    public function setContentHtml(?string $v): void { $this->content_html = $v; }
    public function getAttachmentFileIds(): array { return $this->attachment_file_ids ?? []; }
    public function setAttachmentFileIds(array $v): void { $this->attachment_file_ids = $v; }
    public function getSeo(): array { return $this->seo ?? []; }
    public function setSeo(array $v): void { $this->seo = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
