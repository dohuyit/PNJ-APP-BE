<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Giá vàng — MongoDB time series collection.
 * timeField: ts · metaField: meta {region_code, gold_type_code}.
 * Unit: VND/chỉ (hiển thị chia 1.000 ở FE).
 * Tạo collection bằng migration:
 *   db.createCollection("gold_prices", {timeseries:{timeField:"ts",metaField:"meta",granularity:"minutes"}})
 */
class GoldPrice extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'gold_prices';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'ts',               // ISODate
        'meta',             // {region_code, gold_type_code}
        'buy',              // VND/chỉ Int64
        'sell',
        'unit',             // "chi"
        'updated_by',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getTs(): ?int { return isset($this->ts) ? (int) $this->ts : null; }
    public function setTs(?int $v): void { $this->ts = $v; }
    public function getMeta(): array { return $this->meta ?? []; }
    public function setMeta(array $v): void { $this->meta = $v; }
    public function getBuy(): ?int { return isset($this->buy) ? (int) $this->buy : null; }
    public function setBuy(?int $v): void { $this->buy = $v; }
    public function getSell(): ?int { return isset($this->sell) ? (int) $this->sell : null; }
    public function setSell(?int $v): void { $this->sell = $v; }
    public function getUnit(): ?string { return $this->unit ?? null; }
    public function setUnit(?string $v): void { $this->unit = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
}
