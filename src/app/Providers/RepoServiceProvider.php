<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\App\Repositories\UserRepositoryInterface::class, \App\Repositories\UserRepository::class);
        $this->app->bind(\App\Repositories\FileRepositoryInterface::class, \App\Repositories\FileRepository::class);
        $this->app->bind(\App\Repositories\RoleRepositoryInterface::class, \App\Repositories\RoleRepository::class);
        $this->app->bind(\App\Repositories\SettingRepositoryInterface::class, \App\Repositories\SettingRepository::class);

        ## Commerce — admin + landing shared
        $this->app->bind(\App\Repositories\BrandRepositoryInterface::class, \App\Repositories\BrandRepository::class);
        $this->app->bind(\App\Repositories\CategoryRepositoryInterface::class, \App\Repositories\CategoryRepository::class);
        $this->app->bind(\App\Repositories\CollectionRepositoryInterface::class, \App\Repositories\CollectionRepository::class);
        $this->app->bind(\App\Repositories\ProductLineRepositoryInterface::class, \App\Repositories\ProductLineRepository::class);
        $this->app->bind(\App\Repositories\ProductRepositoryInterface::class, \App\Repositories\ProductRepository::class);
        $this->app->bind(\App\Repositories\AttributeRepositoryInterface::class, \App\Repositories\AttributeRepository::class);
        $this->app->bind(\App\Repositories\AttributeSetRepositoryInterface::class, \App\Repositories\AttributeSetRepository::class);
        $this->app->bind(\App\Repositories\CustomerRepositoryInterface::class, \App\Repositories\CustomerRepository::class);
        $this->app->bind(\App\Repositories\OrderRepositoryInterface::class, \App\Repositories\OrderRepository::class);
        $this->app->bind(\App\Repositories\PromotionRepositoryInterface::class, \App\Repositories\PromotionRepository::class);
        $this->app->bind(\App\Repositories\StoreRepositoryInterface::class, \App\Repositories\StoreRepository::class);
        $this->app->bind(\App\Repositories\PostRepositoryInterface::class, \App\Repositories\PostRepository::class);
        $this->app->bind(\App\Repositories\PostCategoryRepositoryInterface::class, \App\Repositories\PostCategoryRepository::class);
        $this->app->bind(\App\Repositories\BannerRepositoryInterface::class, \App\Repositories\BannerRepository::class);
        $this->app->bind(\App\Repositories\GoldPriceRepositoryInterface::class, \App\Repositories\GoldPriceRepository::class);
        $this->app->bind(\App\Repositories\FaqRepositoryInterface::class, \App\Repositories\FaqRepository::class);
        $this->app->bind(\App\Repositories\PageRepositoryInterface::class, \App\Repositories\PageRepository::class);
        $this->app->bind(\App\Repositories\LeadRepositoryInterface::class, \App\Repositories\LeadRepository::class);
        $this->app->bind(\App\Repositories\InventoryRepositoryInterface::class, \App\Repositories\InventoryRepository::class);
        $this->app->bind(\App\Repositories\ReviewRepositoryInterface::class, \App\Repositories\ReviewRepository::class);
        $this->app->bind(\App\Repositories\ReturnRequestRepositoryInterface::class, \App\Repositories\ReturnRequestRepository::class);
        $this->app->bind(\App\Repositories\MediaRepositoryInterface::class, \App\Repositories\MediaRepository::class);

        ## Commerce — forward-defined modules scaffolded 2026-12-06
        $this->app->bind(\App\Repositories\BankRepositoryInterface::class, \App\Repositories\BankRepository::class);
        $this->app->bind(\App\Repositories\DocumentRepositoryInterface::class, \App\Repositories\DocumentRepository::class);
        $this->app->bind(\App\Repositories\RegionRepositoryInterface::class, \App\Repositories\RegionRepository::class);
        $this->app->bind(\App\Repositories\UrlRedirectRepositoryInterface::class, \App\Repositories\UrlRedirectRepository::class);
        $this->app->bind(\App\Repositories\SizeGuideRepositoryInterface::class, \App\Repositories\SizeGuideRepository::class);
        $this->app->bind(\App\Repositories\ConsentRepositoryInterface::class, \App\Repositories\ConsentRepository::class);
        $this->app->bind(\App\Repositories\HomeSectionRepositoryInterface::class, \App\Repositories\HomeSectionRepository::class);
        $this->app->bind(\App\Repositories\LandingPageRepositoryInterface::class, \App\Repositories\LandingPageRepository::class);
        $this->app->bind(\App\Repositories\MembershipTierRepositoryInterface::class, \App\Repositories\MembershipTierRepository::class);
        $this->app->bind(\App\Repositories\CouponRepositoryInterface::class, \App\Repositories\CouponRepository::class);
        $this->app->bind(\App\Repositories\CouponUsageRepositoryInterface::class, \App\Repositories\CouponUsageRepository::class);
        $this->app->bind(\App\Repositories\GiftCardRepositoryInterface::class, \App\Repositories\GiftCardRepository::class);
        $this->app->bind(\App\Repositories\InstallmentPlanRepositoryInterface::class, \App\Repositories\InstallmentPlanRepository::class);
        $this->app->bind(\App\Repositories\WishlistRepositoryInterface::class, \App\Repositories\WishlistRepository::class);
        $this->app->bind(\App\Repositories\PaymentMethodRepositoryInterface::class, \App\Repositories\PaymentMethodRepository::class);
        $this->app->bind(\App\Repositories\PaymentTransactionRepositoryInterface::class, \App\Repositories\PaymentTransactionRepository::class);
        $this->app->bind(\App\Repositories\EInvoiceRepositoryInterface::class, \App\Repositories\EInvoiceRepository::class);
        $this->app->bind(\App\Repositories\LoyaltyTransactionRepositoryInterface::class, \App\Repositories\LoyaltyTransactionRepository::class);
        $this->app->bind(\App\Repositories\ActivityLogRepositoryInterface::class, \App\Repositories\ActivityLogRepository::class);
        $this->app->bind(\App\Repositories\NotificationTemplateRepositoryInterface::class, \App\Repositories\NotificationTemplateRepository::class);
        $this->app->bind(\App\Repositories\NotificationLogRepositoryInterface::class, \App\Repositories\NotificationLogRepository::class);
        $this->app->bind(\App\Repositories\MenuRepositoryInterface::class, \App\Repositories\MenuRepository::class);
        $this->app->bind(\App\Repositories\EcardTemplateRepositoryInterface::class, \App\Repositories\EcardTemplateRepository::class);
        $this->app->bind(\App\Repositories\EcardCategoryRepositoryInterface::class, \App\Repositories\EcardCategoryRepository::class);
        $this->app->bind(\App\Repositories\LocationRepositoryInterface::class, \App\Repositories\LocationRepository::class);
        $this->app->bind(\App\Repositories\PostAuthorRepositoryInterface::class, \App\Repositories\PostAuthorRepository::class);

        ## Email-marketing (8 sub-modules, 2026-12-06)
        $this->app->bind(\App\Repositories\EmailMarketingTemplateRepositoryInterface::class, \App\Repositories\EmailMarketingTemplateRepository::class);
        $this->app->bind(\App\Repositories\EmailMarketingCampaignRepositoryInterface::class, \App\Repositories\EmailMarketingCampaignRepository::class);
        $this->app->bind(\App\Repositories\EmailMarketingAudienceRepositoryInterface::class, \App\Repositories\EmailMarketingAudienceRepository::class);
        $this->app->bind(\App\Repositories\EmailMarketingUnsubscribeRepositoryInterface::class, \App\Repositories\EmailMarketingUnsubscribeRepository::class);
        $this->app->bind(\App\Repositories\EmailMarketingImportRepositoryInterface::class, \App\Repositories\EmailMarketingImportRepository::class);
    }
}
