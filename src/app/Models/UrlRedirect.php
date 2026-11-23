<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Redirect URL — khi đổi slug sản phẩm/danh mục giữ SEO.
 * Middleware: from_path → to_path với code 301/302.
 */
class UrlRedirect extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'url_redirects';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'from_path',        // unique
        'to_path',
        'code',             // 301 | 302
        'hit_count',
        'is_active',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getFromPath(): ?string { return $this->from_path ?? null; }
    public function setFromPath(?string $v): void { $this->from_path = $v; }
    public function getToPath(): ?string { return $this->to_path ?? null; }
    public function setToPath(?string $v): void { $this->to_path = $v; }
    public function getCode(): int { return (int) ($this->code ?? 301); }
    public function setCode(int $v): void { $this->code = in_array($v, [301, 302, 307, 308], true) ? $v : 301; }
    public function getHitCount(): int { return (int) ($this->hit_count ?? 0); }
    public function setHitCount(int $v): void { $this->hit_count = $v; }
    public function getIsActive(): bool { return (bool) ($this->is_active ?? true); }
    public function setIsActive(bool $v): void { $this->is_active = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
