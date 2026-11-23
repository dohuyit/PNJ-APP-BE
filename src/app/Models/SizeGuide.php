<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Hướng dẫn đo size — nhẫn, vòng tay, lắc, dây chuyền.
 * Link "Cách đo size" ở trang chi tiết sản phẩm.
 */
class SizeGuide extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'size_guides';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'content_html',
        'image_file_ids',       // [ObjectId]
        'size_table',           // [{size, circumference_mm, diameter_mm}]
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getContentHtml(): ?string { return $this->content_html ?? null; }
    public function setContentHtml(?string $v): void { $this->content_html = $v; }
    public function getImageFileIds(): array { return $this->image_file_ids ?? []; }
    public function setImageFileIds(array $v): void { $this->image_file_ids = $v; }
    public function getSizeTable(): array { return $this->size_table ?? []; }
    public function setSizeTable(array $v): void { $this->size_table = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
