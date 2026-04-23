<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('storefront routes are reachable', function () {
    $this->get(route('home'))->assertOk();
    $this->get(route('products.index'))->assertOk();
    $this->get(route('categories.index'))->assertOk();
});

test('protected commerce routes require authentication', function () {
    $this->get(route('cart.index'))->assertRedirect(route('login'));
    $this->get(route('checkout.index'))->assertRedirect(route('login'));
});

test('admins can access the admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();
});

test('non-admin users are blocked from the admin dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});
