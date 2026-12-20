<?php

namespace App\Services\V1\Commerce;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Domain\Aggregate\Common\ListAggregate;
use App\Models\Product;
use App\Repositories\BrandRepositoryInterface;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\ProductLineRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\ProductRepositoryTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;

class ProductService
{
    /** Dedup ObjectId list — ảnh chính không được trùng ảnh phụ trong media_file_ids. */
    private static function uniqueObjectIds(array $ids): array
    {
        $seen = [];
        $out = [];
        foreach ($ids as $id) {
            $key = (string) $id;
            if ($key === '' || isset($seen[$key])) continue;
            $seen[$key] = true;
            $out[] = $id;
        }
        return $out;
    }

    protected ProductRepositoryInterface $productRepository;
    protected BrandRepositoryInterface $brandRepository;
    protected CategoryRepositoryInterface $categoryRepository;
    protected ProductLineRepositoryInterface $productLineRepository;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        BrandRepositoryInterface $brandRepository,
        CategoryRepositoryInterface $categoryRepository,
        ProductLineRepositoryInterface $productLineRepository
    ) {
        $this->productRepository = $productRepository;
        $this->brandRepository = $brandRepository;
        $this->categoryRepository = $categoryRepository;
        $this->productLineRepository = $productLineRepository;
    }

    public function getProductList(array $params): ListAggregate
    {
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = !empty($params['limit']) ? (int) $params['limit'] : 20;
        $items = $this->productRepository->getProductList($page, $limit, $params);
        $total = $this->productRepository->getProductTotal($params);
        $data = ProductRepositoryTransformer::getProductList($items);
        $result = new ListAggregate($data);
        $result->setMeta(page: $page, perPage: $limit, total: $total);
        return $result;
    }

    public function getProductStatusCount(array $params): DataAggregate
    {
        $counts = $this->productRepository->getProductStatusCount($params);
        $data = ['all' => array_sum($counts)];
        foreach (array_keys(Product::getAllStatus()) as $status) {
            $data[$status] = $counts[$status] ?? 0;
        }
        $result = new DataAggregate();
        $result->setResultSuccess($data);
        return $result;
    }

    public function createProduct(array $data): DataAggregate
    {
        $result = new DataAggregate();

        ## Chuẩn hoá slug + code (code unique, slug unique)
        $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        if ($this->productRepository->getByConditions(['slug' => $slug, 'deleted_at' => null])) {
            $result->setResultError(message: 'Slug đã tồn tại');
            return $result;
        }
        $code = $data['code'] ?? strtoupper(Str::random(10));
        if ($this->productRepository->getByConditions(['code' => $code, 'deleted_at' => null])) {
            $result->setResultError(message: 'Mã sản phẩm đã tồn tại');
            return $result;
        }

        ## Snapshot brand/category/product_line
        $brandSnap = $categorySnap = $lineSnap = [];
        $brandId = $data['brand_id'] ?? null;
        if ($brandId) {
            $brand = $this->brandRepository->getByConditions(['_id' => BaseTransformer::normalizeId($brandId)]);
            if ($brand) {
                $brandSnap = ['name' => $brand->getName(), 'slug' => $brand->getSlug()];
            }
        }
        $categoryId = $data['category_id'] ?? null;
        if ($categoryId) {
            $cat = $this->categoryRepository->getByConditions(['_id' => BaseTransformer::normalizeId($categoryId)]);
            if ($cat) {
                $categorySnap = ['name' => $cat->getName(), 'slug' => $cat->getSlug()];
            }
        }
        $lineId = $data['product_line_id'] ?? null;
        if ($lineId) {
            $line = $this->productLineRepository->getByConditions(['_id' => BaseTransformer::normalizeId($lineId)]);
            if ($line) {
                $lineSnap = ['name' => $line->getName(), 'slug' => $line->getSlug()];
            }
        }

        ## Variants + tính price_min/price_max
        $variants = [];
        $prices = [];
        foreach ((array) ($data['variants'] ?? []) as $v) {
            $price = (int) ($v['price'] ?? 0);
            $prices[] = $price;
            $variants[] = [
                '_id' => new ObjectId(),
                'sku' => $v['sku'] ?? null,
                'size' => $v['size'] ?? null,
                'gold_weight' => $v['gold_weight'] ?? null,
                'stone_weight' => $v['stone_weight'] ?? null,
                'price' => $price,
                'compare_at_price' => isset($v['compare_at_price']) ? (int) $v['compare_at_price'] : null,
                'is_default' => (bool) ($v['is_default'] ?? false),
                'status' => $v['status'] ?? 'active',
                'total_stock' => (int) ($v['total_stock'] ?? 0),
            ];
        }
        $priceMin = !empty($prices) ? min($prices) : (int) ($data['price_min'] ?? 0);
        $priceMax = !empty($prices) ? max($prices) : (int) ($data['price_max'] ?? 0);

        $now = Carbon::now()->getTimestamp();
        $p = $this->productRepository->create([
            'code' => $code,
            'display_code' => $data['display_code'] ?? $code,
            'name' => $data['name'],
            'slug' => $slug,
            'type' => $data['type'] ?? Product::TYPE_JEWELRY,
            'status' => $data['status'] ?? Product::STATUS_DRAFT,
            'category_id' => BaseTransformer::normalizeId($categoryId),
            'category_ids' => BaseTransformer::normalizeListId((array) ($data['category_ids'] ?? ($categoryId ? [$categoryId] : []))),
            'brand_id' => BaseTransformer::normalizeId($brandId),
            'product_line_id' => BaseTransformer::normalizeId($lineId),
            'collection_ids' => BaseTransformer::normalizeListId((array) ($data['collection_ids'] ?? [])),
            'attribute_set_id' => BaseTransformer::normalizeId($data['attribute_set_id'] ?? null),
            'audiences' => (array) ($data['audiences'] ?? []),
            'brand' => $brandSnap,
            'category' => $categorySnap,
            'product_line' => $lineSnap,
            'attrs' => (array) ($data['attrs'] ?? []),
            'specs_display' => (array) ($data['specs_display'] ?? []),
            'variant_axis' => $data['variant_axis'] ?? null,
            'variants' => $variants,
            'price_min' => $priceMin,
            'price_max' => $priceMax,
            'pricing_mode' => $data['pricing_mode'] ?? Product::PRICING_FIXED,
            'pricing' => (array) ($data['pricing'] ?? []),
            'price_note' => $data['price_note'] ?? null,
            'card_note' => $data['card_note'] ?? null,
            'media_file_ids' => self::uniqueObjectIds(BaseTransformer::normalizeListId((array) ($data['media_file_ids'] ?? []))),
            'short_description' => $data['short_description'] ?? null,
            'description_html' => $data['description_html'] ?? null,
            'after_sales_policy_id' => BaseTransformer::normalizeId($data['after_sales_policy_id'] ?? null),
            'faq_ids' => BaseTransformer::normalizeListId((array) ($data['faq_ids'] ?? [])),
            'size_guide_id' => BaseTransformer::normalizeId($data['size_guide_id'] ?? null),
            'related_product_ids' => BaseTransformer::normalizeListId((array) ($data['related_product_ids'] ?? [])),
            'set_product_ids' => BaseTransformer::normalizeListId((array) ($data['set_product_ids'] ?? [])),
            'flags' => (array) ($data['flags'] ?? ['is_new' => false, 'is_best_seller' => false, 'is_featured' => false]),
            'rating' => ['avg' => 0, 'count' => 0, 'dist' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0]],
            'stats' => ['sold_count' => 0, 'view_count' => 0, 'wishlist_count' => 0],
            'certificate' => (array) ($data['certificate'] ?? []),
            'published_at' => ($data['status'] ?? Product::STATUS_DRAFT) === Product::STATUS_ACTIVE ? $now : null,
            'seo' => BaseTransformer::normalizeSeo((array) ($data['seo'] ?? [])),
            'created_by' => BaseTransformer::normalizeId((string) Auth::id()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$p) {
            $result->setResultError(message: 'Thêm mới sản phẩm thất bại');
            return $result;
        }
        $result->setResultSuccess(['product' => ['id' => (string) $p->getId(), 'slug' => $p->getSlug()]], 'Thêm mới sản phẩm thành công!');
        return $result;
    }

    public function updateProduct(Product $p, array $data): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $updateData = [];
        foreach (['name', 'short_description', 'description_html', 'price_note', 'card_note', 'variant_axis', 'pricing_mode'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = $data[$col];
            }
        }
        if (!empty($data['slug']) && $data['slug'] !== $p->getSlug()) {
            $slug = Str::slug($data['slug']);
            if ($this->productRepository->getByConditions(['slug' => $slug, 'deleted_at' => null])) {
                $result->setMessage('Slug đã tồn tại');
                return $result;
            }
            $updateData['slug'] = $slug;
        }
        if (!empty($data['type']) && in_array($data['type'], array_keys(Product::getAllType()), true)) {
            $updateData['type'] = $data['type'];
        }
        if (!empty($data['status']) && in_array($data['status'], array_keys(Product::getAllStatus()), true)) {
            $updateData['status'] = $data['status'];
            if ($data['status'] === Product::STATUS_ACTIVE && !$p->getPublishedAt()) {
                $updateData['published_at'] = Carbon::now()->getTimestamp();
            }
        }

        ## Snapshot refresh khi đổi brand/category/line
        foreach ([
            'brand_id' => [$this->brandRepository, 'brand'],
            'category_id' => [$this->categoryRepository, 'category'],
            'product_line_id' => [$this->productLineRepository, 'product_line'],
        ] as $col => [$repo, $snapKey]) {
            if (array_key_exists($col, $data)) {
                $id = $data[$col];
                $updateData[$col] = BaseTransformer::normalizeId($id);
                if ($id) {
                    $obj = $repo->getByConditions(['_id' => BaseTransformer::normalizeId($id)]);
                    $updateData[$snapKey] = $obj ? ['name' => $obj->getName(), 'slug' => $obj->getSlug()] : [];
                } else {
                    $updateData[$snapKey] = [];
                }
            }
        }

        foreach (['category_ids', 'collection_ids', 'media_file_ids', 'faq_ids', 'related_product_ids', 'set_product_ids'] as $col) {
            if (array_key_exists($col, $data)) {
                $ids = BaseTransformer::normalizeListId((array) $data[$col]);
                $updateData[$col] = $col === 'media_file_ids' ? self::uniqueObjectIds($ids) : $ids;
            }
        }
        foreach (['attribute_set_id', 'after_sales_policy_id', 'size_guide_id'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = BaseTransformer::normalizeId($data[$col]);
            }
        }
        foreach (['audiences', 'attrs', 'specs_display', 'flags', 'pricing', 'certificate'] as $col) {
            if (array_key_exists($col, $data)) {
                $updateData[$col] = (array) $data[$col];
            }
        }

        if (array_key_exists('variants', $data)) {
            $variants = [];
            $prices = [];
            foreach ((array) $data['variants'] as $v) {
                $price = (int) ($v['price'] ?? 0);
                $prices[] = $price;
                $variants[] = [
                    '_id' => !empty($v['_id']) ? BaseTransformer::normalizeId($v['_id']) : new ObjectId(),
                    'sku' => $v['sku'] ?? null,
                    'size' => $v['size'] ?? null,
                    'gold_weight' => $v['gold_weight'] ?? null,
                    'stone_weight' => $v['stone_weight'] ?? null,
                    'price' => $price,
                    'compare_at_price' => isset($v['compare_at_price']) ? (int) $v['compare_at_price'] : null,
                    'is_default' => (bool) ($v['is_default'] ?? false),
                    'status' => $v['status'] ?? 'active',
                    'total_stock' => (int) ($v['total_stock'] ?? 0),
                ];
            }
            $updateData['variants'] = $variants;
            if (!empty($prices)) {
                $updateData['price_min'] = min($prices);
                $updateData['price_max'] = max($prices);
            }
        }
        // Chấp nhận price_min/price_max trực tiếp khi SP không quản lý theo variants (import / enrich).
        if (!array_key_exists('variants', $data)) {
            if (isset($data['price_min']) && is_numeric($data['price_min'])) {
                $updateData['price_min'] = (int) $data['price_min'];
            }
            if (isset($data['price_max']) && is_numeric($data['price_max'])) {
                $updateData['price_max'] = (int) $data['price_max'];
            }
        }
        if (array_key_exists('seo', $data)) {
            $updateData['seo'] = BaseTransformer::normalizeSeo((array) $data['seo'], $p->getSeo());
        }

        if (empty($updateData)) {
            $result->setResultSuccess('Không có dữ liệu để cập nhật.');
            return $result;
        }
        $updateData['updated_by'] = BaseTransformer::normalizeId((string) Auth::id());
        $updateData['updated_at'] = Carbon::now()->getTimestamp();

        $ok = $this->productRepository->updateByConditions(['_id' => $p->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Cập nhật sản phẩm thất bại');
            return $result;
        }
        $result->setResultSuccess('Cập nhật sản phẩm thành công!');
        return $result;
    }

    public function changeStatus(Product $p, string $status): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        if (!in_array($status, array_keys(Product::getAllStatus()), true)) {
            $result->setMessage('Trạng thái không hợp lệ');
            return $result;
        }
        $updateData = ['status' => $status, 'updated_at' => Carbon::now()->getTimestamp()];
        if ($status === Product::STATUS_ACTIVE && !$p->getPublishedAt()) {
            $updateData['published_at'] = Carbon::now()->getTimestamp();
        }
        $ok = $this->productRepository->updateByConditions(['_id' => $p->getId()], $updateData);
        if (!$ok) {
            $result->setMessage('Đổi trạng thái thất bại');
            return $result;
        }
        $result->setResultSuccess('Đổi trạng thái thành công!');
        return $result;
    }

    public function deleteProduct(Product $p): ErrorCodeAggregate
    {
        $result = new ErrorCodeAggregate();
        $now = Carbon::now()->getTimestamp();
        $ok = $this->productRepository->updateByConditions(['_id' => $p->getId()], [
            'deleted_at' => $now,
            'updated_at' => $now,
        ]);
        if (!$ok) {
            $result->setMessage('Xoá sản phẩm thất bại');
            return $result;
        }
        $result->setResultSuccess('Xoá sản phẩm thành công!');
        return $result;
    }
}
