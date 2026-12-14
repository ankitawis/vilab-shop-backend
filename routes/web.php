<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminShopDashboardController;
use App\Http\Controllers\Admin\ShopAdminController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::guard('admin')->check()
        ? redirect()->route('admin.dashboardPanel')
        : redirect()->route('admin.panelLogin');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return Auth::guard('admin')->check()
            ? redirect()->route('admin.dashboardPanel')
            : redirect()->route('admin.panelLogin');
    });

    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('panelLogin');
    Route::post('/login', [AdminAuthController::class, 'loginSubmit'])->name('panelLoginSubmit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('panelLogout');
    Route::post('/send-otp', [AdminAuthController::class, 'sendOtp'])->name('sendOTP');
    Route::post('/verify-otp', [AdminAuthController::class, 'verifyOtp'])->name('verifyOTP');
    Route::post('/update-password', [AdminAuthController::class, 'updatePassword'])->name('updatePassword');

    Route::middleware([AdminMiddleware::class])->group(function () {
        Route::get('/dashboard', [AdminShopDashboardController::class, 'index'])->name('dashboardPanel');

        // Product Kits
        Route::get('product-kits', [ShopAdminController::class, 'adminProductKits'])->name('productKitsPanel');
        Route::get('product-kits/create', [ShopAdminController::class, 'create'])->name('productKits.create');
        Route::post('product-kits/store', [ShopAdminController::class, 'adminAddProductKit'])->name('productKits.store');
        Route::post('product-kits/add', [ShopAdminController::class, 'adminAddProductKit'])->name('addProductKitPanel');
        Route::get('product-kits/edit/{id}', [ShopAdminController::class, 'edit'])->name('productKits.edit');
        Route::match(['PUT', 'POST'], 'product-kits/update/{id}', [ShopAdminController::class, 'adminUpdateProductKit'])->name('updateProductKitPanel');
        Route::get('product-kits/fetch/{id}', [ShopAdminController::class, 'adminFetchProductKit'])->name('fetchProductKitPanel');
        Route::delete('product-kits/delete/{id}', [ShopAdminController::class, 'destroy'])->name('productKits.destroy');
        Route::post('product-kits/status-update/{id}', [ShopAdminController::class, 'adminUpdateProductKitStatus'])->name('updateProductKitStatusPanel');
        Route::post('product-kits/remove-image/{id}', [ShopAdminController::class, 'removeProductKitImage'])->name('removeProductKitImage');

        // Product Kit FAQs
        Route::get('product-kits/faqs', [ShopAdminController::class, 'adminProductKitFaqs'])->name('productKitFaqsPanel');
        Route::get('product-kits/faqs/create', [ShopAdminController::class, 'createFaq'])->name('productKitFaqs.create');
        Route::post('product-kits/faqs/store', [ShopAdminController::class, 'adminAddProductKitFaq'])->name('productKitFaqs.store');
        Route::post('product-kits/faqs/add', [ShopAdminController::class, 'adminAddProductKitFaq'])->name('addProductKitFaqPanel');
        Route::get('product-kits/faqs/edit/{id}', [ShopAdminController::class, 'editFaq'])->name('productKitFaqs.edit');
        Route::get('product-kits/faqs/fetch/{id}', [ShopAdminController::class, 'adminFetchProductKitFaq'])->name('fetchProductKitFaqPanel');
        Route::match(['PUT', 'POST'], 'product-kits/faqs/update/{id}', [ShopAdminController::class, 'adminUpdateProductKitFaq'])->name('updateProductKitFaqPanel');
        Route::post('product-kits/faqs/status-update/{id}', [ShopAdminController::class, 'adminUpdateProductKitFaqStatus'])->name('updateProductKitFaqStatusPanel');
        Route::delete('product-kits/faqs/delete/{id}', [ShopAdminController::class, 'adminDeleteProductKitFaq'])->name('productKitFaqs.destroy');
        Route::post('product-kits/faqs/delete/{id}', [ShopAdminController::class, 'adminDeleteProductKitFaq'])->name('deleteProductKitFaqPanel');

        // Orders & Transactions
        Route::get('product-kits/orders-list', [ShopAdminController::class, 'adminProductKitOrdersList'])->name('productKitOrdersListPanel');
        Route::get('product-kits/orders-list/details/{id}', [ShopAdminController::class, 'adminProductKitOrdersListDetails'])->name('productKitOrdersListDetailsPanel');
        Route::get('product-kits/orders-list/export-csv', [ShopAdminController::class, 'exportOrdersCsv'])->name('exportProductKitOrdersCsvPanel');
        Route::get('product-kits/purchase-transactions', [ShopAdminController::class, 'adminProductKitPurchaseTransactions'])->name('productKitPurchaseTransactionsPanel');

        // Coupons
        Route::get('product-kits/coupons', [ShopAdminController::class, 'adminProductKitCoupons'])->name('productKitCouponsPanel');
        Route::get('product-kits/coupons/create', [ShopAdminController::class, 'createCoupon'])->name('productKitCoupons.create');
        Route::post('product-kits/coupons/store', [ShopAdminController::class, 'adminAddProductKitCoupon'])->name('productKitCoupons.store');
        Route::post('product-kits/coupons/add', [ShopAdminController::class, 'adminAddProductKitCoupon'])->name('addProductKitCouponPanel');
        Route::get('product-kits/coupons/edit/{id}', [ShopAdminController::class, 'editCoupon'])->name('productKitCoupons.edit');
        Route::get('product-kits/coupons/fetch/{id}', [ShopAdminController::class, 'adminFetchProductKitCoupon'])->name('fetchProductKitCouponPanel');
        Route::match(['PUT', 'POST'], 'product-kits/coupons/update/{id}', [ShopAdminController::class, 'adminUpdateProductKitCoupon'])->name('updateProductKitCouponPanel');
        Route::post('product-kits/coupons/status-update/{id}', [ShopAdminController::class, 'adminUpdateProductKitCouponStatus'])->name('updateProductKitCouponStatusPanel');
        Route::delete('product-kits/coupons/delete/{id}', [ShopAdminController::class, 'adminDeleteProductKitCoupon'])->name('productKitCoupons.destroy');
        Route::post('product-kits/coupons/delete/{id}', [ShopAdminController::class, 'adminDeleteProductKitCoupon'])->name('deleteProductKitCouponPanel');

        // Reviews & Enquiries
        Route::get('product-kits/reviews', [AdminShopDashboardController::class, 'reviews'])->name('productKitReviewsPanel');
        Route::post('product-kits/reviews/{id}/toggle', [AdminShopDashboardController::class, 'toggleReviewStatus'])->name('productKitReviews.toggle');
        Route::get('product-kits/enquiries', [AdminShopDashboardController::class, 'enquiries'])->name('productKitEnquiriesPanel');
        Route::post('product-kits/enquiries/{id}/answer', [AdminShopDashboardController::class, 'answerEnquiry'])->name('productKitEnquiries.answer');
    });
});
