<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Hạng thẻ myPNJ. min_spent VND Int64, point_rate = điểm / 1.000đ.
 */
class MembershipTier extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'membership_tiers';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',             // silver | gold | platinum | diamond...
        'name',
        'min_spent',        // VND
        'point_rate',       // Decimal128
        'benefits_html',
        'discount_pct',
        'card_file_id',     // thẻ hình
        'sort',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getMinSpent(): ?int { return isset($this->min_spent) ? (int) $this->min_spent : null; }
    public function setMinSpent(?int $v): void { $this->min_spent = $v; }
    public function getPointRate() { return $this->point_rate ?? null; }
    public function setPointRate($v): void { $this->point_rate = $v; }
    public function getBenefitsHtml(): ?string { return $this->benefits_html ?? null; }
    public function setBenefitsHtml(?string $v): void { $this->benefits_html = $v; }
    public function getDiscountPct() { return $this->discount_pct ?? null; }
    public function setDiscountPct($v): void { $this->discount_pct = $v; }
    public function getCardFileId(): ?ObjectId { return BaseTransformer::normalizeId($this->card_file_id ?? null); }
    public function setCardFileId(?ObjectId $v): void { $this->card_file_id = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
