<?php

namespace App\Services\Landing;

use App\Domain\Aggregate\Common\DataAggregate;
use App\Models\Banner;
use App\Repositories\BannerRepositoryInterface;
use App\Repositories\BrandRepositoryInterface;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\CollectionRepositoryInterface;
use App\Repositories\FaqRepositoryInterface;
use App\Repositories\GoldPriceRepositoryInterface;
use App\Repositories\PageRepositoryInterface;
use App\Repositories\PostRepositoryInterface;
use App\Repositories\ProductLineRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\PromotionRepositoryInterface;
use App\Repositories\StoreRepositoryInterface;
use App\Transformer\BaseTransformer;
use App\Transformer\LandingPageTransformer;
use App\Transformer\PostRepositoryTransformer;
use App\Transformer\ProductRepositoryTransformer;
use Carbon\Carbon;

/**
 * Aggregator cho các trang landing /page/home, /page/about, /page/contact.
 * Gọi nhiều repository song song, gom thành payload section-based.
 * Không có nhánh phức tạp nên không tách thành nhiều private method.
 */
class LandingPageService
{
    protected BannerRepositoryInterface $bannerRepository;
    protected BrandRepositoryInterface $brandRepository;
    protected CategoryRepositoryInterface $categoryRepository;
    protected CollectionRepositoryInterface $collectionRepository;
    protected ProductLineRepositoryInterface $productLineRepository;
    protected ProductRepositoryInterface $productRepository;
    protected PostRepositoryInterface $postRepository;
    protected PromotionRepositoryInterface $promotionRepository;
    protected GoldPriceRepositoryInterface $goldPriceRepository;
    protected PageRepositoryInterface $pageRepository;
    protected FaqRepositoryInterface $faqRepository;
    protected StoreRepositoryInterface $storeRepository;

    public function __construct(
        BannerRepositoryInterface $bannerRepository,
        BrandRepositoryInterface $brandRepository,
        CategoryRepositoryInterface $categoryRepository,
        CollectionRepositoryInterface $collectionRepository,
        ProductLineRepositoryInterface $productLineRepository,
        ProductRepositoryInterface $productRepository,
        PostRepositoryInterface $postRepository,
        PromotionRepositoryInterface $promotionRepository,
        GoldPriceRepositoryInterface $goldPriceRepository,
        PageRepositoryInterface $pageRepository,
        FaqRepositoryInterface $faqRepository,
        StoreRepositoryInterface $storeRepository
    ) {
        $this->bannerRepository = $bannerRepository;
        $this->brandRepository = $brandRepository;
        $this->categoryRepository = $categoryRepository;
        $this->collectionRepository = $collectionRepository;
        $this->productLineRepository = $productLineRepository;
        $this->productRepository = $productRepository;
        $this->postRepository = $postRepository;
        $this->promotionRepository = $promotionRepository;
        $this->goldPriceRepository = $goldPriceRepository;
        $this->pageRepository = $pageRepository;
        $this->faqRepository = $faqRepository;
        $this->storeRepository = $storeRepository;
    }

    public function getHomePageForLanding(): DataAggregate
    {
        $result = new DataAggregate();
        $now = Carbon::now()->getTimestamp();

        ## Banners
        $heroBanners = LandingPageTransformer::toHeroBannerList(
            $this->bannerRepository->getActiveByPosition(Banner::POSITION_HOME_HERO, $now)
        );
        $subBanners = LandingPageTransformer::toSubBannerList(
            $this->bannerRepository->getActiveByPosition(Banner::POSITION_PROMO_PAGE, $now)
        );

        ## Mega menu
        $megaMenu = LandingPageTransformer::toMegaMenuCategoryList(
            $this->categoryRepository->getCategoryList(['only_root' => true, 'status' => 'active'])
        );

        ## Product sections
        $featuredProducts = ProductRepositoryTransformer::getProductList(
            $this->productRepository->getFeaturedByFlag('is_featured', 12)
        );
        $bestsellerProducts = ProductRepositoryTransformer::getProductList(
            $this->productRepository->getFeaturedByFlag('is_best_seller', 12)
        );
        $newProducts = ProductRepositoryTransformer::getProductList(
            $this->productRepository->getFeaturedByFlag('is_new', 12)
        );

        ## Jewelry lines featured + 8 SP đầu mỗi line
        $jewelryLinesRaw = [];
        foreach ($this->productLineRepository->getProductLineList(['is_featured_home' => true, 'status' => 'active']) as $line) {
            $lineId = BaseTransformer::convertIdToString($line['_id'] ?? null);
            $products = $lineId
                ? $this->productRepository->getPublicList(1, 8, ['product_line_id' => $lineId, 'sort' => 'bestseller'])
                : collect();
            $jewelryLinesRaw[] = ['line' => (array) $line, 'products' => $products];
        }
        $jewelryLines = LandingPageTransformer::toJewelryLineWithProductList($jewelryLinesRaw);

        ## Collections featured (7 đầu)
        $collectionsFeatured = LandingPageTransformer::toFeaturedCollectionList(
            $this->collectionRepository->getCollectionList(1, 7, ['status' => 'active'])
        );

        ## Blog teasers
        $blogTeasers = PostRepositoryTransformer::getPostList($this->postRepository->getFeaturedPosts(5));

        ## Brands featured
        $brandsShowcase = LandingPageTransformer::toFeaturedBrandList(
            $this->brandRepository->getBrandList(1, 10, ['is_featured' => true, 'status' => 'active'])
        );

        ## Gold price
        $goldPriceQuick = LandingPageTransformer::toGoldPriceQuickList(
            $this->goldPriceRepository->getCurrentByRegion('HCM')
        );

        ## Promotions trang chủ
        $promotionsHomepage = LandingPageTransformer::toHomepagePromotionList(
            $this->promotionRepository->getActiveForHomepage($now, 3)
        );

        $result->setResultSuccess([
            'page' => [
                'title' => 'PNJ — Trang sức vàng, kim cương, đá quý',
                'description' => 'Khám phá bộ sưu tập trang sức PNJ: nhẫn cưới, dây chuyền, lắc tay, vòng vàng, kim cương chính hãng.',
            ],
            'sections' => [
                'hero_banners' => $heroBanners,
                'sub_banners' => $subBanners,
                'mega_menu' => $megaMenu,
                'featured_products' => $featuredProducts,
                'bestseller_products' => $bestsellerProducts,
                'new_products' => $newProducts,
                'jewelry_lines' => $jewelryLines,
                'collections_featured' => $collectionsFeatured,
                'blog_teasers' => $blogTeasers,
                'brands_showcase' => $brandsShowcase,
                'gold_price_quick' => $goldPriceQuick,
                'promotions_homepage' => $promotionsHomepage,
            ],
        ]);
        return $result;
    }

    public function getAboutPageForLanding(): DataAggregate
    {
        $result = new DataAggregate();
        $p = $this->pageRepository->getByConditions(['slug' => 'about', 'status' => 'active']);
        if (!$p) {
            $result->setResultSuccess([
                'page' => ['title' => 'Về PNJ', 'description' => 'Giới thiệu về PNJ'],
                'sections' => ['content_html' => null, 'milestones' => [], 'values' => []],
            ]);
            return $result;
        }
        $result->setResultSuccess([
            'page' => [
                'title' => $p->getTitle() ?? 'Về PNJ',
                'description' => $p->getSeo()['description'] ?? null,
            ],
            'sections' => [
                'content_html' => $p->getContentHtml(),
                'seo' => BaseTransformer::convertSeo($p->getSeo()),
            ],
        ]);
        return $result;
    }

    public function getContactPageForLanding(): DataAggregate
    {
        $result = new DataAggregate();
        $p = $this->pageRepository->getByConditions(['slug' => 'contact', 'status' => 'active']);
        $featuredStores = LandingPageTransformer::toStoreTeaserList(
            $this->storeRepository->getStoreList(['status' => 'active']),
            10
        );
        $faqGroups = LandingPageTransformer::toFaqGroupList(
            $this->faqRepository->getPublicFaqGrouped(null)
        );

        $result->setResultSuccess([
            'page' => [
                'title' => $p?->getTitle() ?? 'Liên hệ PNJ',
                'description' => $p?->getSeo()['description'] ?? null,
            ],
            'sections' => [
                'content_html' => $p?->getContentHtml(),
                'channels' => [
                    'hotline' => '1800 54 54 57',
                    'email' => 'cskh@pnj.com.vn',
                ],
                'featured_stores' => $featuredStores,
                'faqs' => $faqGroups,
            ],
        ]);
        return $result;
    }
}
