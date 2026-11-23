<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Câu hỏi thường gặp — group theo chủ đề; category_ids để gán theo loại SP.
 * Tab FAQ chi tiết SP = products.faq_ids hoặc tự lấy theo category.
 */
class Faq extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'faqs';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'question',
        'answer_html',
        'group',            // product_general | payment | shipping | warranty
        'category_ids',
        'sort',
        'status',
        'created_at',
        'updated_at',
    ];

    public const GROUP_PRODUCT_GENERAL = 'product_general';
    public const GROUP_PAYMENT = 'payment';
    public const GROUP_SHIPPING = 'shipping';
    public const GROUP_WARRANTY = 'warranty';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getQuestion(): ?string { return $this->question ?? null; }
    public function setQuestion(?string $v): void { $this->question = $v; }
    public function getAnswerHtml(): ?string { return $this->answer_html ?? null; }
    public function setAnswerHtml(?string $v): void { $this->answer_html = $v; }
    public function getGroup(): ?string { return $this->group ?? null; }
    public function setGroup(?string $v): void { $this->group = $v; }
    public function getCategoryIds(): array { return $this->category_ids ?? []; }
    public function setCategoryIds(array $v): void { $this->category_ids = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
