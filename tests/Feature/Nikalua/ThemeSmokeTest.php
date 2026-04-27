<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createAdminWorkspaceData(): array
{
    $admin = User::factory()->admin()->create();

    $category = Category::create([
        'name' => 'Kopi',
        'slug' => 'kopi',
        'description' => 'Kategori kopi.',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Caramel Cappuccino',
        'slug' => 'caramel-cappuccino',
        'description' => 'Signature coffee untuk smoke test.',
        'price' => 32000,
        'stock' => 9,
        'is_available' => true,
        'is_best_seller' => true,
        'is_new' => true,
    ]);

    $customer = User::factory()->create();

    $order = Order::create([
        'user_id' => $customer->id,
        'status' => Order::STATUS_PENDING,
        'total_amount' => 32000,
        'discount_amount' => 0,
        'shipping_name' => 'Test Customer',
        'shipping_phone' => '08123456789',
        'shipping_address' => 'Jalan Test No. 123',
        'shipping_method' => 'internal',
        'shipping_cost' => 5000,
        'notes' => 'Antar sebelum sore',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => $product->name,
        'quantity' => 1,
        'price' => $product->price,
        'subtotal' => $product->price,
    ]);

    $payment = Payment::create([
        'order_id' => $order->id,
        'method' => Payment::METHOD_TRANSFER,
        'status' => Payment::STATUS_PENDING,
        'amount' => 37000,
    ]);

    return compact('admin', 'category', 'product', 'order', 'payment');
}

it('renders the redesigned storefront landing page', function () {
    Category::create([
        'name' => 'Kopi',
        'slug' => 'kopi',
        'description' => 'Kategori kopi.',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    Product::factory()->create([
        'name' => 'Brown Sugar Latte',
        'slug' => 'brown-sugar-latte',
        'price' => 28000,
        'stock' => 12,
        'is_available' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Where Every Cup Tells a Story')
        ->assertSee('Pilihan Menu Unggulan');
});

it('renders the redesigned admin pages without errors', function () {
    $data = createAdminWorkspaceData();

    $this->actingAs($data['admin']);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Choose Category');

    $this->get(route('admin.products.index'))
        ->assertOk()
        ->assertSee($data['product']->name);

    $this->get(route('admin.products.create'))
        ->assertOk()
        ->assertSee('Form Produk Baru');

    $this->get(route('admin.products.edit', $data['product']->id))
        ->assertOk()
        ->assertSee('Form Edit Produk');

    $this->get(route('admin.products.show', $data['product']->id))
        ->assertOk()
        ->assertSee($data['product']->name);

    $this->get(route('admin.orders.index'))
        ->assertOk()
        ->assertSee($data['order']->order_number);

    $this->get(route('admin.orders.show', $data['order']->id))
        ->assertOk()
        ->assertSee($data['order']->order_number);

    $this->get(route('admin.payments.index'))
        ->assertOk()
        ->assertSee($data['order']->order_number);
});
