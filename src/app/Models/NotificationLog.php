<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Log gửi thông báo — TTL 180 ngày.
 * status: queued | sent | failed | delivered.
 */
class NotificationLog extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'notification_logs';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'template_code',
        'channel',
        'recipient',
        'payload',
        'provider_message_id',
        'status',           // queued | sent | failed | delivered
        'error',
        'related',          // {type, id}
        'sent_at',
    ];

    public const STATUS_QUEUED = 'queued';
    public const STATUS_SENT = 'sent';
    public const STATUS_FAILED = 'failed';
    public const STATUS_DELIVERED = 'delivered';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getTemplateCode(): ?string { return $this->template_code ?? null; }
    public function setTemplateCode(?string $v): void { $this->template_code = $v; }
    public function getChannel(): ?string { return $this->channel ?? null; }
    public function setChannel(?string $v): void { $this->channel = $v; }
    public function getRecipient(): ?string { return $this->recipient ?? null; }
    public function setRecipient(?string $v): void { $this->recipient = $v; }
    public function getPayload(): array { return $this->payload ?? []; }
    public function setPayload(array $v): void { $this->payload = $v; }
    public function getProviderMessageId(): ?string { return $this->provider_message_id ?? null; }
    public function setProviderMessageId(?string $v): void { $this->provider_message_id = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getError(): ?string { return $this->error ?? null; }
    public function setError(?string $v): void { $this->error = $v; }
    public function getRelated(): array { return $this->related ?? []; }
    public function setRelated(array $v): void { $this->related = $v; }
    public function getSentAt(): ?int { return isset($this->sent_at) ? (int) $this->sent_at : null; }
    public function setSentAt(?int $v): void { $this->sent_at = $v; }
}
