@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page-kicker', 'Order Desk')
@section('page-title', 'Manage Orders')
@section('page-subtitle', 'Pantau seluruh pesanan, ubah status proses, dan buka detail order dari panel yang lebih fokus ke operasional harian.')

@php
    $statusIcons = [
        'pending' => 'hourglass-split',
        'confirmed' => 'check2-circle',
        'processing' => 'gear',
        'shipped' => 'truck',
        'delivered' => 'bag-check',
        'cancelled' => 'x-circle',
    ];
@endphp

@section('page-toolbar')
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.payments.index') }}" class="btn-adm btn-adm-ghost">
            <i class="bi bi-wallet2"></i>Buka pembayaran
        </a>
    </div>
@endsection

@section('content')
<div class="adm-card mb-4">
    <div class="adm-card-body">
        <div class="adm-chip-row">
            <a href="{{ route('admin.orders.index') }}" class="adm-chip {{ !$status ? 'active' : '' }}">
                <i class="bi bi-collection"></i>Semua
            </a>
            @foreach($statuses as $value => $label)
                <a href="{{ route('admin.orders.index', ['status' => $value]) }}" class="adm-chip {{ $status === $value ? 'active' : '' }}">
                    <i class="bi bi-{{ $statusIcons[$value] ?? 'circle' }}"></i>{{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>

@if($orders->count())
    <div class="d-flex flex-column gap-4">
        @foreach($orders as $order)
            <article class="order-admin-card">
                <div class="order-admin-card__header">
                    <div>
                        <strong>{{ $order->order_number }}</strong>
                        <span>{{ $order->created_at->format('d M Y H:i') }} WIB</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
                        <span class="status-badge status-{{ $order->payment?->status ?? 'unpaid' }}">{{ $order->payment?->status ?? 'unpaid' }}</span>
                    </div>
                </div>

                <div class="order-admin-card__body">
                    <div class="order-admin-card__customer">
                        <div class="order-admin-card__avatar">{{ strtoupper(substr($order->user?->name ?? 'U', 0, 1)) }}</div>
                        <div>
                            <strong>{{ $order->user?->name ?? 'Pelanggan' }}</strong>
                            <span>{{ $order->user?->email ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="order-admin-card__items">
                        @foreach($order->items->take(3) as $item)
                            <div class="order-admin-card__item">
                                <div class="order-admin-card__thumb">
                                    @if($item->product?->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}">
                                    @else
                                        <i class="bi bi-cup-hot"></i>
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $item->product_name }}</strong>
                                    <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                        @if($order->items->count() > 3)
                            <div class="order-admin-card__more">+{{ $order->items->count() - 3 }} item lainnya</div>
                        @endif
                    </div>

                    <div class="order-admin-card__summary">
                        <div>
                            <span>Total</span>
                            <strong>{{ $order->formatted_grand_total }}</strong>
                        </div>
                        <div>
                            <span>Pengiriman</span>
                            <strong>{{ $order->shipping_method_label }}</strong>
                        </div>
                        <div>
                            <span>Status kirim</span>
                            <strong>{{ $order->shipment?->status_label ?? 'Belum dibuat' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="order-admin-card__footer">
                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="order-admin-card__status-form">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select">
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-adm btn-adm-primary">
                            <i class="bi bi-arrow-repeat"></i>Update Status
                        </button>
                    </form>

                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-adm btn-adm-ghost">
                        <i class="bi bi-eye"></i>Lihat Detail
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $orders->links('vendor.pagination.nikalua') }}
    </div>
@else
    <div class="adm-card">
        <div class="adm-card-body text-center py-5">
            <i class="bi bi-inboxes fs-1 text-secondary"></i>
            <h2 class="mt-3 mb-2">Belum ada pesanan</h2>
            <p class="text-secondary mb-0">Pesanan pelanggan akan muncul di sini setelah transaksi dibuat.</p>
        </div>
    </div>
@endif
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Status Summary</h2>
        </div>
        <div class="adm-panel__body">
            <div class="order-side-summary">
                @foreach($statuses as $value => $label)
                    <div>
                        <span>{{ $label }}</span>
                        <strong>{{ $orders->where('status', $value)->count() }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Need Attention</h2>
        </div>
        <div class="adm-panel__body d-grid gap-2">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-hourglass-split"></i>Order Pending
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-gear"></i>Order Diproses
            </a>
            <a href="{{ route('admin.payments.index') }}" class="btn-adm btn-adm-primary">
                <i class="bi bi-patch-check"></i>Payment Queue
            </a>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Catatan</h2>
        </div>
        <div class="adm-panel__body">
            <p class="text-secondary mb-0">Update status dari daftar ini tetap memakai service pesanan yang sama, jadi perubahan kita aman di sisi backend.</p>
        </div>
    </div>
@endsection

@push('styles')
<style>
.order-admin-card {
    border-radius: 26px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
    border: 1px solid rgba(255, 255, 255, 0.96);
    box-shadow: var(--adm-shadow-sm);
    overflow: hidden;
}

.order-admin-card__header,
.order-admin-card__footer {
    padding: 18px 22px;
    display: flex;
    justify-content: space-between;
    gap: 16px;
    align-items: center;
    flex-wrap: wrap;
}

.order-admin-card__header {
    border-bottom: 1px solid var(--adm-border);
    background: var(--adm-surface-soft);
}

.order-admin-card__header strong {
    display: block;
    margin-bottom: 4px;
    font-family: var(--adm-font-heading);
    font-size: 1.08rem;
}

.order-admin-card__header span {
    color: var(--adm-muted);
    font-size: 0.84rem;
}

.order-admin-card__body {
    padding: 22px;
    display: grid;
    grid-template-columns: 250px minmax(0, 1fr) 240px;
    gap: 18px;
    align-items: start;
}

.order-admin-card__customer {
    padding: 18px;
    border-radius: 22px;
    background: var(--adm-surface-soft);
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.order-admin-card__avatar {
    width: 56px;
    height: 56px;
    border-radius: 20px;
    background: linear-gradient(145deg, #4b85ff 0%, var(--adm-accent-deep) 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-family: var(--adm-font-heading);
    font-size: 1.08rem;
    font-weight: 800;
}

.order-admin-card__customer strong,
.order-admin-card__item strong {
    display: block;
    margin-bottom: 4px;
}

.order-admin-card__customer span,
.order-admin-card__item span {
    color: var(--adm-muted);
    font-size: 0.84rem;
    line-height: 1.5;
}

.order-admin-card__items {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.order-admin-card__item {
    display: flex;
    align-items: center;
    gap: 14px;
}

.order-admin-card__thumb {
    width: 58px;
    height: 58px;
    border-radius: 18px;
    background: linear-gradient(180deg, #eef3fb 0%, #e2ebfa 100%);
    color: var(--adm-accent-deep);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.order-admin-card__thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.order-admin-card__more {
    font-size: 0.84rem;
    color: var(--adm-muted);
    font-weight: 800;
}

.order-admin-card__summary {
    display: grid;
    gap: 12px;
}

.order-admin-card__summary div {
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.order-admin-card__summary span {
    display: block;
    margin-bottom: 4px;
    font-size: 0.74rem;
    font-weight: 800;
    color: var(--adm-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.order-admin-card__summary strong {
    font-family: var(--adm-font-heading);
}

.order-admin-card__footer {
    border-top: 1px solid var(--adm-border);
}

.order-admin-card__status-form {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    flex: 1;
}

.order-admin-card__status-form .form-select {
    max-width: 240px;
}

.order-side-summary {
    display: grid;
    gap: 12px;
}

.order-side-summary div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 15px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.order-side-summary span {
    color: var(--adm-muted);
}

.order-side-summary strong {
    font-family: var(--adm-font-heading);
}

@media (max-width: 1199.98px) {
    .order-admin-card__body {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    .order-admin-card__header,
    .order-admin-card__footer {
        padding: 16px 18px;
    }

    .order-admin-card__body {
        padding: 18px;
    }

    .order-admin-card__item {
        align-items: flex-start;
    }

    .order-admin-card__footer {
        flex-direction: column;
        align-items: stretch;
    }

    .order-admin-card__status-form {
        width: 100%;
        flex-direction: column;
    }

    .order-admin-card__status-form .form-select {
        max-width: none;
    }

    .order-admin-card__footer > .btn-adm,
    .order-admin-card__status-form .btn-adm {
        width: 100%;
    }
}
</style>
@endpush
