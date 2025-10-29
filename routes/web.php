<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\DetailController;
use App\Http\Controllers\Client\GetProductByCategoryController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GoogleController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('index');         //

Route::get('/danh-muc/{slug}', [GetProductByCategoryController::class, 'show'])->name('getProductByCategory.show');
Route::get('/login', [AuthController::class, 'login'])->name('login');


// mã giảm giá
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');


Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
   Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');         // Danh sách
        Route::get('/create', [CategoryController::class, 'create'])->name('create');         // form thêm mới
        Route::post('/', [CategoryController::class, 'store'])->name('store');        // Thêm mới
        Route::get('{category}/show', [CategoryController::class, 'show'])->name('show');        // Xem chi tiết
        Route::get('{category}/edit', [CategoryController::class, 'edit'])->name('edit');        // form cập nhật
        Route::put('{category}/update', [CategoryController::class, 'update'])->name('update');    // Cập nhật
        Route::delete('{category}/destroy', [CategoryController::class, 'destroy'])->name('destroy'); // Xoá
    });
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');         // Danh sách
        Route::get('/create', [ProductController::class, 'create'])->name('create');         // form thêm mới
        Route::post('/', [ProductController::class, 'store'])->name('store');        // Thêm mới
        Route::get('{product}/show', [ProductController::class, 'show'])->name('show');        // Xem chi tiết
        Route::get('{product}/edit', [ProductController::class, 'edit'])->name('edit');        // form cập nhật
        Route::put('{product}/update', [ProductController::class, 'update'])->name('update');    // Cập nhật
        Route::delete('{product}/destroy', [ProductController::class, 'destroy'])->name('destroy'); // Xoá
    });
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');         // Danh sách
        Route::get('{id}/edit', [OrderController::class, 'edit'])->name('edit');         // form cập nhật
        Route::put('{order}/update', [OrderController::class, 'update'])->name('update');    // Cập nhật
    });
       Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', [CouponController::class, 'index'])->name('index');         // Danh sách
        Route::get('/create', [CouponController::class, 'create'])->name('create');         // form thêm mới
        Route::post('/', [CouponController::class, 'store'])->name('store');        // Thêm mới
        Route::get('{coupon}/show', [CouponController::class, 'show'])->name('show');        // Xem chi tiết
        Route::get('{coupon}/edit', [CouponController::class, 'edit'])->name('edit');        // form cập nhật
        Route::put('{coupon}/update', [CouponController::class, 'update'])->name('update');    // Cập nhật
        Route::delete('{coupon}/destroy', [CouponController::class, 'destroy'])->name('destroy'); // Xoá
    });
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');         // Danh sách
        Route::get('/create', [UserController::class, 'create'])->name('create');         // form thêm mới
        Route::post('/', [UserController::class, 'store'])->name('store');        // Thêm mới
        Route::get('{user}/show', [UserController::class, 'show'])->name('show');        // Xem chi tiết
        Route::get('{user}/edit', [UserController::class, 'edit'])->name('edit');        // form cập nhật
        Route::put('{user}/update', [UserController::class, 'update'])->name('update');    // Cập nhật
        Route::delete('{user}/destroy', [UserController::class, 'destroy'])->name('destroy'); // Xoá
    });

    // routes/web.php

});

// Đăng nhập
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('FormLogin');
Route::post('/check-login', [AuthController::class, 'login'])->name('login');

// Đăng ký
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('FormRegister');
Route::post('/check-register', [AuthController::class, 'register'])->name('register');

// Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// google
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/callback/google', [GoogleController::class, 'handleGoogleCallback']);
// routes/web.php
Route::get('/forgot-password', [ForgotPasswordController::class, 'showFormEmail'])->name('password.email');
Route::post('/forgot-password-email', [ForgotPasswordController::class, 'sendEmail'])->name('password.check-email');


// Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('password.email');

Route::get('/check-otp', [ForgotPasswordController::class, 'showOtpForm'])->name('password.otp.form');
Route::post('/check-otp', [ForgotPasswordController::class, 'checkOtp'])->name('check.otp');
Route::get('/resend-otp', [ForgotPasswordController::class, 'resendOtp'])->name('resend.otp');

Route::get('/reset-password', [ForgotPasswordController::class, 'showReset'])->name('showReset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('check-reset');
// cart
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'view'])->name('cart.view'); // trả JSON, dùng để sync mini cart
Route::put('/cart/item/{itemId}/update', [CartController::class, 'updateItem'])->name('cart.item.update');
Route::delete('/cart/item/{itemId}/delet', [CartController::class, 'removeItem'])->name('cart.item.remove');
Route::get('/cart/summary', [CartController::class, 'summary'])->name('cart.summary');
// checkout
Route::get('/orders', [CheckoutController::class, 'listOrder'])->name('orders.index');
Route::get('/orders/{order}', [CheckoutController::class, 'show'])->name('orders.show');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// ✅ Thanh toán VNPay
Route::get('/vnpay/return', [CheckoutController::class, 'vnpayReturn'])->name('vnpay.return');

// ✅ Webhook Casso (gửi từ server Casso về)
Route::post('/casso/webhook', [CheckoutController::class, 'cassoWebhook'])->name('casso.webhook');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/{slug}', [DetailController::class, 'detail'])->name('detail');
Route::get('/api/check-payment-status/{order}', function (Order $order) {
    return response()->json(['paid' => $order->payment_status === 'paid']);
});
