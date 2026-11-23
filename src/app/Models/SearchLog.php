<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Nhật ký tìm kiếm — TTL 180 ngày.
 * Dùng cho báo cáo "từ khoá không có kết quả" và gợi ý tìm kiếm.
 */
class SearchLog extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'search_logs';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'keyword',
        'normalized',
        'result_count',
        'customer_id',
        'session_id',
        'clicked_product_id',
        'created_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getKeyword(): ?string { return $this->keyword ?? null; }
    public function setKeyword(?string $v): void { $this->keyword = $v; }
    public function getNormalized(): ?string { return $this->normalized ?? null; }
    public function setNormalized(?string $v): void { $this->normalized = $v; }
    public function getResultCount(): int { return (int) ($this->result_count ?? 0); }
    public function setResultCount(int $v): void { $this->result_count = $v; }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getSessionId(): ?string { return $this->session_id ?? null; }
    public function setSessionId(?string $v): void { $this->session_id = $v; }
    public function getClickedProductId(): ?ObjectId { return BaseTransformer::normalizeId($this->clicked_product_id ?? null); }
    public function setClickedProductId(?ObjectId $v): void { $this->clicked_product_id = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
}
