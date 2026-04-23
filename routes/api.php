<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    Route::get('orders/{order:order_number}', [OrderController::class, 'apiShow'])->name('orders.show');
    Route::post('payments/callback', [PaymentController::class, 'callback'])->name('payments.callback');
});
