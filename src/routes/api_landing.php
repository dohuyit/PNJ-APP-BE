<?php

use Illuminate\Support\Facades\Route;

/**
 * API public cho storefront landing (PNJ e-commerce).
 * Prefix: /api/landing/v1  — throttle 'landing' (120 req/min theo IP, AppServiceProvider.configureRateLimiting).
 * Controller: chỉ validate đầu vào + delegate sang Service.
 * Service: business logic + gọi Repository + Transformer.
 */
Route::prefix('landing/v1')->middleware(['throttle:landing'])->group(function () {

    ## Page aggregator
    Route::get('/page/home', [\App\Http\Controllers\Landing\PageController::class, 'getHomePageForLanding']);
    Route::get('/page/about', [\App\Http\Controllers\Landing\PageController::class, 'getAboutPageForLanding']);
    Route::get('/page/contact', [\App\Http\Controllers\Landing\PageController::class, 'getContactPageForLanding']);

    ## Catalog
    Route::get('/mega-menu', [\App\Http\Controllers\Landing\CatalogController::class, 'getMegaMenuForLanding']);
    Route::get('/category/{type}/{id}/list', [\App\Http\Controllers\Landing\CatalogController::class, 'getCategoryProductListForLanding']);
    Route::get('/product/{slug}', [\App\Http\Controllers\Landing\CatalogController::class, 'getProductDetailForLanding']);
    Route::get('/search', [\App\Http\Controllers\Landing\CatalogController::class, 'searchProductsForLanding']);

    ## Blog
    Route::get('/blog/list', [\App\Http\Controllers\Landing\BlogController::class, 'getBlogListForLanding']);
    Route::get('/blog/{slug}', [\App\Http\Controllers\Landing\BlogController::class, 'getBlogDetailForLanding']);

    ## Pages tĩnh + lookup
    Route::get('/stores', [\App\Http\Controllers\Landing\MiscController::class, 'getStoreListForLanding']);
    Route::get('/faq/list', [\App\Http\Controllers\Landing\MiscController::class, 'getFaqListForLanding']);
    Route::get('/policy/{key}', [\App\Http\Controllers\Landing\MiscController::class, 'getPolicyForLanding']);
    Route::get('/gold-price/current', [\App\Http\Controllers\Landing\MiscController::class, 'getGoldPriceCurrentForLanding']);
    Route::get('/address/provinces', [\App\Http\Controllers\Landing\MiscController::class, 'getProvinceListForLanding']);

    ## Form submit (POST public — no auth)
    Route::post('/order/create', [\App\Http\Controllers\Landing\OrderController::class, 'createOrderFromLanding']);
    Route::get('/order/{orderNo}', [\App\Http\Controllers\Landing\OrderController::class, 'lookupOrderFromLanding']);
    Route::get('/order/{orderNo}/lookup', [\App\Http\Controllers\Landing\OrderController::class, 'lookupOrderFromLanding']);
    Route::post('/voucher/validate', [\App\Http\Controllers\Landing\OrderController::class, 'validateVoucherFromLanding']);
    Route::post('/contact/submit', [\App\Http\Controllers\Landing\MiscController::class, 'submitContactFromLanding']);
    Route::post('/newsletter/subscribe', [\App\Http\Controllers\Landing\MiscController::class, 'subscribeNewsletterFromLanding']);

    ## Landing extras (2026-12-06) — wrap admin repos for public storefront pages
    Route::get('/ecard/template/list',     [\App\Http\Controllers\Landing\ExtrasController::class, 'getEcardTemplateListForLanding']);
    Route::get('/ecard/category/list',     [\App\Http\Controllers\Landing\ExtrasController::class, 'getEcardCategoryListForLanding']);
    Route::get('/membership-tier/list',    [\App\Http\Controllers\Landing\ExtrasController::class, 'getMembershipTierListForLanding']);
    Route::get('/gold-price/history',      [\App\Http\Controllers\Landing\ExtrasController::class, 'getGoldPriceHistoryForLanding']);
    Route::get('/gold-price/types',        [\App\Http\Controllers\Landing\ExtrasController::class, 'getGoldTypesForLanding']);
    Route::get('/gold-price/regions',      [\App\Http\Controllers\Landing\ExtrasController::class, 'getGoldPriceRegionsForLanding']);
    Route::get('/collection/by-slug/{slug}', [\App\Http\Controllers\Landing\ExtrasController::class, 'getCollectionBySlugForLanding']);
    Route::get('/collection/list',         [\App\Http\Controllers\Landing\ExtrasController::class, 'getCollectionListForLanding']);
});
