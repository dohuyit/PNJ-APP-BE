<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Mẫu thiệp điện tử — image_file_id + nội dung SMS có biến {sender}, {link}.
 * Link thiệp trỏ tới trang xem thiệp dùng orders.ecard.
 */
class EcardTemplate extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'ecard_templates';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'category_id',
        'name',
        'image_file_id',
        'default_message',
        'sms_template',
        'sort',
        'status',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCategoryId(): ?ObjectId { return BaseTransformer::normalizeId($this->category_id ?? null); }
    public function setCategoryId(?ObjectId $v): void { $this->category_id = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getImageFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->image_file_id ?? null); }
    public function setImageFileId(?ObjectId $v): void { $this->image_file_id = $v; }
    public function getDefaultMessage(): ?string { return $this->default_message ?? null; }
    public function setDefaultMessage(?string $v): void { $this->default_message = $v; }
    public function getSmsTemplate(): ?string { return $this->sms_template ?? null; }
    public function setSmsTemplate(?string $v): void { $this->sms_template = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
