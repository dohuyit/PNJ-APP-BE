<?php

namespace App\Models;

use App\Transformer\BaseTransformer;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Sản phẩm — trung tâm catalog.
 * - variants[] embed: size + SKU + trọng lượng + giá riêng (tối đa ~30 size).
 * - attrs[{k, v}] attribute pattern: 1 index dùng cho mọi bộ lọc.
 * - media_file_ids[]: ref files (ảnh + video gallery).
 * - specs_display[{label, value}]: bảng thông số hiển thị.
 * - Snapshot denormalize brand/category/product_line để render card không cần $lookup.
 * - price_min/price_max tính lại khi save() từ variants.
 */
class Product extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'products';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'code',                   // "0000Y001642" unique — mã thiết kế
        'display_code',           // "GV0000Y001642" — "Mã:" hiển thị trên UI
        'name',
        'slug',
        'type',                   // jewelry|watch|diamond|gift|egift|collectible
        'status',                 // draft|active|inactive|out_of_stock
        'category_id',
        'category_ids',           // [ObjectId] — chính + phụ
        'brand_id',
        'product_line_id',
        'collection_ids',         // [ObjectId]
        'attribute_set_id',
        'audiences',              // ["female","male","kids","unisex"]
        ## Denormalize cho card
        'brand',                  // {name, slug}
        'product_line',           // {name, slug}
        'category',               // {name, slug}
        ## Attribute pattern dùng cho bộ lọc
        'attrs',                  // [{k, v}]
        'specs_display',          // [{label, value}]
        ## Biến thể
        'variant_axis',           // "bangle_size" | null
        'variants',               // [{_id, sku, size, gold_weight, stone_weight, price, compare_at_price, is_default, status, total_stock}]
        'price_min',
        'price_max',
        'pricing_mode',           // fixed | by_gold_rate
        'pricing',                // {gold_type_id, labor_cost, stone_cost, markup_pct}
        'price_note',             // "Giá sản phẩm thay đổi tùy trọng lượng vàng và đá"
        'card_note',              // "Chưa kèm Vòng/Lắc"
        ## Media
        'media_file_ids',         // [ObjectId] — gallery ảnh + video
        ## Mô tả + tab
        'short_description',
        'description_html',
        'after_sales_policy_id',  // ref pages
        'faq_ids',                // [ObjectId]
        'size_guide_id',
        'related_product_ids',    // [ObjectId] — thủ công
        'set_product_ids',        // [ObjectId] — SP theo bộ
        'flags',                  // {is_new, is_best_seller, is_featured, fast_delivery_3h, installment_0, online_only, store_order_enabled, requires_size}
        'promo_badges',           // [{promotion_id, text, style}] — cache do job tính
        'rating',                 // {avg, count, dist:{1..5}}
        'stats',                  // {sold_count, view_count, wishlist_count}
        'certificate',            // kim cương viên {lab, number, file_id}
        'published_at',
        'seo',
        'created_by',
        'updated_by',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    public const TYPE_JEWELRY = 'jewelry';
    public const TYPE_WATCH = 'watch';
    public const TYPE_DIAMOND = 'diamond';
    public const TYPE_GIFT = 'gift';
    public const TYPE_EGIFT = 'egift';
    public const TYPE_COLLECTIBLE = 'collectible';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_OUT_OF_STOCK = 'out_of_stock';

    public const PRICING_FIXED = 'fixed';
    public const PRICING_BY_GOLD_RATE = 'by_gold_rate';

    public static function getAllType(): array
    {
        return [
            self::TYPE_JEWELRY => 'Trang sức',
            self::TYPE_WATCH => 'Đồng hồ',
            self::TYPE_DIAMOND => 'Kim cương',
            self::TYPE_GIFT => 'Quà tặng',
            self::TYPE_EGIFT => 'E-Gift',
            self::TYPE_COLLECTIBLE => 'Sưu tầm',
        ];
    }

    public static function getAllStatus(): array
    {
        return [
            self::STATUS_DRAFT => 'Nháp',
            self::STATUS_ACTIVE => 'Đang bán',
            self::STATUS_INACTIVE => 'Tạm ẩn',
            self::STATUS_OUT_OF_STOCK => 'Hết hàng',
        ];
    }

    public function getId(): ?ObjectId { return new ObjectId($this->_id); }
    public function getCode(): ?string { return $this->code ?? null; }
    public function setCode(?string $v): void { $this->code = $v; }
    public function getDisplayCode(): ?string { return $this->display_code ?? null; }
    public function setDisplayCode(?string $v): void { $this->display_code = $v; }
    public function getName(): ?string { return $this->name ?? null; }
    public function setName(?string $v): void { $this->name = $v; }
    public function getSlug(): ?string { return $this->slug ?? null; }
    public function setSlug(?string $v): void { $this->slug = $v; }
    public function getType(): ?string { return $this->type ?? null; }
    public function setType(?string $v): void { $this->type = $v; }
    public function getStatus(): ?string { return $this->status ?? null; }
    public function setStatus(?string $v): void { $this->status = $v; }
    public function getCategoryId(): ?ObjectId { return BaseTransformer::normalizeId($this->category_id ?? null); }
    public function setCategoryId(?ObjectId $v): void { $this->category_id = $v; }
    public function getCategoryIds(): array { return $this->category_ids ?? []; }
    public function setCategoryIds(array $v): void { $this->category_ids = $v; }
    public function getBrandId(): ?ObjectId { return BaseTransformer::normalizeId($this->brand_id ?? null); }
    public function setBrandId(?ObjectId $v): void { $this->brand_id = $v; }
    public function getProductLineId(): ?ObjectId { return BaseTransformer::normalizeId($this->product_line_id ?? null); }
    public function setProductLineId(?ObjectId $v): void { $this->product_line_id = $v; }
    public function getCollectionIds(): array { return $this->collection_ids ?? []; }
    public function setCollectionIds(array $v): void { $this->collection_ids = $v; }
    public function getAttributeSetId(): ?ObjectId { return BaseTransformer::normalizeId($this->attribute_set_id ?? null); }
    public function setAttributeSetId(?ObjectId $v): void { $this->attribute_set_id = $v; }
    public function getAudiences(): array { return $this->audiences ?? []; }
    public function setAudiences(array $v): void { $this->audiences = $v; }
    public function getBrand(): array { return $this->brand ?? []; }
    public function setBrand(array $v): void { $this->brand = $v; }
    public function getProductLine(): array { return $this->product_line ?? []; }
    public function setProductLine(array $v): void { $this->product_line = $v; }
    public function getCategory(): array { return $this->category ?? []; }
    public function setCategory(array $v): void { $this->category = $v; }
    public function getAttrs(): array { return $this->attrs ?? []; }
    public function setAttrs(array $v): void { $this->attrs = $v; }
    public function getSpecsDisplay(): array { return $this->specs_display ?? []; }
    public function setSpecsDisplay(array $v): void { $this->specs_display = $v; }
    public function getVariantAxis(): ?string { return $this->variant_axis ?? null; }
    public function setVariantAxis(?string $v): void { $this->variant_axis = $v; }
    public function getVariants(): array { return $this->variants ?? []; }
    public function setVariants(array $v): void { $this->variants = $v; }
    public function getPriceMin(): ?int { return isset($this->price_min) ? (int) $this->price_min : null; }
    public function setPriceMin(?int $v): void { $this->price_min = $v; }
    public function getPriceMax(): ?int { return isset($this->price_max) ? (int) $this->price_max : null; }
    public function setPriceMax(?int $v): void { $this->price_max = $v; }
    public function getPricingMode(): ?string { return $this->pricing_mode ?? null; }
    public function setPricingMode(?string $v): void { $this->pricing_mode = $v; }
    public function getPricing(): array { return $this->pricing ?? []; }
    public function setPricing(array $v): void { $this->pricing = $v; }
    public function getPriceNote(): ?string { return $this->price_note ?? null; }
    public function setPriceNote(?string $v): void { $this->price_note = $v; }
    public function getCardNote(): ?string { return $this->card_note ?? null; }
    public function setCardNote(?string $v): void { $this->card_note = $v; }
    public function getMediaFileIds(): array { return $this->media_file_ids ?? []; }
    public function setMediaFileIds(array $v): void { $this->media_file_ids = $v; }
    public function getShortDescription(): ?string { return $this->short_description ?? null; }
    public function setShortDescription(?string $v): void { $this->short_description = $v; }
    public function getDescriptionHtml(): ?string { return $this->description_html ?? null; }
    public function setDescriptionHtml(?string $v): void { $this->description_html = $v; }
    public function getAfterSalesPolicyId(): ?ObjectId { return BaseTransformer::normalizeId($this->after_sales_policy_id ?? null); }
    public function setAfterSalesPolicyId(?ObjectId $v): void { $this->after_sales_policy_id = $v; }
    public function getFaqIds(): array { return $this->faq_ids ?? []; }
    public function setFaqIds(array $v): void { $this->faq_ids = $v; }
    public function getSizeGuideId(): ?ObjectId { return BaseTransformer::normalizeId($this->size_guide_id ?? null); }
    public function setSizeGuideId(?ObjectId $v): void { $this->size_guide_id = $v; }
    public function getRelatedProductIds(): array { return $this->related_product_ids ?? []; }
    public function setRelatedProductIds(array $v): void { $this->related_product_ids = $v; }
    public function getSetProductIds(): array { return $this->set_product_ids ?? []; }
    public function setSetProductIds(array $v): void { $this->set_product_ids = $v; }
    public function getFlags(): array { return $this->flags ?? []; }
    public function setFlags(array $v): void { $this->flags = $v; }
    public function getPromoBadges(): array { return $this->promo_badges ?? []; }
    public function setPromoBadges(array $v): void { $this->promo_badges = $v; }
    public function getRating(): array { return $this->rating ?? ['avg' => 0, 'count' => 0, 'dist' => [1=>0,2=>0,3=>0,4=>0,5=>0]]; }
    public function setRating(array $v): void { $this->rating = $v; }
    public function getStats(): array { return $this->stats ?? ['sold_count' => 0, 'view_count' => 0, 'wishlist_count' => 0]; }
    public function setStats(array $v): void { $this->stats = $v; }
    public function getCertificate(): array { return $this->certificate ?? []; }
    public function setCertificate(array $v): void { $this->certificate = $v; }
    public function getPublishedAt(): ?int { return isset($this->published_at) ? (int) $this->published_at : null; }
    public function setPublishedAt(?int $v): void { $this->published_at = $v; }
    public function getSeo(): array { return $this->seo ?? []; }
    public function setSeo(array $v): void { $this->seo = $v; }
    public function getCreatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->created_by ?? null); }
    public function setCreatedBy(?ObjectId $v): void { $this->created_by = $v; }
    public function getUpdatedBy(): ?ObjectId { return BaseTransformer::normalizeId($this->updated_by ?? null); }
    public function setUpdatedBy(?ObjectId $v): void { $this->updated_by = $v; }
    public function getDeletedAt(): ?int { return isset($this->deleted_at) ? (int) $this->deleted_at : null; }
    public function setDeletedAt(?int $v): void { $this->deleted_at = $v; }
    public function getCreatedAt(): ?int { return isset($this->created_at) ? (int) $this->created_at : null; }
    public function setCreatedAt($v): void { $this->created_at = $v; }
    public function getUpdatedAt(): ?int { return isset($this->updated_at) ? (int) $this->updated_at : null; }
    public function setUpdatedAt($v): void { $this->updated_at = $v; }
}
