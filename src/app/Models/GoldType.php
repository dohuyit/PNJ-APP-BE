<?php

namespace App\Models;

use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Loại vàng — "Vàng 750 (18K)", "SJC 9999", "Nhẫn tròn 9999"...
 * purity Decimal128 (thực hàm lượng), karat_label "10K"/"18K"/..., group phân nhóm hiển thị.
 * buy_only = true → dòng "nguyên liệu mua ngoài" chỉ có giá mua.
 */
class GoldType extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'gold_types';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',             // SJC_9999, NHAN_TRON_9999, NT_750
        'name',
        'purity',           // Decimal128 (0.0000 - 1.0000)
        'karat_label',      // "10K", "14K", "18K", "24K"
        'group',            // bar | ring | jewelry | raw_material
        'buy_only',
        'footnote',
        'sort',
        'status',
        'created_at',
        'updated_at',
    ];

    public const GROUP_BAR = 'bar';
    public const GROUP_RING = 'ring';
    public const GROUP_JEWELRY = 'jewelry';
    public const GROUP_RAW_MATERIAL = 'raw_material';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function getAllGroup(): array
    {
        return [
            self::GROUP_BAR => 'Vàng miếng',
            self::GROUP_RING => 'Nhẫn vàng',
            self::GROUP_JEWELRY => 'Vàng trang sức',
            self::GROUP_RAW_MATERIAL => 'Nguyên liệu',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getPurity() { return $this->purity ?? null; }
    public function setPurity($v): void { $this->purity = $v; }
    public function getKaratLabel(): ?string { return $this->karat_label ?? null; }
    public function setKaratLabel(?string $v): void { $this->karat_label = $v; }
    public function getGroup(): ?string { return $this->group ?? null; }
    public function setGroup(?string $v): void { $this->group = $v; }
    public function getBuyOnly(): bool { return (bool) ($this->buy_only ?? false); }
    public function setBuyOnly(bool $v): void { $this->buy_only = $v; }
    public function getFootnote(): ?string { return $this->footnote ?? null; }
    public function setFootnote(?string $v): void { $this->footnote = $v; }
    public function getSort(): int { return (int) ($this->sort ?? 0); }
    public function setSort(int $v): void { $this->sort = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
