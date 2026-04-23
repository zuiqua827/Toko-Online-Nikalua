<?php

use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('catalog seeders create baseline commerce data', function () {
    $this->seed([
        CategorySeeder::class,
        ProductSeeder::class,
    ]);

    $this->assertDatabaseCount('categories', 4);
    $this->assertDatabaseCount('products', 4);
});
