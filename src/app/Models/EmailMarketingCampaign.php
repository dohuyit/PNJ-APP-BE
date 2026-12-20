<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Email Marketing campaign — one scheduled send using a template + audience.
 * stats = { sent, delivered, opened, clicked, bounced, unsubscribed } rolled up by the sender.
 */
class EmailMarketingCampaign extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'email_marketing_campaigns';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'subject',
        'preheader',
        'scheduled_at',
        'status',       // draft | scheduled | sending | sent | paused | stopped | failed
        'template_id',
        'audience_id',
        'stats',
        'created_at',
        'updated_at',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_SENDING = 'sending';
    public const STATUS_SENT = 'sent';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_STOPPED = 'stopped';
    public const STATUS_FAILED = 'failed';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getSubject(): ?string { return $this->subject ?? null; }
    public function setSubject(?string $v): void { $this->subject = $v; }
    public function getPreheader(): ?string { return $this->preheader ?? null; }
    public function setPreheader(?string $v): void { $this->preheader = $v; }
    public function getScheduledAt(): ?int { return isset($this->scheduled_at) ? (int) $this->scheduled_at : null; }
    public function setScheduledAt($v): void { $this->scheduled_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getTemplateId(): ?string { return $this->template_id ?? null; }
    public function setTemplateId(?string $v): void { $this->template_id = $v; }
    public function getAudienceId(): ?string { return $this->audience_id ?? null; }
    public function setAudienceId(?string $v): void { $this->audience_id = $v; }
    public function getStats(): array { return $this->stats ?? []; }
    public function setStats(array $v): void { $this->stats = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
