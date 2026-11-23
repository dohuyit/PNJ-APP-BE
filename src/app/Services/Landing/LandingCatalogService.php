<?php

namespace App\Services\Landing;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Domain\Aggregate\Common\ErrorCodeAggregate;
use App\Helpers\MongoDBHelper;
use App\Repositories\BrandRepositoryInterface;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\CollectionRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\CategoryRepositoryTransformer;
use App\Transformer\LandingCatalogTransformer;
use App\Transformer\ProductRepositoryTransformer;
use Illuminate\Support\Facades\DB;

/**
 * Landing catalog — mega menu, category product list, product detail, search.
 * Logic chỉ build filter rồi gọi repo + transformer; không rẽ nhánh nên để chung trong hàm chính.
 */
class LandingCatalogService
{
    protected ProductRepositoryInterface $productRepository;
    protected CategoryRepositoryInterface $categoryRepository;
    protected BrandRepositoryInterface $brandRepository;
    protected CollectionRepositoryInterface $collectionRepository;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        CategoryRepositoryInterface $categoryRepository,
        BrandRepositoryInterface $brandRepository,
        CollectionRepositoryInterface $collectionRepository
    ) {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->brandRepository = $brandRepository;
        $this->collectionRepository = $collectionRepository;
    }

    public function getMegaMenuForLanding(): DataAggregate
    {
        $result = new DataAggregate();
        $tree = CategoryRepositoryTransformer::getCategoryTree(
            $this->categoryRepository->getCategoryTree(['status' => 'active'])
        );
        $brands = LandingCatalogTransformer::toMegaMenuBrandList(
            $this->brandRepository->getBrandList(1, 20, ['is_featured' => true, 'status' => 'active'])
        );
        $weddingCollections = LandingCatalogTransformer::toMegaMenuWeddingCollectionList(
            $this->collectionRepository->getCollectionList(1, 10, ['is_wedding' => true, 'status' => 'active'])
        );
        $result->setResultSuccess([
            'categories' => $tree,
            'brands_featured' => $brands,
            'collections_wedding' => $weddingCollections,
        ]);
        return $result;
    }

    public function getCategoryProductListForLanding(string $type, string $idOrSlug, array $params): DataAggregate
    {
        $result = new DataAggregate();

        $category = MongoDBHelper::isObjectIdValid($idOrSlug)
            ? $this->categoryRepository->getByConditions(['_id' => BaseTransformer::normalizeId($idOrSlug), 'deleted_at' => null])
            : $this->categoryRepository->getByConditions(['slug' => $idOrSlug, 'deleted_at' => null]);

        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = min(48, !empty($params['limit']) ? (int) $params['limit'] : 24);

        $filter = array_filter([
            'sort' => $params['sort'] ?? null,
            'material' => $params['material'] ?? null,
            'audience' => $params['audience'] ?? null,
            'price_min' => $params['price_min'] ?? null,
            'price_max' => $params['price_max'] ?? null,
            'brand_id' => $params['brand_id'] ?? null,
            'type' => $type,
        ], fn($v) => $v !== null && $v !== '');
        if ($category) {
            $filter['category_id'] = (string) $category->getId();
        }

        $items = $this->productRepository->getPublicList($page, $limit, $filter);
        $total = $this->productRepository->getPublicTotal($filter);

        $result->setResultSuccess([
            'category' => LandingCatalogTransformer::toCategoryInfoForLanding($category),
            'products' => ProductRepositoryTransformer::getProductList($items),
            'meta' => [
                'page' => $page,
                'perPage' => $limit,
                'total' => $total,
                'totalPage' => $limit > 0 ? (int) ceil($total / $limit) : 0,
                'has_more' => ($page * $limit) < $total,
            ],
            'filters_available' => LandingCatalogTransformer::getDefaultFiltersAvailable(),
        ]);
        return $result;
    }

    public function getProductDetailForLanding(string $slug): DataAggregate
    {
        $result = new DataAggregate();
        $raw = $this->productRepository->getProductDetailByIdOrSlug($slug);
        if (!$raw) {
            $result->setResultError(message: 'Sản phẩm không tồn tại', code: 'NOT_FOUND');
            return $result;
        }

        ## Tăng view_count atomic qua repo không quá quan trọng — có thể giữ atomic $inc tại chỗ
        DB::table('products')->raw(fn($c) => $c->updateOne(
            ['_id' => $raw['_id']],
            ['$inc' => ['stats.view_count' => 1]]
        ));

        $product = ProductRepositoryTransformer::toDetail($raw);

        $relatedRaw = collect();
        $categoryId = BaseTransformer::convertIdToString($raw['category_id'] ?? null);
        if ($categoryId) {
            $relatedRaw = $this->productRepository->getRelatedProducts($categoryId, (string) ($raw['_id'] ?? ''), 8);
        }

        $result->setResultSuccess([
            'product' => $product,
            'related_products' => ProductRepositoryTransformer::getProductList($relatedRaw),
            'breadcrumb' => LandingCatalogTransformer::buildProductBreadcrumb($raw, $product),
        ]);
        return $result;
    }

    public function searchProductsForLanding(array $params): DataAggregate
    {
        $result = new DataAggregate();
        $query = trim((string) ($params['query'] ?? ''));
        $page = !empty($params['page']) ? (int) $params['page'] : 1;
        $limit = min(48, !empty($params['limit']) ? (int) $params['limit'] : 24);

        $filter = array_filter([
            'sort' => $params['sort'] ?? null,
            'type' => $params['type'] ?? null,
            'audience' => $params['audience'] ?? null,
            'brand_id' => $params['brand_id'] ?? null,
            'price_min' => $params['price_min'] ?? null,
            'price_max' => $params['price_max'] ?? null,
        ], fn($v) => $v !== null && $v !== '');
        $filter['query'] = $query;

        $items = $query !== '' ? $this->productRepository->getPublicList($page, $limit, $filter) : collect();
        $total = $query !== '' ? $this->productRepository->getPublicTotal($filter) : 0;

        $result->setResultSuccess([
            'query' => $query,
            'products' => ProductRepositoryTransformer::getProductList($items),
            'meta' => [
                'page' => $page,
                'perPage' => $limit,
                'total' => $total,
                'has_more' => ($page * $limit) < $total,
            ],
            'quick_filters' => LandingCatalogTransformer::getSearchQuickFilters(),
        ]);
        return $result;
    }
}
