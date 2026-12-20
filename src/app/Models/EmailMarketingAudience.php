<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Email Marketing audience — segment definition.
 * criteria = { tags[], membership_tier, min_total_spend, ... } free-form segment query.
 */
class EmailMarketingAudience extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'email_marketing_audiences';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'name',
        'criteria',
        'estimated_count',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getCriteria(): array { return $this->criteria ?? []; }
    public function setCriteria(array $v): void { $this->criteria = $v; }
    public function getEstimatedCount(): int { return (int) ($this->estimated_count ?? 0); }
    public function setEstimatedCount(int $v): void { $this->estimated_count = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
