<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createAccountWorkspaceData(): array
{
    $user = User::factory()->create();

    $category = Category::create([
        'name' => 'Kopi',
        'slug' => 'kopi',
        'description' => 'Kategori kopi.',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Nikalua Latte',
        'slug' => 'nikalua-latte',
        'description' => 'Signature latte untuk smoke test halaman akun.',
        'price' => 30000,
        'stock' => 8,
        'is_available' => true,
    ]);

    $order = Order::create([
        'user_id' => $user->id,
        'status' => Order::STATUS_SHIPPED,
        'total_amount' => 30000,
        'discount_amount' => 0,
        'shipping_name' => $user->name,
        'shipping_phone' => '08123456789',
        'shipping_address' => 'Jalan Uji Tampilan No. 7',
        'shipping_method' => Shipment::METHOD_INTERNAL,
        'shipping_cost' => 12000,
        'notes' => 'Tanpa gula tambahan',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => $product->name,
        'quantity' => 2,
        'price' => $product->price,
        'subtotal' => $product->price * 2,
    ]);

    $payment = Payment::create([
        'order_id' => $order->id,
        'method' => Payment::METHOD_TRANSFER,
        'status' => Payment::STATUS_PENDING,
        'amount' => 42000,
    ]);

    Shipment::create([
        'order_id' => $order->id,
        'method' => Shipment::METHOD_INTERNAL,
        'courier' => 'Nikalua Delivery',
        'tracking_number' => 'NKL-TRACK-001',
        'shipping_cost' => 12000,
        'distance_km' => 2.4,
        'estimated_time' => '30 menit',
        'status' => Shipment::STATUS_ON_DELIVERY,
        'shipped_at' => now()->subHour(),
        'estimated_arrival' => now()->addDay(),
    ]);

    $cartSession = [
        $product->id => [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => (int) $product->price,
            'quantity' => 2,
            'image' => null,
        ],
    ];

    return compact('user', 'category', 'product', 'order', 'payment', 'cartSession');
}

it('renders key authenticated commerce pages without layout-breaking errors', function () {
    $data = createAccountWorkspaceData();

    $this->actingAs($data['user']);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Pesanan Terbaru');

    $this->withSession(['cart' => $data['cartSession']])
        ->get(route('cart.index'))
        ->assertOk()
        ->assertSee('Keranjang Belanja');

    $this->withSession(['cart' => $data['cartSession']])
        ->get(route('orders.create'))
        ->assertOk()
        ->assertSee('Ringkasan Pesanan');

    $this->get(route('orders.index'))
        ->assertOk()
        ->assertSee($data['order']->order_number);

    $this->get(route('orders.show', $data['order']->id))
        ->assertOk()
        ->assertSee($data['order']->order_number);

    $this->get(route('orders.track', $data['order']->id))
        ->assertOk()
        ->assertSee('Lacak Pengiriman');

    $this->get(route('payments.show', $data['payment']))
        ->assertOk()
        ->assertSee('Detail Pembayaran');
});
