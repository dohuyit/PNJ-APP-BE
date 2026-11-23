<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Kế hoạch trả góp — 0% qua Payoo + thẻ TD.
 * Dùng để tính "Chỉ cần trả Xđ/tháng" và nhãn 0% Trả góp.
 */
class InstallmentPlan extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'installment_plans';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'provider',                     // payoo
        'bank_code',
        'months',                       // [3, 6, 9, 12]
        'interest_rate',                // 0 cho 0%
        'fee_pct',
        'min_order_amount',
        'applies_to',                   // ["jewelry", "watch"]
        'excluded_category_ids',
        'start_at',
        'end_at',
        'status',
        'created_at',
        'updated_at',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getProvider(): ?string { return $this->provider ?? null; }
    public function setProvider(?string $v): void { $this->provider = $v; }
    public function getBankCode(): ?string { return $this->bank_code ?? null; }
    public function setBankCode(?string $v): void { $this->bank_code = $v; }
    public function getMonths(): array { return $this->months ?? []; }
    public function setMonths(array $v): void { $this->months = $v; }
    public function getInterestRate() { return $this->interest_rate ?? null; }
    public function setInterestRate($v): void { $this->interest_rate = $v; }
    public function getFeePct() { return $this->fee_pct ?? null; }
    public function setFeePct($v): void { $this->fee_pct = $v; }
    public function getMinOrderAmount(): ?int { return isset($this->min_order_amount) ? (int) $this->min_order_amount : null; }
    public function setMinOrderAmount(?int $v): void { $this->min_order_amount = $v; }
    public function getAppliesTo(): array { return $this->applies_to ?? []; }
    public function setAppliesTo(array $v): void { $this->applies_to = $v; }
    public function getExcludedCategoryIds(): array { return $this->excluded_category_ids ?? []; }
    public function setExcludedCategoryIds(array $v): void { $this->excluded_category_ids = $v; }
    public function getStartAt(): ?int { return isset($this->start_at) ? (int) $this->start_at : null; }
    public function setStartAt(?int $v): void { $this->start_at = $v; }
    public function getEndAt(): ?int { return isset($this->end_at) ? (int) $this->end_at : null; }
    public function setEndAt(?int $v): void { $this->end_at = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
