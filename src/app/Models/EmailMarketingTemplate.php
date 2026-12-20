<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Email Marketing template — HTML + subject reused across campaigns.
 */
class EmailMarketingTemplate extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'email_marketing_templates';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'subject',
        'html',
        'status',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getSubject(): ?string { return $this->subject ?? null; }
    public function setSubject(?string $v): void { $this->subject = $v; }
    public function getHtml(): ?string { return $this->html ?? null; }
    public function setHtml(?string $v): void { $this->html = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
