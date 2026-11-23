<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Mẫu thông báo — otp_login, order_placed, order_shipping, order_delivered, ecard_send, egift_issued...
 * body có biến {order_no}, {name}...
 */
class NotificationTemplate extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'notification_templates';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',
        'channel',          // sms | zalo_zns | email | push
        'subject',
        'body',
        'zns_template_id',
        'status',
        'created_at',
        'updated_at',
    ];

    public const CHANNEL_SMS = 'sms';
    public const CHANNEL_ZALO_ZNS = 'zalo_zns';
    public const CHANNEL_EMAIL = 'email';
    public const CHANNEL_PUSH = 'push';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getChannel(): ?string { return $this->channel ?? null; }
    public function setChannel(?string $v): void { $this->channel = $v; }
    public function getSubject(): ?string { return $this->subject ?? null; }
    public function setSubject(?string $v): void { $this->subject = $v; }
    public function getBody(): ?string { return $this->body ?? null; }
    public function setBody(?string $v): void { $this->body = $v; }
    public function getZnsTemplateId(): ?string { return $this->zns_template_id ?? null; }
    public function setZnsTemplateId(?string $v): void { $this->zns_template_id = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
