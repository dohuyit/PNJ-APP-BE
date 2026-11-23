<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Nhật ký thao tác admin — before/after chỉ field đổi.
 * Bắt buộc ghi cho: đổi giá, đổi trạng thái đơn, hoàn tiền, cập nhật giá vàng.
 * TTL tuỳ chọn 1–2 năm.
 */
class ActivityLog extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'activity_logs';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'admin_id',
        'action',           // create | update | delete | login | export
        'subject_type',     // products | orders | ...
        'subject_id',
        'changes',          // {before, after}
        'ip',
        'user_agent',
        'created_at',
    ];

    public const ACTION_CREATE = 'create';
    public const ACTION_UPDATE = 'update';
    public const ACTION_DELETE = 'delete';
    public const ACTION_LOGIN = 'login';
    public const ACTION_EXPORT = 'export';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getAdminId(): ?ObjectId { return BaseTransformer::normalizeId($this->admin_id ?? null); }
    public function setAdminId(?ObjectId $v): void { $this->admin_id = $v; }
    public function getAction(): ?string { return $this->action ?? null; }
    public function setAction(?string $v): void { $this->action = $v; }
    public function getSubjectType(): ?string { return $this->subject_type ?? null; }
    public function setSubjectType(?string $v): void { $this->subject_type = $v; }
    public function getSubjectId(): ?string { return $this->subject_id ?? null; }
    public function setSubjectId(?string $v): void { $this->subject_id = $v; }
    public function getChanges(): array { return $this->changes ?? []; }
    public function setChanges(array $v): void { $this->changes = $v; }
    public function getIp(): ?string { return $this->ip ?? null; }
    public function setIp(?string $v): void { $this->ip = $v; }
    public function getUserAgent(): ?string { return $this->user_agent ?? null; }
    public function setUserAgent(?string $v): void { $this->user_agent = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
}
