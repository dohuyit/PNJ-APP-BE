<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Chủ đề thiệp điện tử — Tặng mẹ, Thả thính, Cảm ơn, Chúc mừng, Xin lỗi, Đám cưới, Ngày gia đình, Vu lan, 20/10, Nhà giáo, Giáng Sinh...
 * active_from / active_to hiển thị theo mùa.
 */
class EcardCategory extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'ecard_categories';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',
        'name',
        'sort',
        'active_from',
        'active_to',
        'status',
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getActiveFrom(): ?int { return isset($this->active_from) ? (int) $this->active_from : null; }
    public function setActiveFrom(?int $v): void { $this->active_from = $v; }
    public function getActiveTo(): ?int { return isset($this->active_to) ? (int) $this->active_to : null; }
    public function setActiveTo(?int $v): void { $this->active_to = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
