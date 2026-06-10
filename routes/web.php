<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\ReviewController;




// -------------------- FRONTEND (USER) --------------------

// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');

// Sản phẩm
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/test-error', function () {
    $x = 1 / 0; // ❌ lỗi chia 0
});

// Danh mục (frontend)
Route::get('/category/{id}', [CategoryController::class, 'show'])->name('frontend.category.show');
Route::post('/review/{id_sanpham}', [ReviewController::class, 'store'])->name('review.store');


// Giỏ hàng
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Đăng nhập / Đăng ký / Đăng xuất
Route::get('/login', [AuthController::class, 'showForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login')->with('success','Đăng xuất!');
})->name('logout');


// Quên mật khẩu (OTP)
Route::get('/forgot', [ForgotPasswordController::class, 'showForm'])->name('forgot');
Route::post('/forgot/send', [ForgotPasswordController::class, 'sendOtp'])->name('forgot.send');
Route::get('/forgot/verify', [ForgotPasswordController::class, 'showVerifyForm'])->name('forgot.verify.form');
Route::post('/forgot/verify', [ForgotPasswordController::class, 'verifyOtp'])->name('forgot.verify');
Route::get('/forgot/reset', [ForgotPasswordController::class, 'showResetForm'])->name('forgot.reset.form');
Route::post('/forgot/reset', [ForgotPasswordController::class, 'resetPassword'])->name('forgot.reset');

// Checkout + Orders (chỉ user đăng nhập)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/address', [CheckoutController::class, 'updateAddress'])->name('checkout.updateAddress');
    Route::post('/checkout/quantity', [CheckoutController::class, 'updateQuantity'])->name('checkout.updateQuantity');
    Route::post('/checkout/remove', [CheckoutController::class, 'removeItem'])->name('checkout.removeItem');
    Route::post('/checkout/promo', [CheckoutController::class, 'applyPromo'])->name('checkout.applyPromo');
    Route::post('/checkout/confirm', [CheckoutController::class, 'confirmOrder'])->name('checkout.confirmOrder');
    Route::get('/checkout/vnpay-return', [CheckoutController::class, 'vnpayReturn'])->name('checkout.vnpayReturn');

    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::post('/orders/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Tìm kiếm
Route::get('/search', [SearchController::class, 'index'])->name('search.index');


// -------------------- ADMIN --------------------
Route::prefix('admin')->middleware(['auth','admin'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('dashboard/data', [DashboardController::class, 'getData'])->name('admin.dashboard.data');

    Route::resource('category', AdminCategoryController::class)->names('admin.category');
    Route::resource('product', AdminProductController::class)->names('admin.product');
    Route::resource('order', AdminOrderController::class)->names('admin.order');
    Route::resource('customer', UserController::class)->names('admin.customer');

    Route::get('statistics', [StatisticsController::class, 'index'])->name('admin.statistics.index');
    Route::post(
        '/admin/customer/{id}/toggle-status',
        [UserController::class,'toggleStatus']
    )->name('admin.customer.toggle-status');
    Route::get(
        '/admin/order/{id}/print',
        [App\Http\Controllers\Admin\OrderController::class,'print']
    )->name('admin.order.print');
    Route::get('/review',[AdminReviewController::class,'index'])
    ->name('admin.review.index');

Route::post('/review/{id}/approve',[AdminReviewController::class,'approve'])
    ->name('admin.review.approve');

Route::delete('/review/{id}',[AdminReviewController::class,'destroy'])
    ->name('admin.review.destroy');
    Route::resource('coupon', CouponController::class)
    ->names('admin.coupon');
    Route::post(
        '/coupon/{id}/toggle-status',
        [CouponController::class,'toggleStatus']
    )->name('admin.coupon.toggle-status');
//     Route::get(
//     'statistics/customer-revenue',
//     [StatisticsController::class,'customerRevenue']
// )->name('admin.statistics.customer-revenue');



 Route::get(
        '/customer-revenue',
        [StatisticsController::class,'customerRevenue']
    )->name('admin.statistics.customer');

//     Route::get(
//         '/product-revenue',
//         [StatisticsController::class,'productRevenue']
//     )->name('admin.statistics.product');

//     Route::get(
//         '/revenue-month',
//         [StatisticsController::class,'revenueByMonth']
//     )->name('admin.statistics.month');

//     Route::get(
//         '/revenue-quarter',
//         [StatisticsController::class,'revenueByQuarter']
//     )->name('admin.statistics.quarter');

//     Route::get(
//         '/revenue-year',
//         [StatisticsController::class,'revenueByYear']
//     )->name('admin.statistics.year');
});
