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
    }
}
