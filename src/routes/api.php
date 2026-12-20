<?php

use App\Models\Permission;
use Illuminate\Support\Facades\Route;

## Auth
Route::post('/auth/login', [\App\Http\Controllers\V1\Auth\AuthController::class, 'login']);
Route::post('/auth/logout', [\App\Http\Controllers\V1\Auth\AuthController::class, 'logout'])->middleware(['auth:sanctum']);
Route::get('/auth/me', [\App\Http\Controllers\V1\User\UserController::class, 'getMe'])->middleware(['auth:sanctum']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    ## Profile
    Route::post('v1/profile/update', [\App\Http\Controllers\V1\User\UserController::class, 'updateUserProfile']);

    ## User
    Route::get('v1/user/list', [\App\Http\Controllers\V1\User\UserController::class, 'getUserList'])->can(Permission::SECURITY_VIEW);
    Route::get('v1/user/status/count', [\App\Http\Controllers\V1\User\UserController::class, 'getUserStatusCount'])->can(Permission::SECURITY_VIEW);
    Route::post('v1/user/{_id}/update', [\App\Http\Controllers\V1\User\UserController::class, 'updateUser'])->can(Permission::SECURITY_EDIT);
    Route::post('v1/user/{_id}/block', [\App\Http\Controllers\V1\User\UserController::class, 'blockUser'])->can(Permission::SECURITY_EDIT);
    Route::post('v1/user/{_id}/unblock', [\App\Http\Controllers\V1\User\UserController::class, 'unblockUser'])->can(Permission::SECURITY_EDIT);
    Route::post('v1/user/{_id}/delete', [\App\Http\Controllers\V1\User\UserController::class, 'deleteUserById'])->can(Permission::SECURITY_DELETE);

    ## Role
    Route::get('v1/role/list', [\App\Http\Controllers\V1\Role\RoleController::class, 'getRoleList'])->can(Permission::SECURITY_VIEW);
    Route::get('v1/permission/matrix', [\App\Http\Controllers\V1\Role\RoleController::class, 'getPermissionMatrix'])->can(Permission::SECURITY_VIEW);
    Route::post('v1/role/create', [\App\Http\Controllers\V1\Role\RoleController::class, 'createRole'])->can(Permission::SECURITY_CREATE);
    Route::post('v1/role/{_id}/update', [\App\Http\Controllers\V1\Role\RoleController::class, 'updateRole'])->can(Permission::SECURITY_EDIT);
    Route::post('v1/role/{_id}/delete', [\App\Http\Controllers\V1\Role\RoleController::class, 'deleteRole'])->can(Permission::SECURITY_DELETE);

    ## Setting
    Route::get('v1/setting/detail', [\App\Http\Controllers\V1\Setting\SettingController::class, 'getSettingDetail']);
    Route::post('v1/setting/site-meta/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateSiteMeta'])->can(Permission::SEO_META_EDIT);
    Route::post('v1/setting/seo-defaults/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateSeoDefaults'])->can(Permission::SEO_META_EDIT);
    Route::post('v1/setting/verification/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateVerification'])->can(Permission::SEO_META_EDIT);
    Route::post('v1/setting/schema-org/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateSchemaOrg'])->can(Permission::SEO_SCHEMA_EDIT);
    Route::post('v1/setting/sitemap/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateSitemap'])->can(Permission::SEO_TECH_EDIT);
    Route::post('v1/setting/seo-files/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateSeoFiles'])->can(Permission::SEO_TECH_EDIT);
    Route::post('v1/setting/form-options/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateFormOptions'])->can(Permission::LEADS_EDIT);
    Route::post('v1/setting/webhook/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updateWebhook'])->can(Permission::LEADS_EDIT);
    Route::post('v1/setting/platform-categories/update', [\App\Http\Controllers\V1\Setting\SettingController::class, 'updatePlatformCategories'])->can(Permission::PLATFORM_UPDATES_EDIT);

    ## File
    Route::post('v1/file/upload', [\App\Http\Controllers\V1\File\FileUploadController::class, 'singleUpload']);

    ## =========================================================================
    ## Commerce — Admin management APIs (e-commerce PNJ)
    ## Chỉ require auth:sanctum; chưa gắn ->can() để đơn giản — sẽ wire fine-grained
    ## permission sau khi mở rộng Permission matrix.
    ## =========================================================================

    ## Brand
    Route::get('v1/commerce/brand/list', [\App\Http\Controllers\V1\Commerce\BrandController::class, 'getBrandList']);
    Route::get('v1/commerce/brand/filter', [\App\Http\Controllers\V1\Commerce\BrandController::class, 'getBrandFilter']);
    Route::get('v1/commerce/brand/{_id}/detail', [\App\Http\Controllers\V1\Commerce\BrandController::class, 'getBrandDetail']);
    Route::post('v1/commerce/brand/create', [\App\Http\Controllers\V1\Commerce\BrandController::class, 'createBrand']);
    Route::post('v1/commerce/brand/{_id}/update', [\App\Http\Controllers\V1\Commerce\BrandController::class, 'updateBrand']);
    Route::post('v1/commerce/brand/{_id}/delete', [\App\Http\Controllers\V1\Commerce\BrandController::class, 'deleteBrand']);
    Route::post('v1/commerce/brand/reorder', [\App\Http\Controllers\V1\Commerce\BrandController::class, 'reorderBrandList']);

    ## Category
    Route::get('v1/commerce/category/list', [\App\Http\Controllers\V1\Commerce\CategoryController::class, 'getCategoryList']);
    Route::get('v1/commerce/category/tree', [\App\Http\Controllers\V1\Commerce\CategoryController::class, 'getCategoryTree']);
    Route::get('v1/commerce/category/{_id}/detail', [\App\Http\Controllers\V1\Commerce\CategoryController::class, 'getCategoryDetail']);
    Route::post('v1/commerce/category/create', [\App\Http\Controllers\V1\Commerce\CategoryController::class, 'createCategory']);
    Route::post('v1/commerce/category/{_id}/update', [\App\Http\Controllers\V1\Commerce\CategoryController::class, 'updateCategory']);
    Route::post('v1/commerce/category/{_id}/delete', [\App\Http\Controllers\V1\Commerce\CategoryController::class, 'deleteCategory']);

    ## Collection
    Route::get('v1/commerce/collection/list', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'getCollectionList']);
    Route::get('v1/commerce/collection/filter', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'getCollectionFilter']);
    Route::get('v1/commerce/collection/{_id}/detail', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'getCollectionDetail']);
    Route::post('v1/commerce/collection/create', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'createCollection']);
    Route::post('v1/commerce/collection/{_id}/update', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'updateCollection']);
    Route::post('v1/commerce/collection/{_id}/delete', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'deleteCollection']);

    ## ProductLine
    Route::get('v1/commerce/product-line/list', [\App\Http\Controllers\V1\Commerce\ProductLineController::class, 'getProductLineList']);
    Route::get('v1/commerce/product-line/filter', [\App\Http\Controllers\V1\Commerce\ProductLineController::class, 'getProductLineFilter']);
    Route::get('v1/commerce/product-line/{_id}/detail', [\App\Http\Controllers\V1\Commerce\ProductLineController::class, 'getProductLineDetail']);
    Route::post('v1/commerce/product-line/create', [\App\Http\Controllers\V1\Commerce\ProductLineController::class, 'createProductLine']);
    Route::post('v1/commerce/product-line/{_id}/update', [\App\Http\Controllers\V1\Commerce\ProductLineController::class, 'updateProductLine']);
    Route::post('v1/commerce/product-line/{_id}/delete', [\App\Http\Controllers\V1\Commerce\ProductLineController::class, 'deleteProductLine']);

    ## Attribute
    Route::get('v1/commerce/attribute/list', [\App\Http\Controllers\V1\Commerce\AttributeController::class, 'getAttributeList']);
    Route::get('v1/commerce/attribute/{_id}/detail', [\App\Http\Controllers\V1\Commerce\AttributeController::class, 'getAttributeDetail']);
    Route::post('v1/commerce/attribute/create', [\App\Http\Controllers\V1\Commerce\AttributeController::class, 'createAttribute']);
    Route::post('v1/commerce/attribute/{_id}/update', [\App\Http\Controllers\V1\Commerce\AttributeController::class, 'updateAttribute']);
    Route::post('v1/commerce/attribute/{_id}/delete', [\App\Http\Controllers\V1\Commerce\AttributeController::class, 'deleteAttribute']);

    ## AttributeSet
    Route::get('v1/commerce/attribute-set/list', [\App\Http\Controllers\V1\Commerce\AttributeSetController::class, 'getAttributeSetList']);
    Route::get('v1/commerce/attribute-set/{_id}/detail', [\App\Http\Controllers\V1\Commerce\AttributeSetController::class, 'getAttributeSetDetail']);
    Route::post('v1/commerce/attribute-set/create', [\App\Http\Controllers\V1\Commerce\AttributeSetController::class, 'createAttributeSet']);
    Route::post('v1/commerce/attribute-set/{_id}/update', [\App\Http\Controllers\V1\Commerce\AttributeSetController::class, 'updateAttributeSet']);
    Route::post('v1/commerce/attribute-set/{_id}/delete', [\App\Http\Controllers\V1\Commerce\AttributeSetController::class, 'deleteAttributeSet']);

    ## Product
    Route::get('v1/commerce/product/list', [\App\Http\Controllers\V1\Commerce\ProductController::class, 'getProductList']);
    Route::get('v1/commerce/product/status/count', [\App\Http\Controllers\V1\Commerce\ProductController::class, 'getProductStatusCount']);
    Route::get('v1/commerce/product/{_id}/detail', [\App\Http\Controllers\V1\Commerce\ProductController::class, 'getProductDetail']);
    Route::post('v1/commerce/product/create', [\App\Http\Controllers\V1\Commerce\ProductController::class, 'createProduct']);
    Route::post('v1/commerce/product/{_id}/update', [\App\Http\Controllers\V1\Commerce\ProductController::class, 'updateProduct']);
    Route::post('v1/commerce/product/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\ProductController::class, 'changeProductStatus']);
    Route::post('v1/commerce/product/{_id}/delete', [\App\Http\Controllers\V1\Commerce\ProductController::class, 'deleteProduct']);

    ## Customer
    Route::get('v1/commerce/customer/list', [\App\Http\Controllers\V1\Commerce\CustomerController::class, 'getCustomerList']);
    Route::get('v1/commerce/customer/status/count', [\App\Http\Controllers\V1\Commerce\CustomerController::class, 'getCustomerStatusCount']);
    Route::get('v1/commerce/customer/{_id}/detail', [\App\Http\Controllers\V1\Commerce\CustomerController::class, 'getCustomerDetail']);
    Route::post('v1/commerce/customer/{_id}/update', [\App\Http\Controllers\V1\Commerce\CustomerController::class, 'updateCustomer']);
    Route::post('v1/commerce/customer/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\CustomerController::class, 'changeCustomerStatus']);
    Route::post('v1/commerce/customer/{_id}/delete', [\App\Http\Controllers\V1\Commerce\CustomerController::class, 'deleteCustomer']);

    ## Order
    Route::get('v1/commerce/order/list', [\App\Http\Controllers\V1\Commerce\OrderController::class, 'getOrderList']);
    Route::get('v1/commerce/order/status/count', [\App\Http\Controllers\V1\Commerce\OrderController::class, 'getOrderStatusCount']);
    Route::get('v1/commerce/order/{idOrNo}/detail', [\App\Http\Controllers\V1\Commerce\OrderController::class, 'getOrderDetail']);
    Route::post('v1/commerce/order/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\OrderController::class, 'changeOrderStatus']);
    Route::post('v1/commerce/order/{_id}/admin-note', [\App\Http\Controllers\V1\Commerce\OrderController::class, 'updateOrderAdminNote']);

    ## Promotion
    Route::get('v1/commerce/promotion/list', [\App\Http\Controllers\V1\Commerce\PromotionController::class, 'getPromotionList']);
    Route::get('v1/commerce/promotion/{_id}/detail', [\App\Http\Controllers\V1\Commerce\PromotionController::class, 'getPromotionDetail']);
    Route::post('v1/commerce/promotion/create', [\App\Http\Controllers\V1\Commerce\PromotionController::class, 'createPromotion']);
    Route::post('v1/commerce/promotion/{_id}/update', [\App\Http\Controllers\V1\Commerce\PromotionController::class, 'updatePromotion']);
    Route::post('v1/commerce/promotion/{_id}/duplicate', [\App\Http\Controllers\V1\Commerce\PromotionController::class, 'duplicatePromotion']);
    Route::post('v1/commerce/promotion/{_id}/delete', [\App\Http\Controllers\V1\Commerce\PromotionController::class, 'deletePromotion']);

    ## Store
    Route::get('v1/commerce/store/list', [\App\Http\Controllers\V1\Commerce\StoreController::class, 'getStoreList']);
    Route::get('v1/commerce/store/provinces', [\App\Http\Controllers\V1\Commerce\StoreController::class, 'getProvinceList']);
    Route::get('v1/commerce/store/{_id}/detail', [\App\Http\Controllers\V1\Commerce\StoreController::class, 'getStoreDetail']);
    Route::post('v1/commerce/store/create', [\App\Http\Controllers\V1\Commerce\StoreController::class, 'createStore']);
    Route::post('v1/commerce/store/{_id}/update', [\App\Http\Controllers\V1\Commerce\StoreController::class, 'updateStore']);
    Route::post('v1/commerce/store/{_id}/delete', [\App\Http\Controllers\V1\Commerce\StoreController::class, 'deleteStore']);

    ## Blog (Post + PostCategory)
    Route::get('v1/commerce/post/list', [\App\Http\Controllers\V1\Commerce\PostController::class, 'getPostList']);
    Route::get('v1/commerce/post/{idOrSlug}/detail', [\App\Http\Controllers\V1\Commerce\PostController::class, 'getPostDetail']);
    Route::post('v1/commerce/post/create', [\App\Http\Controllers\V1\Commerce\PostController::class, 'createPost']);
    Route::post('v1/commerce/post/{_id}/update', [\App\Http\Controllers\V1\Commerce\PostController::class, 'updatePost']);
    Route::post('v1/commerce/post/{_id}/delete', [\App\Http\Controllers\V1\Commerce\PostController::class, 'deletePost']);
    Route::get('v1/commerce/post-category/list', [\App\Http\Controllers\V1\Commerce\PostCategoryController::class, 'getPostCategoryList']);
    Route::post('v1/commerce/post-category/create', [\App\Http\Controllers\V1\Commerce\PostCategoryController::class, 'createPostCategory']);
    Route::post('v1/commerce/post-category/{_id}/update', [\App\Http\Controllers\V1\Commerce\PostCategoryController::class, 'updatePostCategory']);
    Route::post('v1/commerce/post-category/{_id}/delete', [\App\Http\Controllers\V1\Commerce\PostCategoryController::class, 'deletePostCategory']);

    ## Banner
    Route::get('v1/commerce/banner/list', [\App\Http\Controllers\V1\Commerce\BannerController::class, 'getBannerList']);
    Route::post('v1/commerce/banner/create', [\App\Http\Controllers\V1\Commerce\BannerController::class, 'createBanner']);
    Route::post('v1/commerce/banner/{_id}/update', [\App\Http\Controllers\V1\Commerce\BannerController::class, 'updateBanner']);
    Route::post('v1/commerce/banner/{_id}/delete', [\App\Http\Controllers\V1\Commerce\BannerController::class, 'deleteBanner']);

    ## FAQ
    Route::get('v1/commerce/faq/list', [\App\Http\Controllers\V1\Commerce\FaqController::class, 'getFaqList']);
    Route::post('v1/commerce/faq/create', [\App\Http\Controllers\V1\Commerce\FaqController::class, 'createFaq']);
    Route::post('v1/commerce/faq/{_id}/update', [\App\Http\Controllers\V1\Commerce\FaqController::class, 'updateFaq']);
    Route::post('v1/commerce/faq/{_id}/delete', [\App\Http\Controllers\V1\Commerce\FaqController::class, 'deleteFaq']);

    ## Page (Pháp lý / Giới thiệu / Dịch vụ)
    Route::get('v1/commerce/page/list', [\App\Http\Controllers\V1\Commerce\PageController::class, 'getPageList']);
    Route::get('v1/commerce/page/{idOrSlug}/detail', [\App\Http\Controllers\V1\Commerce\PageController::class, 'getPageDetail']);
    Route::post('v1/commerce/page/create', [\App\Http\Controllers\V1\Commerce\PageController::class, 'createPage']);
    Route::post('v1/commerce/page/{_id}/update', [\App\Http\Controllers\V1\Commerce\PageController::class, 'updatePage']);
    Route::post('v1/commerce/page/{_id}/delete', [\App\Http\Controllers\V1\Commerce\PageController::class, 'deletePage']);

    ## Lead (yêu cầu tư vấn — chỉ đọc + thao tác, submit từ landing)
    Route::get('v1/commerce/lead/list', [\App\Http\Controllers\V1\Commerce\LeadController::class, 'getLeadList']);
    Route::post('v1/commerce/lead/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\LeadController::class, 'changeLeadStatus']);
    Route::post('v1/commerce/lead/{_id}/note', [\App\Http\Controllers\V1\Commerce\LeadController::class, 'addLeadNote']);

    ## GoldPrice
    Route::get('v1/commerce/gold-price/current', [\App\Http\Controllers\V1\Commerce\GoldPriceController::class, 'getGoldPriceCurrent']);
    Route::get('v1/commerce/gold-price/history', [\App\Http\Controllers\V1\Commerce\GoldPriceController::class, 'getGoldPriceHistory']);
    Route::post('v1/commerce/gold-price/push', [\App\Http\Controllers\V1\Commerce\GoldPriceController::class, 'pushGoldPrice']);

    ## Media library (xem files; upload dùng /v1/file/upload có sẵn)
    Route::get('v1/commerce/media/list', [\App\Http\Controllers\V1\Commerce\MediaController::class, 'getMediaList']);
    Route::get('v1/commerce/media/folders', [\App\Http\Controllers\V1\Commerce\MediaController::class, 'getFolderList']);
    Route::post('v1/commerce/media/{_id}/delete', [\App\Http\Controllers\V1\Commerce\MediaController::class, 'deleteMedia']);

    ## Inventory
    Route::get('v1/commerce/inventory/list', [\App\Http\Controllers\V1\Commerce\InventoryController::class, 'getInventoryList']);
    Route::post('v1/commerce/inventory/adjust', [\App\Http\Controllers\V1\Commerce\InventoryController::class, 'adjustInventory']);

    ## Review
    Route::get('v1/commerce/review/list', [\App\Http\Controllers\V1\Commerce\ReviewController::class, 'getReviewList']);
    Route::post('v1/commerce/review/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\ReviewController::class, 'changeReviewStatus']);
    Route::post('v1/commerce/review/{_id}/reply', [\App\Http\Controllers\V1\Commerce\ReviewController::class, 'replyReview']);

    ## ReturnRequest
    Route::get('v1/commerce/return-request/list', [\App\Http\Controllers\V1\Commerce\ReturnRequestController::class, 'getReturnRequestList']);
    Route::post('v1/commerce/return-request/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\ReturnRequestController::class, 'changeReturnRequestStatus']);

    ## Dashboard KPI
    Route::get('v1/commerce/dashboard/kpi', [\App\Http\Controllers\V1\Commerce\DashboardController::class, 'getDashboardKpi']);
    Route::get('v1/commerce/dashboard/revenue-series', [\App\Http\Controllers\V1\Commerce\DashboardController::class, 'getRevenueSeries']);
    Route::get('v1/commerce/dashboard/top-products', [\App\Http\Controllers\V1\Commerce\DashboardController::class, 'getTopProducts']);
    Route::get('v1/commerce/dashboard/order-status-breakdown', [\App\Http\Controllers\V1\Commerce\DashboardController::class, 'getOrderStatusBreakdown']);

    ## =========================================================================
    ## Commerce — forward-defined modules scaffolded 2026-12-06 (see docs/scaffold-brief-2026-12-06.md)
    ## Business logic is skeleton — every module has `// TODO:` comments on non-trivial branches.
    ## =========================================================================

    ## Bank
    Route::get('v1/commerce/bank/list',                   [\App\Http\Controllers\V1\Commerce\BankController::class, 'getBankList']);
    Route::get('v1/commerce/bank/status/count',           [\App\Http\Controllers\V1\Commerce\BankController::class, 'getBankStatusCount']);
    Route::get('v1/commerce/bank/filter',                 [\App\Http\Controllers\V1\Commerce\BankController::class, 'getBankFilter']);
    Route::get('v1/commerce/bank/{_id}/detail',           [\App\Http\Controllers\V1\Commerce\BankController::class, 'getBankDetail']);
    Route::post('v1/commerce/bank/create',                [\App\Http\Controllers\V1\Commerce\BankController::class, 'createBank']);
    Route::post('v1/commerce/bank/{_id}/update',          [\App\Http\Controllers\V1\Commerce\BankController::class, 'updateBank']);
    Route::post('v1/commerce/bank/{_id}/change-status',   [\App\Http\Controllers\V1\Commerce\BankController::class, 'changeBankStatus']);
    Route::post('v1/commerce/bank/{_id}/delete',          [\App\Http\Controllers\V1\Commerce\BankController::class, 'deleteBank']);

    ## Document
    Route::get('v1/commerce/document/list',               [\App\Http\Controllers\V1\Commerce\DocumentController::class, 'getDocumentList']);
    Route::get('v1/commerce/document/filter',             [\App\Http\Controllers\V1\Commerce\DocumentController::class, 'getDocumentFilter']);
    Route::get('v1/commerce/document/{_id}/detail',       [\App\Http\Controllers\V1\Commerce\DocumentController::class, 'getDocumentDetail']);
    Route::post('v1/commerce/document/create',            [\App\Http\Controllers\V1\Commerce\DocumentController::class, 'createDocument']);
    Route::post('v1/commerce/document/{_id}/update',      [\App\Http\Controllers\V1\Commerce\DocumentController::class, 'updateDocument']);
    Route::post('v1/commerce/document/{_id}/delete',      [\App\Http\Controllers\V1\Commerce\DocumentController::class, 'deleteDocument']);

    ## Region
    Route::get('v1/commerce/region/list',                 [\App\Http\Controllers\V1\Commerce\RegionController::class, 'getRegionList']);
    Route::get('v1/commerce/region/filter',               [\App\Http\Controllers\V1\Commerce\RegionController::class, 'getRegionFilter']);
    Route::get('v1/commerce/region/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\RegionController::class, 'getRegionDetail']);
    Route::post('v1/commerce/region/create',              [\App\Http\Controllers\V1\Commerce\RegionController::class, 'createRegion']);
    Route::post('v1/commerce/region/{_id}/update',        [\App\Http\Controllers\V1\Commerce\RegionController::class, 'updateRegion']);
    Route::post('v1/commerce/region/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\RegionController::class, 'deleteRegion']);

    ## UrlRedirect
    Route::get('v1/commerce/url-redirect/list',                 [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'getUrlRedirectList']);
    Route::get('v1/commerce/url-redirect/status/count',         [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'getUrlRedirectStatusCount']);
    Route::get('v1/commerce/url-redirect/filter',               [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'getUrlRedirectFilter']);
    Route::get('v1/commerce/url-redirect/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'getUrlRedirectDetail']);
    Route::post('v1/commerce/url-redirect/create',              [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'createUrlRedirect']);
    Route::post('v1/commerce/url-redirect/{_id}/update',        [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'updateUrlRedirect']);
    Route::post('v1/commerce/url-redirect/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'changeUrlRedirectStatus']);
    Route::post('v1/commerce/url-redirect/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\UrlRedirectController::class, 'deleteUrlRedirect']);

    ## SizeGuide
    Route::get('v1/commerce/size-guide/list',             [\App\Http\Controllers\V1\Commerce\SizeGuideController::class, 'getSizeGuideList']);
    Route::get('v1/commerce/size-guide/{_id}/detail',     [\App\Http\Controllers\V1\Commerce\SizeGuideController::class, 'getSizeGuideDetail']);
    Route::post('v1/commerce/size-guide/create',          [\App\Http\Controllers\V1\Commerce\SizeGuideController::class, 'createSizeGuide']);
    Route::post('v1/commerce/size-guide/{_id}/update',    [\App\Http\Controllers\V1\Commerce\SizeGuideController::class, 'updateSizeGuide']);
    Route::post('v1/commerce/size-guide/{_id}/delete',    [\App\Http\Controllers\V1\Commerce\SizeGuideController::class, 'deleteSizeGuide']);

    ## Consent (append-only + read)
    Route::get('v1/commerce/consent/list',                [\App\Http\Controllers\V1\Commerce\ConsentController::class, 'getConsentList']);
    Route::get('v1/commerce/consent/filter',              [\App\Http\Controllers\V1\Commerce\ConsentController::class, 'getConsentFilter']);
    Route::get('v1/commerce/consent/{_id}/detail',        [\App\Http\Controllers\V1\Commerce\ConsentController::class, 'getConsentDetail']);
    Route::post('v1/commerce/consent/{_id}/revoke',       [\App\Http\Controllers\V1\Commerce\ConsentController::class, 'revokeConsent']);
    Route::get('v1/commerce/consent/export',              [\App\Http\Controllers\V1\Commerce\ConsentController::class, 'exportConsent']);

    ## HomeSection
    Route::get('v1/commerce/home-section/list',                 [\App\Http\Controllers\V1\Commerce\HomeSectionController::class, 'getHomeSectionList']);
    Route::get('v1/commerce/home-section/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\HomeSectionController::class, 'getHomeSectionDetail']);
    Route::post('v1/commerce/home-section/create',              [\App\Http\Controllers\V1\Commerce\HomeSectionController::class, 'createHomeSection']);
    Route::post('v1/commerce/home-section/{_id}/update',        [\App\Http\Controllers\V1\Commerce\HomeSectionController::class, 'updateHomeSection']);
    Route::post('v1/commerce/home-section/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\HomeSectionController::class, 'changeHomeSectionStatus']);
    Route::post('v1/commerce/home-section/reorder',             [\App\Http\Controllers\V1\Commerce\HomeSectionController::class, 'reorderHomeSections']);
    Route::post('v1/commerce/home-section/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\HomeSectionController::class, 'deleteHomeSection']);

    ## LandingPage
    Route::get('v1/commerce/landing-page/list',                  [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'getLandingPageList']);
    Route::get('v1/commerce/landing-page/status/count',          [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'getLandingPageStatusCount']);
    Route::get('v1/commerce/landing-page/{_id}/detail',          [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'getLandingPageDetail']);
    Route::post('v1/commerce/landing-page/create',               [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'createLandingPage']);
    Route::post('v1/commerce/landing-page/{_id}/update',         [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'updateLandingPage']);
    Route::post('v1/commerce/landing-page/{_id}/change-status',  [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'changeLandingPageStatus']);
    Route::post('v1/commerce/landing-page/{_id}/duplicate',      [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'duplicateLandingPage']);
    Route::post('v1/commerce/landing-page/{_id}/publish',        [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'publishLandingPage']);
    Route::post('v1/commerce/landing-page/{_id}/delete',         [\App\Http\Controllers\V1\Commerce\LandingPageController::class, 'deleteLandingPage']);

    ## MembershipTier
    Route::get('v1/commerce/membership-tier/list',              [\App\Http\Controllers\V1\Commerce\MembershipTierController::class, 'getMembershipTierList']);
    Route::get('v1/commerce/membership-tier/{_id}/detail',      [\App\Http\Controllers\V1\Commerce\MembershipTierController::class, 'getMembershipTierDetail']);
    Route::post('v1/commerce/membership-tier/create',           [\App\Http\Controllers\V1\Commerce\MembershipTierController::class, 'createMembershipTier']);
    Route::post('v1/commerce/membership-tier/{_id}/update',     [\App\Http\Controllers\V1\Commerce\MembershipTierController::class, 'updateMembershipTier']);
    Route::post('v1/commerce/membership-tier/reorder',          [\App\Http\Controllers\V1\Commerce\MembershipTierController::class, 'reorderMembershipTiers']);
    Route::post('v1/commerce/membership-tier/{_id}/delete',     [\App\Http\Controllers\V1\Commerce\MembershipTierController::class, 'deleteMembershipTier']);

    ## Coupon
    Route::get('v1/commerce/coupon/list',                 [\App\Http\Controllers\V1\Commerce\CouponController::class, 'getCouponList']);
    Route::get('v1/commerce/coupon/status/count',         [\App\Http\Controllers\V1\Commerce\CouponController::class, 'getCouponStatusCount']);
    Route::get('v1/commerce/coupon/filter',               [\App\Http\Controllers\V1\Commerce\CouponController::class, 'getCouponFilter']);
    Route::get('v1/commerce/coupon/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\CouponController::class, 'getCouponDetail']);
    Route::post('v1/commerce/coupon/create',              [\App\Http\Controllers\V1\Commerce\CouponController::class, 'createCoupon']);
    Route::post('v1/commerce/coupon/{_id}/update',        [\App\Http\Controllers\V1\Commerce\CouponController::class, 'updateCoupon']);
    Route::post('v1/commerce/coupon/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\CouponController::class, 'changeCouponStatus']);
    Route::post('v1/commerce/coupon/{_id}/duplicate',     [\App\Http\Controllers\V1\Commerce\CouponController::class, 'duplicateCoupon']);
    Route::post('v1/commerce/coupon/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\CouponController::class, 'deleteCoupon']);

    ## CouponUsage (read-only)
    Route::get('v1/commerce/coupon-usage/list',           [\App\Http\Controllers\V1\Commerce\CouponUsageController::class, 'getCouponUsageList']);
    Route::get('v1/commerce/coupon-usage/filter',         [\App\Http\Controllers\V1\Commerce\CouponUsageController::class, 'getCouponUsageFilter']);
    Route::get('v1/commerce/coupon-usage/{_id}/detail',   [\App\Http\Controllers\V1\Commerce\CouponUsageController::class, 'getCouponUsageDetail']);

    ## GiftCard
    Route::get('v1/commerce/gift-card/list',               [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'getGiftCardList']);
    Route::get('v1/commerce/gift-card/status/count',       [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'getGiftCardStatusCount']);
    Route::get('v1/commerce/gift-card/filter',             [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'getGiftCardFilter']);
    Route::get('v1/commerce/gift-card/{_id}/detail',       [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'getGiftCardDetail']);
    Route::post('v1/commerce/gift-card/create',            [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'createGiftCard']);
    Route::post('v1/commerce/gift-card/{_id}/update',      [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'updateGiftCard']);
    Route::post('v1/commerce/gift-card/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'changeGiftCardStatus']);
    Route::post('v1/commerce/gift-card/{_id}/resend',      [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'resendGiftCard']);
    Route::post('v1/commerce/gift-card/{_id}/delete',      [\App\Http\Controllers\V1\Commerce\GiftCardController::class, 'deleteGiftCard']);

    ## InstallmentPlan
    Route::get('v1/commerce/installment-plan/list',                 [\App\Http\Controllers\V1\Commerce\InstallmentPlanController::class, 'getInstallmentPlanList']);
    Route::get('v1/commerce/installment-plan/filter',               [\App\Http\Controllers\V1\Commerce\InstallmentPlanController::class, 'getInstallmentPlanFilter']);
    Route::get('v1/commerce/installment-plan/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\InstallmentPlanController::class, 'getInstallmentPlanDetail']);
    Route::post('v1/commerce/installment-plan/create',              [\App\Http\Controllers\V1\Commerce\InstallmentPlanController::class, 'createInstallmentPlan']);
    Route::post('v1/commerce/installment-plan/{_id}/update',        [\App\Http\Controllers\V1\Commerce\InstallmentPlanController::class, 'updateInstallmentPlan']);
    Route::post('v1/commerce/installment-plan/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\InstallmentPlanController::class, 'changeInstallmentPlanStatus']);
    Route::post('v1/commerce/installment-plan/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\InstallmentPlanController::class, 'deleteInstallmentPlan']);

    ## Wishlist
    Route::get('v1/commerce/wishlist/list',               [\App\Http\Controllers\V1\Commerce\WishlistController::class, 'getWishlistList']);
    Route::get('v1/commerce/wishlist/filter',             [\App\Http\Controllers\V1\Commerce\WishlistController::class, 'getWishlistFilter']);
    Route::post('v1/commerce/wishlist/{_id}/delete',      [\App\Http\Controllers\V1\Commerce\WishlistController::class, 'deleteWishlist']);

    ## PaymentMethod
    Route::get('v1/commerce/payment-method/list',                 [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'getPaymentMethodList']);
    Route::get('v1/commerce/payment-method/filter',               [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'getPaymentMethodFilter']);
    Route::get('v1/commerce/payment-method/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'getPaymentMethodDetail']);
    Route::post('v1/commerce/payment-method/create',              [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'createPaymentMethod']);
    Route::post('v1/commerce/payment-method/{_id}/update',        [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'updatePaymentMethod']);
    Route::post('v1/commerce/payment-method/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'changePaymentMethodStatus']);
    Route::post('v1/commerce/payment-method/reorder',             [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'reorderPaymentMethods']);
    Route::post('v1/commerce/payment-method/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\PaymentMethodController::class, 'deletePaymentMethod']);

    ## PaymentTransaction (read + gateway ops)
    Route::get('v1/commerce/payment-transaction/list',             [\App\Http\Controllers\V1\Commerce\PaymentTransactionController::class, 'getPaymentTransactionList']);
    Route::get('v1/commerce/payment-transaction/status/count',     [\App\Http\Controllers\V1\Commerce\PaymentTransactionController::class, 'getPaymentTransactionStatusCount']);
    Route::get('v1/commerce/payment-transaction/filter',           [\App\Http\Controllers\V1\Commerce\PaymentTransactionController::class, 'getPaymentTransactionFilter']);
    Route::get('v1/commerce/payment-transaction/{_id}/detail',     [\App\Http\Controllers\V1\Commerce\PaymentTransactionController::class, 'getPaymentTransactionDetail']);
    Route::post('v1/commerce/payment-transaction/{_id}/refund',    [\App\Http\Controllers\V1\Commerce\PaymentTransactionController::class, 'refundPaymentTransaction']);
    Route::post('v1/commerce/payment-transaction/{_id}/capture',   [\App\Http\Controllers\V1\Commerce\PaymentTransactionController::class, 'capturePaymentTransaction']);
    Route::post('v1/commerce/payment-transaction/{_id}/void',      [\App\Http\Controllers\V1\Commerce\PaymentTransactionController::class, 'voidPaymentTransaction']);

    ## EInvoice
    Route::get('v1/commerce/e-invoice/list',              [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'getEInvoiceList']);
    Route::get('v1/commerce/e-invoice/status/count',      [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'getEInvoiceStatusCount']);
    Route::get('v1/commerce/e-invoice/filter',            [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'getEInvoiceFilter']);
    Route::get('v1/commerce/e-invoice/{_id}/detail',      [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'getEInvoiceDetail']);
    Route::post('v1/commerce/e-invoice/create',           [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'createEInvoice']);
    Route::post('v1/commerce/e-invoice/{_id}/update',     [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'updateEInvoice']);
    Route::post('v1/commerce/e-invoice/{_id}/issue',      [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'issueEInvoice']);
    Route::post('v1/commerce/e-invoice/{_id}/cancel',     [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'cancelEInvoice']);
    Route::post('v1/commerce/e-invoice/{_id}/resend',     [\App\Http\Controllers\V1\Commerce\EInvoiceController::class, 'resendEInvoice']);

    ## LoyaltyTransaction
    Route::get('v1/commerce/loyalty-transaction/list',             [\App\Http\Controllers\V1\Commerce\LoyaltyTransactionController::class, 'getLoyaltyTransactionList']);
    Route::get('v1/commerce/loyalty-transaction/status/count',     [\App\Http\Controllers\V1\Commerce\LoyaltyTransactionController::class, 'getLoyaltyTransactionStatusCount']);
    Route::get('v1/commerce/loyalty-transaction/filter',           [\App\Http\Controllers\V1\Commerce\LoyaltyTransactionController::class, 'getLoyaltyTransactionFilter']);
    Route::get('v1/commerce/loyalty-transaction/{_id}/detail',     [\App\Http\Controllers\V1\Commerce\LoyaltyTransactionController::class, 'getLoyaltyTransactionDetail']);
    Route::post('v1/commerce/loyalty-transaction/create',          [\App\Http\Controllers\V1\Commerce\LoyaltyTransactionController::class, 'createLoyaltyTransaction']);
    Route::post('v1/commerce/loyalty-transaction/{_id}/reverse',   [\App\Http\Controllers\V1\Commerce\LoyaltyTransactionController::class, 'reverseLoyaltyTransaction']);

    ## ActivityLog (read-only)
    Route::get('v1/commerce/activity-log/list',           [\App\Http\Controllers\V1\Commerce\ActivityLogController::class, 'getActivityLogList']);
    Route::get('v1/commerce/activity-log/filter',         [\App\Http\Controllers\V1\Commerce\ActivityLogController::class, 'getActivityLogFilter']);
    Route::get('v1/commerce/activity-log/{_id}/detail',   [\App\Http\Controllers\V1\Commerce\ActivityLogController::class, 'getActivityLogDetail']);

    ## NotificationTemplate
    Route::get('v1/commerce/notification-template/list',                 [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'getNotificationTemplateList']);
    Route::get('v1/commerce/notification-template/filter',               [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'getNotificationTemplateFilter']);
    Route::get('v1/commerce/notification-template/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'getNotificationTemplateDetail']);
    Route::post('v1/commerce/notification-template/create',              [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'createNotificationTemplate']);
    Route::post('v1/commerce/notification-template/{_id}/update',        [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'updateNotificationTemplate']);
    Route::post('v1/commerce/notification-template/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'changeNotificationTemplateStatus']);
    Route::post('v1/commerce/notification-template/{_id}/test-send',     [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'testSendNotificationTemplate']);
    Route::post('v1/commerce/notification-template/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\NotificationTemplateController::class, 'deleteNotificationTemplate']);

    ## NotificationLog (read-mostly)
    Route::get('v1/commerce/notification-log/list',               [\App\Http\Controllers\V1\Commerce\NotificationLogController::class, 'getNotificationLogList']);
    Route::get('v1/commerce/notification-log/status/count',       [\App\Http\Controllers\V1\Commerce\NotificationLogController::class, 'getNotificationLogStatusCount']);
    Route::get('v1/commerce/notification-log/filter',             [\App\Http\Controllers\V1\Commerce\NotificationLogController::class, 'getNotificationLogFilter']);
    Route::get('v1/commerce/notification-log/{_id}/detail',       [\App\Http\Controllers\V1\Commerce\NotificationLogController::class, 'getNotificationLogDetail']);
    Route::post('v1/commerce/notification-log/{_id}/resend',      [\App\Http\Controllers\V1\Commerce\NotificationLogController::class, 'resendNotificationLog']);

    ## Menu
    Route::get('v1/commerce/menu/list',                   [\App\Http\Controllers\V1\Commerce\MenuController::class, 'getMenuList']);
    Route::get('v1/commerce/menu/{_id}/detail',           [\App\Http\Controllers\V1\Commerce\MenuController::class, 'getMenuDetail']);
    Route::post('v1/commerce/menu/create',                [\App\Http\Controllers\V1\Commerce\MenuController::class, 'createMenu']);
    Route::post('v1/commerce/menu/{_id}/update',          [\App\Http\Controllers\V1\Commerce\MenuController::class, 'updateMenu']);
    Route::post('v1/commerce/menu/{_id}/delete',          [\App\Http\Controllers\V1\Commerce\MenuController::class, 'deleteMenu']);

    ## Ecard Template
    Route::get('v1/commerce/ecard/template/list',            [\App\Http\Controllers\V1\Commerce\EcardTemplateController::class, 'getEcardTemplateList']);
    Route::get('v1/commerce/ecard/template/filter',          [\App\Http\Controllers\V1\Commerce\EcardTemplateController::class, 'getEcardTemplateFilter']);
    Route::get('v1/commerce/ecard/template/{_id}/detail',    [\App\Http\Controllers\V1\Commerce\EcardTemplateController::class, 'getEcardTemplateDetail']);
    Route::post('v1/commerce/ecard/template/create',         [\App\Http\Controllers\V1\Commerce\EcardTemplateController::class, 'createEcardTemplate']);
    Route::post('v1/commerce/ecard/template/{_id}/update',   [\App\Http\Controllers\V1\Commerce\EcardTemplateController::class, 'updateEcardTemplate']);
    Route::post('v1/commerce/ecard/template/{_id}/delete',   [\App\Http\Controllers\V1\Commerce\EcardTemplateController::class, 'deleteEcardTemplate']);

    ## Ecard Category
    Route::get('v1/commerce/ecard/category/list',            [\App\Http\Controllers\V1\Commerce\EcardCategoryController::class, 'getEcardCategoryList']);
    Route::get('v1/commerce/ecard/category/{_id}/detail',    [\App\Http\Controllers\V1\Commerce\EcardCategoryController::class, 'getEcardCategoryDetail']);
    Route::post('v1/commerce/ecard/category/create',         [\App\Http\Controllers\V1\Commerce\EcardCategoryController::class, 'createEcardCategory']);
    Route::post('v1/commerce/ecard/category/{_id}/update',   [\App\Http\Controllers\V1\Commerce\EcardCategoryController::class, 'updateEcardCategory']);
    Route::post('v1/commerce/ecard/category/{_id}/delete',   [\App\Http\Controllers\V1\Commerce\EcardCategoryController::class, 'deleteEcardCategory']);

    ## Location (read-only)
    Route::get('v1/commerce/location/provinces',          [\App\Http\Controllers\V1\Commerce\LocationController::class, 'getProvinces']);
    Route::get('v1/commerce/location/districts',          [\App\Http\Controllers\V1\Commerce\LocationController::class, 'getDistricts']);
    Route::get('v1/commerce/location/wards',              [\App\Http\Controllers\V1\Commerce\LocationController::class, 'getWards']);

    ## PostAuthor
    Route::get('v1/commerce/post-author/list',                 [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'getPostAuthorList']);
    Route::get('v1/commerce/post-author/status/count',         [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'getPostAuthorStatusCount']);
    Route::get('v1/commerce/post-author/filter',               [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'getPostAuthorFilter']);
    Route::get('v1/commerce/post-author/{_id}/detail',         [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'getPostAuthorDetail']);
    Route::post('v1/commerce/post-author/create',              [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'createPostAuthor']);
    Route::post('v1/commerce/post-author/{_id}/update',        [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'updatePostAuthor']);
    Route::post('v1/commerce/post-author/{_id}/change-status', [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'changePostAuthorStatus']);
    Route::post('v1/commerce/post-author/{_id}/delete',        [\App\Http\Controllers\V1\Commerce\PostAuthorController::class, 'deletePostAuthor']);

    ## Admin user create (extends existing UserController list/update/block/unblock/delete)
    Route::post('v1/commerce/admin-user/create',          [\App\Http\Controllers\V1\User\UserController::class, 'createAdminUser']);

    ## Role filter (extends existing RoleController list/matrix/create/update/delete)
    Route::get('v1/role/filter',                          [\App\Http\Controllers\V1\Role\RoleController::class, 'getRoleFilter']);

    ## Inventory transfer + import (extend existing InventoryController list/adjust)
    Route::post('v1/commerce/inventory/transfer',         [\App\Http\Controllers\V1\Commerce\InventoryController::class, 'transferInventory']);
    Route::post('v1/commerce/inventory/import',           [\App\Http\Controllers\V1\Commerce\InventoryController::class, 'importInventory']);

    ## =========================================================================
    ## Email-marketing (8 sub-modules, scaffolded 2026-12-06)
    ## =========================================================================

    ## Email-marketing — Template
    Route::get('v1/commerce/email-marketing/template/list',            [\App\Http\Controllers\V1\Commerce\EmailMarketingTemplateController::class, 'getEmailMarketingTemplateList']);
    Route::get('v1/commerce/email-marketing/template/filter',          [\App\Http\Controllers\V1\Commerce\EmailMarketingTemplateController::class, 'getEmailMarketingTemplateFilter']);
    Route::get('v1/commerce/email-marketing/template/{_id}/detail',    [\App\Http\Controllers\V1\Commerce\EmailMarketingTemplateController::class, 'getEmailMarketingTemplateDetail']);
    Route::post('v1/commerce/email-marketing/template/create',         [\App\Http\Controllers\V1\Commerce\EmailMarketingTemplateController::class, 'createEmailMarketingTemplate']);
    Route::post('v1/commerce/email-marketing/template/{_id}/update',   [\App\Http\Controllers\V1\Commerce\EmailMarketingTemplateController::class, 'updateEmailMarketingTemplate']);
    Route::post('v1/commerce/email-marketing/template/{_id}/delete',   [\App\Http\Controllers\V1\Commerce\EmailMarketingTemplateController::class, 'deleteEmailMarketingTemplate']);

    ## Email-marketing — Campaign
    Route::get('v1/commerce/email-marketing/campaign/list',             [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'getEmailMarketingCampaignList']);
    Route::get('v1/commerce/email-marketing/campaign/status/count',     [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'getEmailMarketingCampaignStatusCount']);
    Route::get('v1/commerce/email-marketing/campaign/filter',           [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'getEmailMarketingCampaignFilter']);
    Route::get('v1/commerce/email-marketing/campaign/kpi',              [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'getEmailMarketingCampaignKpi']);
    Route::get('v1/commerce/email-marketing/campaign/{_id}/detail',     [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'getEmailMarketingCampaignDetail']);
    Route::get('v1/commerce/email-marketing/campaign/{_id}/report',     [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'getEmailMarketingCampaignReport']);
    Route::get('v1/commerce/email-marketing/campaign/{_id}/sends',      [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'getEmailMarketingCampaignSends']);
    Route::post('v1/commerce/email-marketing/campaign/create',          [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'createEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/preview',         [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'previewEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/update',    [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'updateEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/validate',  [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'validateEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/test-send', [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'testSendEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/send-now',  [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'sendEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/schedule',  [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'scheduleEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/unschedule',[\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'unscheduleEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/pause',     [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'pauseEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/resume',    [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'resumeEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/stop',      [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'stopEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/retry',     [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'retryEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/to-draft',  [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'toDraftEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/duplicate', [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'duplicateEmailMarketingCampaign']);
    Route::post('v1/commerce/email-marketing/campaign/{_id}/delete',    [\App\Http\Controllers\V1\Commerce\EmailMarketingCampaignController::class, 'deleteEmailMarketingCampaign']);

    ## Email-marketing — Audience
    Route::get('v1/commerce/email-marketing/audience/list',             [\App\Http\Controllers\V1\Commerce\EmailMarketingAudienceController::class, 'getEmailMarketingAudienceList']);
    Route::get('v1/commerce/email-marketing/audience/{_id}/detail',     [\App\Http\Controllers\V1\Commerce\EmailMarketingAudienceController::class, 'getEmailMarketingAudienceDetail']);
    Route::post('v1/commerce/email-marketing/audience/preview',         [\App\Http\Controllers\V1\Commerce\EmailMarketingAudienceController::class, 'previewEmailMarketingAudience']);
    Route::post('v1/commerce/email-marketing/audience/create',          [\App\Http\Controllers\V1\Commerce\EmailMarketingAudienceController::class, 'createEmailMarketingAudience']);
    Route::post('v1/commerce/email-marketing/audience/{_id}/update',    [\App\Http\Controllers\V1\Commerce\EmailMarketingAudienceController::class, 'updateEmailMarketingAudience']);
    Route::post('v1/commerce/email-marketing/audience/{_id}/delete',    [\App\Http\Controllers\V1\Commerce\EmailMarketingAudienceController::class, 'deleteEmailMarketingAudience']);

    ## Email-marketing — Unsubscribe
    Route::get('v1/commerce/email-marketing/unsubscribe/list',          [\App\Http\Controllers\V1\Commerce\EmailMarketingUnsubscribeController::class, 'getEmailMarketingUnsubscribeList']);
    Route::get('v1/commerce/email-marketing/unsubscribe/filter',        [\App\Http\Controllers\V1\Commerce\EmailMarketingUnsubscribeController::class, 'getEmailMarketingUnsubscribeFilter']);
    Route::get('v1/commerce/email-marketing/unsubscribe/summary',       [\App\Http\Controllers\V1\Commerce\EmailMarketingUnsubscribeController::class, 'getEmailMarketingUnsubscribeSummary']);
    Route::post('v1/commerce/email-marketing/unsubscribe/create',       [\App\Http\Controllers\V1\Commerce\EmailMarketingUnsubscribeController::class, 'createEmailMarketingUnsubscribe']);
    Route::post('v1/commerce/email-marketing/unsubscribe/restore',      [\App\Http\Controllers\V1\Commerce\EmailMarketingUnsubscribeController::class, 'restoreEmailMarketingUnsubscribe']);

    ## Email-marketing — Stats
    Route::get('v1/commerce/email-marketing/stats/overview',            [\App\Http\Controllers\V1\Commerce\EmailMarketingStatsController::class, 'getOverview']);
    Route::get('v1/commerce/email-marketing/stats/campaign/{_id}',      [\App\Http\Controllers\V1\Commerce\EmailMarketingStatsController::class, 'getCampaignStats']);

    ## Email-marketing — Setting (footer)
    Route::get('v1/commerce/email-marketing/setting/footer/detail',     [\App\Http\Controllers\V1\Commerce\EmailMarketingSettingController::class, 'getFooterDetail']);
    Route::post('v1/commerce/email-marketing/setting/footer/update',    [\App\Http\Controllers\V1\Commerce\EmailMarketingSettingController::class, 'updateFooter']);

    ## Email-marketing — Asset
    Route::get('v1/commerce/email-marketing/asset/list',                [\App\Http\Controllers\V1\Commerce\EmailMarketingAssetController::class, 'listAssets']);
    Route::post('v1/commerce/email-marketing/asset/upload',             [\App\Http\Controllers\V1\Commerce\EmailMarketingAssetController::class, 'uploadAsset']);
    Route::post('v1/commerce/email-marketing/asset/{_id}/delete',       [\App\Http\Controllers\V1\Commerce\EmailMarketingAssetController::class, 'deleteAsset']);

    ## Email-marketing — Import
    Route::post('v1/commerce/email-marketing/import/create',            [\App\Http\Controllers\V1\Commerce\EmailMarketingImportController::class, 'createEmailMarketingImport']);
    Route::post('v1/commerce/email-marketing/import/{_id}/update',      [\App\Http\Controllers\V1\Commerce\EmailMarketingImportController::class, 'updateEmailMarketingImport']);
    Route::get('v1/commerce/email-marketing/import/{_id}/rejected-csv', [\App\Http\Controllers\V1\Commerce\EmailMarketingImportController::class, 'getRejectedCsv']);
    Route::get('v1/commerce/email-marketing/import/template-xlsx',      [\App\Http\Controllers\V1\Commerce\EmailMarketingImportController::class, 'getTemplateXlsx']);
    Route::get('v1/commerce/email-marketing/import/template-csv',       [\App\Http\Controllers\V1\Commerce\EmailMarketingImportController::class, 'getTemplateCsv']);
});
