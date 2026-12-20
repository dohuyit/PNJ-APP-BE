<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Email Marketing bulk import job — one row per uploaded CSV/XLSX.
 */
class EmailMarketingImport extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'email_marketing_imports';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'type',          // customers | subscribers | …
        'status',        // pending | processing | done | failed
        'total',
        'processed',
        'failed',
        'file_id',
        'created_at',
        'updated_at',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_DONE = 'done';
    public const STATUS_FAILED = 'failed';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getTotal(): int { return (int) ($this->total ?? 0); }
    public function setTotal(int $v): void { $this->total = $v; }
    public function getProcessed(): int { return (int) ($this->processed ?? 0); }
    public function setProcessed(int $v): void { $this->processed = $v; }
    public function getFailed(): int { return (int) ($this->failed ?? 0); }
    public function setFailed(int $v): void { $this->failed = $v; }
    public function getFileId(): ?string { return $this->file_id ?? null; }
    public function setFileId(?string $v): void { $this->file_id = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
