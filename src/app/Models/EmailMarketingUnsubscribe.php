<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Email suppression list — opt-outs honored by every send.
 */
class EmailMarketingUnsubscribe extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'email_marketing_unsubscribes';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'email',
        'reason',
        'unsubscribed_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getEmail(): ?string { return $this->email ?? null; }
    public function setEmail(?string $v): void { $this->email = $v; }
    public function getReason(): ?string { return $this->reason ?? null; }
    public function setReason(?string $v): void { $this->reason = $v; }
    public function getUnsubscribedAt(): ?int { return isset($this->unsubscribed_at) ? (int) $this->unsubscribed_at : null; }
    public function setUnsubscribedAt($v): void { $this->unsubscribed_at = $v; }
}
