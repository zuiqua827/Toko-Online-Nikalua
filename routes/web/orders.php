<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('checkout', [OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('checkout/success', [OrderController::class, 'success'])->name('checkout.success');
    Route::get('orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
});
