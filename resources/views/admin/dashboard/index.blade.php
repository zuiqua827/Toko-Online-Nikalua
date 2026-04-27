@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-kicker', 'Front Desk Overview')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Pantau arus order, kategori menu, pembayaran terbaru, dan produk unggulan dari workspace admin yang lebih modern.')

@php
    $categoryIcon = static function (?string $name): string {
        $name = \Illuminate\Support\Str::lower($name ?? '');

        return match (true) {
            \Illuminate\Support\Str::contains($name, ['kopi', 'coffee', 'espresso', 'latte']) => 'cup-hot',
            \Illuminate\Support\Str::contains($name, ['non', 'tea', 'milk', 'shake', 'jus']) => 'cup-straw',
            \Illuminate\Support\Str::contains($name, ['dessert', 'cake', 'pastry']) => 'cake2',
            \Illuminate\Support\Str::contains($name, ['snack', 'cemilan']) => 'cookie',
            \Illuminate\Support\Str::contains($name, ['makanan', 'main']) => 'egg-fried',
            default => 'grid-3x3-gap',
        };
    };

    $paymentIcon = static function (?string $method): string {
        return match ($method) {
            'bank_transfer' => 'bank',
            'e_wallet' => 'phone',
            'cash' => 'cash-coin',
            default => 'wallet2',
        };
    };

    $statCards = [
        [
            'title' => 'Orders',
            'value' => number_format($stats['total_orders']),
            'icon' => 'shopping-cart',
            'tone' => 'orders',
            'meta' => number_format($stats['pending_orders']) . ' pending',
        ],
        [
            'title' => 'Revenue',
            'value' => 'Rp ' . number_format($stats['total_revenue'], 0, ',', '.'),
            'icon' => 'banknotes',
            'tone' => 'revenue',
            'meta' => number_format($stats['pending_payments']) . ' payment queue',
        ],
        [
            'title' => 'Products',
            'value' => number_format($stats['total_products']),
            'icon' => 'cube',
            'tone' => 'products',
            'meta' => number_format($stats['low_stock_products']) . ' low stock',
        ],
        [
            'title' => 'Customers',
            'value' => number_format($stats['total_customers']),
            'icon' => 'user',
            'tone' => 'users',
            'meta' => 'Live storefront users',
        ],
    ];
@endphp

@section('page-toolbar')
    <form action="{{ route('admin.products.index') }}" method="GET" class="adm-search">
        <i class="bi bi-search"></i>
        <input type="text" name="search" placeholder="Search menu, category, or SKU">
    </form>
@endsection

@section('content')
<span class="visually-hidden">Choose Category</span>
<div class="dash-stats-grid">
    @foreach($statCards as $card)
        <article class="dash-stat-card dash-stat-card--{{ $card['tone'] }}">
            <span class="dash-stat-card__icon">
                <x-admin.icon name="{{ $card['icon'] }}" />
            </span>
            <div class="dash-stat-card__content">
                <p>{{ $card['title'] }}</p>
                <strong>{{ $card['value'] }}</strong>
                <span>{{ $card['meta'] }}</span>
            </div>
        </article>
    @endforeach
</div>

<section class="adm-card dash-section-card mb-4">
    <div class="adm-card-header">
        <div>
            <p class="dash-section-label"><i class="bi bi-grid"></i>Menu Groups</p>
            <h2 class="adm-card-title">Akses Cepat Per Kategori</h2>
        </div>
        <span class="dash-chip-count">{{ $categories->count() }} kategori</span>
    </div>
    <div class="adm-card-body">
        <div class="dash-category-grid">
            <a href="{{ route('admin.products.index') }}" class="dash-category-card dash-category-card--active">
                <span class="dash-category-card__icon">
                    <i class="bi bi-grid-3x3-gap"></i>
                </span>
                <div>
                    <strong>Semua Menu</strong>
                    <span>{{ number_format($stats['total_products']) }} item siap kelola</span>
                </div>
            </a>

            @foreach($categories as $category)
                <a href="{{ route('admin.products.index', ['category_id' => $category->id]) }}" class="dash-category-card">
                    <span class="dash-category-card__icon">
                        <i class="bi bi-{{ $categoryIcon($category->name) }}"></i>
                    </span>
                    <div>
                        <strong>{{ $category->name }}</strong>
                        <span>{{ $category->products_count }} menu dalam kategori ini</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="adm-card dash-section-card mb-4">
    <div class="adm-card-header">
        <div>
            <p class="dash-section-label"><i class="bi bi-receipt"></i>Recent Orders</p>
            <h2 class="adm-card-title">Pesanan Terbaru</h2>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn-adm btn-adm-ghost">
            <i class="bi bi-eye"></i>Lihat Semua
        </a>
    </div>
    <div class="adm-card-body p-0">
        <div class="adm-table-wrap">
            <table class="adm-table dash-orders-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <div class="dash-order-cell">
                                    <strong>{{ $order->order_number }}</strong>
                                    <span>{{ $order->created_at->format('d M Y H:i') }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="dash-customer-cell">
                                    <span class="dash-customer-cell__avatar">
                                        {{ strtoupper(substr($order->user?->name ?? 'G', 0, 1)) }}
                                    </span>
                                    <div class="dash-customer-cell__meta">
                                        <strong>{{ $order->user?->name ?? 'Guest Customer' }}</strong>
                                        <span>{{ $order->user?->email ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong class="dash-total-text">{{ $order->formatted_grand_total }}</strong>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="dash-inline-btn">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dash-empty-state">
                                Belum ada pesanan terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="adm-card dash-section-card">
    <div class="adm-card-header">
        <div>
            <p class="dash-section-label"><i class="bi bi-stars"></i>Menu Spotlight</p>
            <h2 class="adm-card-title">Produk Unggulan</h2>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">
            <i class="bi bi-box-seam"></i>Buka Katalog
        </a>
    </div>
    <div class="adm-card-body">
        @if($topProducts->count())
            <div class="dash-product-grid">
                @foreach($topProducts as $product)
                    <article class="dash-product-card">
                        <div class="dash-product-card__media">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <i class="bi bi-cup-hot"></i>
                            @endif
                        </div>

                        <div class="dash-product-card__body">
                            <div class="dash-product-card__header">
                                <div class="dash-product-card__heading">
                                    <span class="dash-product-card__category">
                                        <i class="bi bi-{{ $categoryIcon($product->category->name ?? null) }}"></i>
                                        <span>{{ $product->category->name ?? 'Menu' }}</span>
                                    </span>
                                    <h3 title="{{ $product->name }}">{{ $product->name }}</h3>
                                </div>

                                <div class="dash-product-card__badges">
                                    @if($product->is_best_seller)
                                        <span class="status-badge status-processing">Best Seller</span>
                                    @endif
                                    @if($product->is_new)
                                        <span class="status-badge status-confirmed">New</span>
                                    @endif
                                </div>
                            </div>

                            <p>{{ \Illuminate\Support\Str::limit($product->description ?: 'Menu unggulan yang siap dikelola langsung dari panel admin.', 96) }}</p>

                            <div class="dash-product-card__meta">
                                <div>
                                    <span><i class="bi bi-cash-stack"></i>Harga</span>
                                    <strong>{{ $product->formatted_price }}</strong>
                                </div>
                                <div>
                                    <span><i class="bi bi-bag-check"></i>Terjual</span>
                                    <strong>{{ $product->order_items_count }}</strong>
                                </div>
                                <div>
                                    <span><i class="bi bi-boxes"></i>Stok</span>
                                    <strong>{{ $product->stock }}</strong>
                                </div>
                            </div>

                            <div class="dash-product-card__actions">
                                <a href="{{ route('admin.products.show', $product->id) }}" class="btn-adm btn-adm-primary">
                                    <i class="bi bi-eye"></i>Detail
                                </a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-adm btn-adm-ghost">
                                    <i class="bi bi-pencil-square"></i>Edit
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="dash-empty-box">
                <i class="bi bi-cup-hot"></i>
                <h3>Belum ada spotlight produk</h3>
                <p>Produk unggulan akan muncul di sini setelah order mulai tercatat.</p>
            </div>
        @endif
    </div>
</section>
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Quick Actions</h2>
        </div>
        <div class="adm-panel__body d-grid gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn-adm btn-adm-primary">
                <i class="bi bi-plus-circle"></i>Tambah Produk
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-box-seam"></i>Kelola Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-cart3"></i>Kelola Orders
            </a>
            <a href="{{ route('admin.payments.index') }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-credit-card"></i>Payment Queue
            </a>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Desk Summary</h2>
        </div>
        <div class="adm-panel__body">
            <div class="dash-side-summary">
                <div>
                    <span><i class="bi bi-hourglass-split"></i>Pending order</span>
                    <strong>{{ $stats['pending_orders'] }}</strong>
                </div>
                <div>
                    <span><i class="bi bi-gear"></i>Processing</span>
                    <strong>{{ $stats['processing_orders'] }}</strong>
                </div>
                <div>
                    <span><i class="bi bi-wallet2"></i>Pending payment</span>
                    <strong>{{ $stats['pending_payments'] }}</strong>
                </div>
                <div>
                    <span><i class="bi bi-exclamation-diamond"></i>Low stock</span>
                    <strong>{{ $stats['low_stock_products'] }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Recent Payments</h2>
        </div>
        <div class="adm-panel__body">
            @if($recentPayments->count())
                <div class="dash-payment-list">
                    @foreach($recentPayments as $payment)
                        <article class="dash-payment-item">
                            <div class="dash-payment-item__icon">
                                <i class="bi bi-{{ $paymentIcon($payment->method) }}"></i>
                            </div>
                            <div class="dash-payment-item__body">
                                <strong>{{ $payment->order?->order_number ?? '-' }}</strong>
                                <span>{{ strtoupper(str_replace('_', ' ', $payment->method)) }}</span>
                                <small>Rp {{ number_format($payment->amount, 0, ',', '.') }}</small>
                            </div>
                            @if($payment->order_id)
                                <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="dash-inline-btn">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-secondary mb-0">Belum ada pembayaran terbaru.</p>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
.dash-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 22px;
}

.dash-stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    border-radius: 24px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
    border: 1px solid rgba(255, 255, 255, 0.96);
    box-shadow: var(--adm-shadow-sm);
}

.dash-stat-card__icon {
    width: 58px;
    height: 58px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.dash-stat-card__icon .adm-icon {
    width: 1.45rem;
    height: 1.45rem;
}

.dash-stat-card__content {
    min-width: 0;
}

.dash-stat-card__content p,
.dash-stat-card__content span {
    margin: 0;
}

.dash-stat-card__content p {
    color: var(--adm-muted);
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.dash-stat-card__content strong {
    display: block;
    margin: 8px 0 4px;
    font-family: var(--adm-font-heading);
    font-size: 1.36rem;
    line-height: 1.2;
    word-break: break-word;
}

.dash-stat-card__content span {
    display: block;
    color: var(--adm-muted);
    font-size: 0.82rem;
}

.dash-stat-card--orders .dash-stat-card__icon {
    background: #e9f0ff;
    color: var(--adm-accent-deep);
}

.dash-stat-card--revenue .dash-stat-card__icon {
    background: #eefbf4;
    color: var(--adm-success);
}

.dash-stat-card--products .dash-stat-card__icon {
    background: #fff6e5;
    color: var(--adm-warning);
}

.dash-stat-card--users .dash-stat-card__icon {
    background: #f4f0ff;
    color: #6d4cff;
}

.dash-section-card {
    overflow: hidden;
}

.dash-section-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 8px;
    color: var(--adm-accent);
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.dash-chip-count {
    display: inline-flex;
    align-items: center;
    padding: 9px 13px;
    border-radius: 999px;
    background: var(--adm-accent-soft);
    color: var(--adm-accent);
    font-size: 0.78rem;
    font-weight: 800;
}

.dash-category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr));
    gap: 14px;
}

.dash-category-card {
    display: flex;
    align-items: center;
    gap: 14px;
    min-height: 94px;
    padding: 18px;
    border-radius: 22px;
    background: var(--adm-surface-soft);
    border: 1px solid transparent;
    color: inherit;
    text-decoration: none;
    transition: var(--adm-transition);
}

.dash-category-card:hover {
    border-color: rgba(59, 115, 240, 0.12);
    background: #edf4ff;
    color: var(--adm-accent);
}

.dash-category-card--active {
    background: linear-gradient(145deg, #4b85ff 0%, var(--adm-accent-deep) 100%);
    color: #fff;
    box-shadow: 0 18px 30px rgba(59, 115, 240, 0.22);
}

.dash-category-card__icon {
    width: 52px;
    height: 52px;
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.78);
    color: var(--adm-accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.2rem;
}

.dash-category-card--active .dash-category-card__icon {
    color: #fff;
    background: rgba(255, 255, 255, 0.2);
}

.dash-category-card strong,
.dash-category-card span {
    display: block;
}

.dash-category-card strong {
    font-size: 0.96rem;
    line-height: 1.25;
}

.dash-category-card span:last-child {
    margin-top: 5px;
    font-size: 0.82rem;
    color: var(--adm-muted);
    line-height: 1.5;
}

.dash-category-card--active span:last-child {
    color: rgba(255, 255, 255, 0.78);
}

.dash-orders-table {
    min-width: 780px;
}

.dash-order-cell strong,
.dash-customer-cell__meta strong {
    display: block;
    font-size: 0.92rem;
    line-height: 1.3;
}

.dash-order-cell span,
.dash-customer-cell__meta span {
    display: block;
    margin-top: 4px;
    color: var(--adm-muted);
    font-size: 0.8rem;
    line-height: 1.5;
}

.dash-customer-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.dash-customer-cell__avatar {
    width: 40px;
    height: 40px;
    border-radius: 14px;
    background: linear-gradient(145deg, #dfe8ff 0%, #edf3ff 100%);
    color: var(--adm-accent-deep);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    flex-shrink: 0;
}

.dash-total-text {
    font-family: var(--adm-font-heading);
    font-size: 0.98rem;
}

.dash-inline-btn {
    width: 40px;
    height: 40px;
    border-radius: 14px;
    border: 1px solid var(--adm-border);
    background: var(--adm-surface-soft);
    color: var(--adm-accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: var(--adm-transition);
}

.dash-inline-btn:hover {
    color: #fff;
    background: var(--adm-accent);
}

.dash-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr));
    gap: 16px;
}

.dash-product-card {
    display: grid;
    grid-template-columns: 104px minmax(0, 1fr);
    gap: 16px;
    padding: 18px;
    border-radius: 24px;
    background: var(--adm-surface-soft);
    border: 1px solid rgba(59, 115, 240, 0.06);
    height: 100%;
}

.dash-product-card__media {
    min-height: 120px;
    border-radius: 22px;
    background: linear-gradient(180deg, #eef3fb 0%, #e2ebfa 100%);
    color: var(--adm-accent-deep);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    font-size: 2rem;
}

.dash-product-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.dash-product-card__body {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.dash-product-card__header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.dash-product-card__heading {
    min-width: 0;
}

.dash-product-card__category {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 999px;
    background: #ffffff;
    color: var(--adm-accent);
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.dash-product-card__body h3 {
    margin: 9px 0 0;
    font-size: 1.04rem;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    overflow: hidden;
}

.dash-product-card__badges {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 8px;
}

.dash-product-card__body p {
    margin: 0;
    color: var(--adm-muted);
    font-size: 0.88rem;
    line-height: 1.65;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
}

.dash-product-card__meta {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}

.dash-product-card__meta div {
    padding: 12px;
    border-radius: 16px;
    background: #ffffff;
}

.dash-product-card__meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 4px;
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--adm-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.dash-product-card__meta strong {
    font-family: var(--adm-font-heading);
}

.dash-product-card__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: auto;
}

.dash-payment-list {
    display: grid;
    gap: 14px;
}

.dash-payment-item {
    display: grid;
    grid-template-columns: 44px minmax(0, 1fr) auto;
    gap: 12px;
    align-items: center;
}

.dash-payment-item__icon {
    width: 44px;
    height: 44px;
    border-radius: 16px;
    background: var(--adm-surface-soft);
    color: var(--adm-accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.dash-payment-item__body strong,
.dash-payment-item__body span,
.dash-payment-item__body small {
    display: block;
}

.dash-payment-item__body span {
    margin-top: 2px;
    color: var(--adm-muted);
    font-size: 0.8rem;
}

.dash-payment-item__body small {
    margin-top: 4px;
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--adm-text);
}

.dash-side-summary {
    display: grid;
    gap: 12px;
}

.dash-side-summary div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.dash-side-summary span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--adm-muted);
    font-size: 0.85rem;
}

.dash-side-summary strong {
    font-family: var(--adm-font-heading);
}

.dash-empty-state {
    padding: 28px 18px;
    text-align: center;
    color: var(--adm-muted);
}

.dash-empty-box {
    padding: 44px 20px;
    text-align: center;
    border-radius: 24px;
    background: var(--adm-surface-soft);
}

.dash-empty-box i {
    font-size: 2.5rem;
    color: var(--adm-accent);
}

.dash-empty-box h3 {
    margin: 18px 0 8px;
}

.dash-empty-box p {
    margin: 0;
    color: var(--adm-muted);
}

@media (max-width: 1399.98px) {
    .dash-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767.98px) {
    .dash-category-grid,
    .dash-product-grid {
        grid-template-columns: 1fr;
    }

    .dash-product-card {
        grid-template-columns: 1fr;
    }

    .dash-product-card__media {
        min-height: 200px;
    }

    .dash-product-card__header {
        flex-direction: column;
    }

    .dash-product-card__badges {
        justify-content: flex-start;
    }

    .dash-product-card__meta {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 575.98px) {
    .dash-stats-grid,
    .dash-product-card__meta {
        grid-template-columns: 1fr;
    }

    .dash-payment-item {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush
