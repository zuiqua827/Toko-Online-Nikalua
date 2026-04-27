@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-kicker', 'Order Details')
@section('page-title', $order->order_number)
@section('page-subtitle', 'Kelola status pesanan, verifikasi pembayaran, dan isi informasi pengiriman dari halaman detail ini.')

@section('page-toolbar')
    <a href="{{ route('admin.orders.index') }}" class="btn-adm btn-adm-ghost">
        <i class="bi bi-arrow-left"></i>Kembali ke daftar
    </a>
@endsection

@section('content')
<div class="adm-card mb-4">
    <div class="adm-card-header">
        <h2 class="adm-card-title">Informasi Pelanggan</h2>
        <span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
    </div>
    <div class="adm-card-body">
        <div class="order-detail-grid">
            <div class="order-detail-box">
                <span class="order-detail-box__label">Nama penerima</span>
                <strong>{{ $order->shipping_name }}</strong>
            </div>
            <div class="order-detail-box">
                <span class="order-detail-box__label">Telepon</span>
                <strong>{{ $order->shipping_phone }}</strong>
            </div>
            <div class="order-detail-box order-detail-box--wide">
                <span class="order-detail-box__label">Alamat pengiriman</span>
                <strong>{{ $order->shipping_address }}</strong>
            </div>
            <div class="order-detail-box">
                <span class="order-detail-box__label">Metode pengiriman</span>
                <strong>{{ $order->shipping_method_label }}</strong>
            </div>
            <div class="order-detail-box">
                <span class="order-detail-box__label">Dibuat</span>
                <strong>{{ $order->created_at->format('d M Y H:i') }} WIB</strong>
            </div>
            @if($order->notes)
                <div class="order-detail-box order-detail-box--wide">
                    <span class="order-detail-box__label">Catatan pelanggan</span>
                    <strong>{{ $order->notes }}</strong>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="adm-card mb-4">
    <div class="adm-card-header">
        <h2 class="adm-card-title">Item Pesanan</h2>
    </div>
    <div class="adm-card-body p-0">
        <div class="table-responsive">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="order-detail-item">
                                    <div class="order-detail-item__thumb">
                                        @if($item->product?->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}">
                                        @else
                                            <i class="bi bi-cup-hot"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $item->product_name }}</strong>
                                        <span>{{ $item->product?->category?->name ?? 'Menu' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h2 class="adm-card-title">Pembayaran</h2>
                @if($order->payment)
                    <span class="status-badge status-{{ $order->payment->status }}">{{ $order->payment->status }}</span>
                @endif
            </div>
            <div class="adm-card-body">
                @if($order->payment)
                    <div class="order-payment-meta">
                        <div>
                            <span>Metode</span>
                            <strong>{{ strtoupper(str_replace('_', ' ', $order->payment->method)) }}</strong>
                        </div>
                        <div>
                            <span>Nominal</span>
                            <strong>Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</strong>
                        </div>
                        <div>
                            <span>Paid at</span>
                            <strong>{{ $order->payment->paid_at?->format('d M Y H:i') ?? '-' }}</strong>
                        </div>
                    </div>

                    @if($order->payment->proof_image)
                        <a href="{{ asset('storage/' . $order->payment->proof_image) }}" target="_blank" class="order-proof">
                            <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti pembayaran">
                            <span>Lihat bukti penuh</span>
                        </a>
                    @else
                        <div class="order-proof order-proof--empty">
                            <i class="bi bi-image"></i>
                            <span>Belum ada bukti pembayaran yang diunggah.</span>
                        </div>
                    @endif

                    @if($order->payment->notes)
                        <div class="order-admin-note mt-3">
                            <strong>Catatan pembayaran</strong>
                            <p>{{ $order->payment->notes }}</p>
                        </div>
                    @endif
                @else
                    <p class="text-secondary mb-0">Order ini belum memiliki data pembayaran.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h2 class="adm-card-title">Pengiriman</h2>
                @if($order->shipment)
                    <span class="status-badge status-{{ $order->shipment->status === 'delivered' ? 'delivered' : ($order->shipment->status === 'on_delivery' ? 'shipped' : 'processing') }}">
                        {{ $order->shipment->status_label }}
                    </span>
                @endif
            </div>
            <div class="adm-card-body">
                @if($order->shipment)
                    <div class="order-payment-meta mb-4">
                        <div>
                            <span>Kurir</span>
                            <strong>{{ $order->shipment->courier ?: '-' }}</strong>
                        </div>
                        <div>
                            <span>Tracking</span>
                            <strong>{{ $order->shipment->tracking_number ?: '-' }}</strong>
                        </div>
                        <div>
                            <span>Estimasi tiba</span>
                            <strong>{{ $order->shipment->estimated_arrival?->format('d M Y') ?? '-' }}</strong>
                        </div>
                    </div>
                @endif

                @if(!in_array($order->status, ['cancelled', 'delivered']))
                    <form action="{{ route('admin.orders.shipment', $order->id) }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label for="courier" class="form-label">Kurir</label>
                            <input type="text" name="courier" id="courier" class="form-control" value="{{ old('courier', $order->shipment?->courier) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tracking_number" class="form-label">No. Resi</label>
                            <input type="text" name="tracking_number" id="tracking_number" class="form-control" value="{{ old('tracking_number', $order->shipment?->tracking_number) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="estimated_arrival" class="form-label">Estimasi Tiba</label>
                            <input type="date" name="estimated_arrival" id="estimated_arrival" class="form-control" value="{{ old('estimated_arrival', optional($order->shipment?->estimated_arrival)->format('Y-m-d')) }}" required>
                        </div>
                        @if($order->shipment?->method === \App\Models\Shipment::METHOD_INTERNAL)
                            <div class="col-md-6">
                                <label for="distance_km" class="form-label">Jarak (KM)</label>
                                <input type="number" step="0.1" name="distance_km" id="distance_km" class="form-control" value="{{ old('distance_km', $order->shipment?->distance_km) }}">
                            </div>
                        @endif
                        <div class="col-12">
                            <button type="submit" class="btn-adm btn-adm-primary">
                                <i class="bi bi-truck"></i>Simpan Pengiriman
                            </button>
                        </div>
                    </form>
                @else
                    <p class="text-secondary mb-0">Pesanan dengan status saat ini tidak memerlukan pembaruan pengiriman baru.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Ringkasan Tagihan</h2>
        </div>
        <div class="adm-panel__body">
            <div class="order-side-summary">
                <div><span>Subtotal</span><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></div>
                <div><span>Ongkir</span><strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong></div>
                <div class="order-side-summary__total"><span>Total</span><strong>{{ $order->formatted_grand_total }}</strong></div>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Update Status</h2>
        </div>
        <div class="adm-panel__body">
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="d-grid gap-3">
                @csrf
                @method('PATCH')
                <select name="status" class="form-select">
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-adm btn-adm-primary">
                    <i class="bi bi-arrow-repeat"></i>Perbarui Status
                </button>
            </form>
        </div>
    </div>

    @if($order->payment && $order->payment->status === 'pending')
        <div class="adm-panel">
            <div class="adm-panel__header">
                <h2 class="adm-panel__title">Verifikasi Cepat</h2>
            </div>
            <div class="adm-panel__body d-grid gap-2">
                <form action="{{ route('admin.payments.verify', $order->payment->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-adm btn-adm-success w-100">
                        <i class="bi bi-patch-check"></i>Verifikasi Pembayaran
                    </button>
                </form>
                <form action="{{ route('admin.payments.reject', $order->payment->id) }}" method="POST" class="d-grid gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="notes" class="form-control" placeholder="Alasan penolakan" value="Bukti pembayaran tidak valid.">
                    <button type="submit" class="btn-adm btn-adm-danger w-100">
                        <i class="bi bi-x-circle"></i>Tolak Pembayaran
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Akses Lanjutan</h2>
        </div>
        <div class="adm-panel__body d-grid gap-2">
            <a href="{{ route('admin.payments.index') }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-credit-card"></i>Lihat Semua Pembayaran
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-cart3"></i>Daftar Pesanan
            </a>
        </div>
    </div>
@endsection

@push('styles')
<style>
.order-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.order-detail-box {
    padding: 16px 18px;
    border-radius: 20px;
    background: var(--adm-surface-soft);
}

.order-detail-box--wide {
    grid-column: span 2;
}

.order-detail-box__label {
    display: block;
    margin-bottom: 6px;
    font-size: 0.76rem;
    font-weight: 800;
    color: var(--adm-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.order-detail-item {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.order-detail-item__thumb {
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

.order-detail-item__thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.order-detail-item strong,
.order-detail-box strong {
    display: block;
}

.order-detail-item span {
    color: var(--adm-muted);
    font-size: 0.84rem;
}

.order-payment-meta {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}

.order-payment-meta div {
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.order-payment-meta span {
    display: block;
    margin-bottom: 4px;
    font-size: 0.76rem;
    font-weight: 800;
    color: var(--adm-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.order-proof {
    margin-top: 18px;
    display: grid;
    gap: 12px;
    text-decoration: none;
    color: inherit;
}

.order-proof img {
    width: 100%;
    border-radius: 24px;
    object-fit: cover;
    max-height: 320px;
}

.order-proof span {
    font-weight: 800;
    color: var(--adm-accent);
}

.order-proof--empty {
    min-height: 220px;
    place-items: center;
    padding: 24px;
    border-radius: 24px;
    background: var(--adm-surface-soft);
    text-align: center;
    color: var(--adm-muted);
}

.order-proof--empty i {
    font-size: 2.4rem;
}

.order-admin-note {
    padding: 16px;
    border-radius: 18px;
    background: #fff2f4;
    border: 1px solid rgba(214, 69, 95, 0.12);
}

.order-admin-note strong {
    display: block;
    margin-bottom: 8px;
}

.order-admin-note p {
    margin: 0;
    color: var(--adm-muted);
    line-height: 1.8;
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

.order-side-summary__total strong,
.order-side-summary strong {
    font-family: var(--adm-font-heading);
}

@media (max-width: 767.98px) {
    .order-detail-grid,
    .order-payment-meta {
        grid-template-columns: 1fr;
    }

    .order-detail-box--wide {
        grid-column: span 1;
    }

    .order-detail-item {
        align-items: flex-start;
    }

    .order-proof img {
        max-height: 240px;
    }
}

@media (max-width: 575.98px) {
    .order-detail-box,
    .order-payment-meta div,
    .order-admin-note {
        padding: 14px;
    }
}
</style>
@endpush
