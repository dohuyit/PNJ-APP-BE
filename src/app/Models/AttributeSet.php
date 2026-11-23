<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Bộ thuộc tính — Trang sức, Kim cương viên, Đồng hồ, E-gift.
 * Admin form sản phẩm sinh field động từ đây.
 */
class AttributeSet extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'attribute_sets';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'attributes',   // [{attribute_id, code, required, sort}]
        'sort',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getAttributes(): array { return $this->attributes ?? []; }
    public function setAttributes(array $v): void { $this->attributes = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
