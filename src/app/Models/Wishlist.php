<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Sản phẩm yêu thích của khách. Unique {customer_id, product_id}.
 */
class Wishlist extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'wishlists';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'customer_id',
        'product_id',
        'variant_id',
        'created_at',
    ];

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCustomerId(): ?ObjectId { return BaseTransformer::normalizeId($this->customer_id ?? null); }
    public function setCustomerId(?ObjectId $v): void { $this->customer_id = $v; }
    public function getProductId(): ?ObjectId { return BaseTransformer::normalizeId($this->product_id ?? null); }
    public function setProductId(?ObjectId $v): void { $this->product_id = $v; }
    public function getVariantId(): ?ObjectId { return BaseTransformer::normalizeId($this->variant_id ?? null); }
    public function setVariantId(?ObjectId $v): void { $this->variant_id = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
}
