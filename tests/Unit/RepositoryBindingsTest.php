<?php

use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;

test('repository contracts resolve to their implementations', function () {
    expect(app(ProductRepositoryInterface::class))->toBeInstanceOf(ProductRepository::class)
        ->and(app(OrderRepositoryInterface::class))->toBeInstanceOf(OrderRepository::class);
});
