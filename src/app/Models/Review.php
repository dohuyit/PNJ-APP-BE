<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Đánh giá sản phẩm. order_id → nhãn "đã mua hàng".
 * has_media duy trì bởi job khi save/update để bộ lọc "Có hình ảnh/video" chạy index 1 field.
 * media[] mỗi item {file_id, type: image|video}.
 */
class Review extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'reviews';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'product_id',
        'variant_id',
        'order_id',
        'customer_id',
        'author_name',
        'author_phone_masked',
        'rating',           // 1..5
        'content',
        'media',            // [{file_id, type}]
        'has_media',        // bool — denormalize
        'status',           // pending | approved | rejected | hidden
        'reply',            // {content, admin_id, replied_at}
        'helpful_count',
        'created_at',
        'updated_at',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_HIDDEN = 'hidden';

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_PENDING => 'Chờ duyệt',
            self::STATUS_APPROVED => 'Đã duyệt',
            self::STATUS_REJECTED => 'Từ chối',
            self::STATUS_HIDDEN => 'Đã ẩn',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getProductId(): ?ObjectId { return BaseTransformer::normalizeId($this->product_id ?? null); }
    public function setProductId(?ObjectId $v): void { $this->product_id = $v; }
    public function getVariantId(): ?ObjectId { return BaseTransformer::normalizeId($this->variant_id ?? null); }
    public function setVariantId(?ObjectId $v): void { $this->variant_id = $v; }
    public function getOrderId(): ?ObjectId { return BaseTransformer::normalizeId($this->order_id ?? null); }
    public function setOrderId(?ObjectId $v): void { $this->order_id = $v; }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getAuthorName(): ?string { return $this->author_name ?? null; }
    public function setAuthorName(?string $v): void { $this->author_name = $v; }
    public function getAuthorPhoneMasked(): ?string { return $this->author_phone_masked ?? null; }
    public function setAuthorPhoneMasked(?string $v): void { $this->author_phone_masked = $v; }
    public function getRating(): int { return (int) ($this->rating ?? 0); }
    public function setRating(int $v): void { $this->rating = max(1, min(5, $v)); }
    public function getContent(): ?string { return $this->content ?? null; }
    public function setContent(?string $v): void { $this->content = $v; }
    public function getMedia(): array { return $this->media ?? []; }
    public function setMedia(array $v): void { $this->media = $v; $this->has_media = !empty($v); }
    public function getHasMedia(): bool { return (bool) ($this->has_media ?? false); }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getReply(): array { return $this->reply ?? []; }
    public function setReply(array $v): void { $this->reply = $v; }
    public function getHelpfulCount(): int { return (int) ($this->helpful_count ?? 0); }
    public function setHelpfulCount(int $v): void { $this->helpful_count = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
