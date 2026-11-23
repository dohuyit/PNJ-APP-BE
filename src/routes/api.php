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
    Route::get('v1/commerce/collection/{_id}/detail', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'getCollectionDetail']);
    Route::post('v1/commerce/collection/create', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'createCollection']);
    Route::post('v1/commerce/collection/{_id}/update', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'updateCollection']);
    Route::post('v1/commerce/collection/{_id}/delete', [\App\Http\Controllers\V1\Commerce\CollectionController::class, 'deleteCollection']);

    ## ProductLine
    Route::get('v1/commerce/product-line/list', [\App\Http\Controllers\V1\Commerce\ProductLineController::class, 'getProductLineList']);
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
});
