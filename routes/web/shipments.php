<?php

use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->get('shipments/{shipment}', [ShipmentController::class, 'show'])
    ->name('shipments.show');
