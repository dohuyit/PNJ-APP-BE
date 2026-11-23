<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Tồn kho theo cửa hàng — mỗi {sku, store_id} 1 bản ghi.
 * store_id = null → kho online. available = qty_on_hand − qty_reserved.
 * province_code / ward_code denormalize từ store để truy vấn "cửa hàng còn hàng" nhanh.
 */
class Inventory extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'inventories';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'product_id',
        'variant_id',
        'sku',
        'store_id',           // null = kho online
        'province_code',
        'ward_code',
        'qty_on_hand',
        'qty_reserved',
        'synced_from',        // POS / ERP source
        'created_at',
        'updated_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getProductId(): ?ObjectId { return BaseTransformer::normalizeId($this->product_id ?? null); }
    public function setProductId(?ObjectId $v): void { $this->product_id = $v; }
    public function getVariantId(): ?ObjectId { return BaseTransformer::normalizeId($this->variant_id ?? null); }
    public function setVariantId(?ObjectId $v): void { $this->variant_id = $v; }
    public function getSku(): ?string { return $this->sku ?? null; }
    public function setSku(?string $v): void { $this->sku = $v; }
    public function getStoreId(): ?ObjectId { return BaseTransformer::normalizeId($this->store_id ?? null); }
    public function setStoreId(?ObjectId $v): void { $this->store_id = $v; }
    public function getProvinceCode(): ?string { return $this->province_code ?? null; }
    public function setProvinceCode(?string $v): void { $this->province_code = $v; }
    public function getWardCode(): ?string { return $this->ward_code ?? null; }
    public function setWardCode(?string $v): void { $this->ward_code = $v; }
    public function getQtyOnHand(): int { return (int) ($this->qty_on_hand ?? 0); }
    public function setQtyOnHand(int $v): void { $this->qty_on_hand = $v; }
    public function getQtyReserved(): int { return (int) ($this->qty_reserved ?? 0); }
    public function setQtyReserved(int $v): void { $this->qty_reserved = $v; }
    public function getAvailable(): int { return max(0, $this->getQtyOnHand() - $this->getQtyReserved()); }
    public function getSyncedFrom(): ?string { return $this->synced_from ?? null; }
    public function setSyncedFrom(?string $v): void { $this->synced_from = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
