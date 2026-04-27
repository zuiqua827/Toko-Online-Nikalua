<?php

use App\Http\Controllers\Admin\DashboardController   as AdminDashboard;
use App\Http\Controllers\Admin\OrderController       as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController     as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController     as AdminProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

/* ─── Public ─────────────────────────────────────────────── */
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/',       [ProductController::class, 'index'])->name('index');
    Route::get('/{slug}', [ProductController::class, 'show'])->name('show');
    Route::post('/{slug}/reviews', [ProductController::class, 'storeReview'])
        ->middleware('auth')->name('reviews.store');
});

// Backward-compatible storefront aliases
Route::get('/categories', [ProductController::class, 'index'])->name('categories.index');
Route::get('/categories/{category:slug}', function (\App\Models\Category $category) {
    return redirect()->route('products.index', ['category_id' => $category->id]);
})->name('categories.show');

/* ─── SEO ────────────────────────────────────────────────── */
Route::get('/sitemap.xml', function () {
    $products = \App\Models\Product::available()->select('slug', 'updated_at')->get();
    $categories = \App\Models\Category::select('slug', 'updated_at')->get();

    return response()->view('sitemap', compact('products', 'categories'))
        ->header('Content-Type', 'text/xml');
})->name('sitemap');

/* ─── Guest only ─────────────────────────────────────────── */
Route::middleware('guest')->group(function () {
    Route::get('/login',     [LoginController::class,    'showLoginForm'])->name('login');
    Route::post('/login',    [LoginController::class,    'login']);
    Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

/* ─── Auth user ──────────────────────────────────────────── */
Route::middleware('auth')->group(function () {

    // User Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Cart
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/',                [CartController::class, 'index'])->name('index');
        Route::post('/add',            [CartController::class, 'add'])->name('add');
        Route::patch('/{id}',          [CartController::class, 'update'])->name('update');
        Route::delete('/{id}',         [CartController::class, 'remove'])->name('remove');
        Route::delete('/',             [CartController::class, 'clear'])->name('clear');
        Route::post('/coupon/apply',   [CartController::class, 'applyCoupon'])->name('coupon.apply');
        Route::post('/coupon/remove',  [CartController::class, 'removeCoupon'])->name('coupon.remove');
    });

    Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.index');

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/',                    [OrderController::class, 'index'])->name('index');
        Route::get('/create',              [OrderController::class, 'create'])->name('create');
        Route::post('/',                   [OrderController::class, 'store'])->name('store');
        Route::get('/{id}',                [OrderController::class, 'show'])->name('show');
        Route::patch('/{id}/cancel',       [OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{id}/payment-proof', [OrderController::class, 'uploadPaymentProof'])->name('payment.proof');
        Route::get('/{id}/track',          [ShipmentController::class, 'track'])->name('track');
    });

    // Payments
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/{payment}',           [PaymentController::class, 'show'])->name('show');
        Route::post('/{orderId}/snap-token',[PaymentController::class, 'snapToken'])->name('snap-token');
    });
});

/* ─── Payment Gateway Webhooks (no auth) ───────────────── */
Route::prefix('midtrans')->name('midtrans.')->group(function () {
    Route::post('/notification', [PaymentController::class, 'midtransNotification'])->name('notification');
    Route::get('/finish',        [PaymentController::class, 'midtransFinish'])->name('finish');
    Route::get('/unfinish',      [PaymentController::class, 'midtransError'])->name('unfinish');
    Route::get('/error',         [PaymentController::class, 'midtransError'])->name('error');
});

/* ─── Admin ──────────────────────────────────────────────── */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Products — resource + extra restore route
    Route::resource('products', AdminProductController::class);
    Route::patch('/products/{id}/restore', [AdminProductController::class, 'restore'])
        ->name('products.restore');

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/',               [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{id}',           [AdminOrderController::class, 'show'])->name('show');
        Route::patch('/{id}/status',  [AdminOrderController::class, 'updateStatus'])->name('status');
        Route::post('/{id}/shipment', [AdminOrderController::class, 'addShipment'])->name('shipment');
    });

    // Payments
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/',               [AdminPaymentController::class, 'index'])->name('index');
        Route::patch('/{id}/verify',  [AdminPaymentController::class, 'verify'])->name('verify');
        Route::patch('/{id}/reject',  [AdminPaymentController::class, 'reject'])->name('reject');
    });
});
