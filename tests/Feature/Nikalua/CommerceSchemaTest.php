<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('commerce tables are available after migrations', function () {
    expect(Schema::hasTable('categories'))->toBeTrue()
        ->and(Schema::hasTable('products'))->toBeTrue()
        ->and(Schema::hasTable('carts'))->toBeTrue()
        ->and(Schema::hasTable('cart_items'))->toBeTrue()
        ->and(Schema::hasTable('orders'))->toBeTrue()
        ->and(Schema::hasTable('order_items'))->toBeTrue()
        ->and(Schema::hasTable('payments'))->toBeTrue()
        ->and(Schema::hasTable('shipments'))->toBeTrue();
});

test('users table includes the admin access flag', function () {
    expect(Schema::hasColumn('users', 'is_admin'))->toBeTrue();
});
