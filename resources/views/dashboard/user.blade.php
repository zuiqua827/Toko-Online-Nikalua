@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h2 class="font-serif fw-bold text-dark mb-1">Halo, {{ auth()->user()->name }} ☕</h2>
            <p class="text-muted mb-0" style="font-size:.88rem">Selamat datang di dashboard Nikalua</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-nikalua">
            <i class="bi bi-bag-plus me-1"></i>Pesan Sekarang
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="dash-stat-card">
                <div class="dash-stat-icon" style="background:#fdf0e0;color:var(--caramel)"><i class="bi bi-bag"></i></div>
                <p class="dash-stat-num">{{ $stats['total_orders'] }}</p>
                <p class="dash-stat-label">Total Pesanan</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="dash-stat-card">
                <div class="dash-stat-icon" style="background:#fffbeb;color:#d97706"><i class="bi bi-hourglass-split"></i></div>
                <p class="dash-stat-num">{{ $stats['pending_orders'] }}</p>
                <p class="dash-stat-label">Menunggu</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="dash-stat-card">
                <div class="dash-stat-icon" style="background:#f0fdf4;color:#16a34a"><i class="bi bi-check-circle-fill"></i></div>
                <p class="dash-stat-num">{{ $stats['completed_orders'] }}</p>
                <p class="dash-stat-label">Selesai</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="dash-stat-card">
                <div class="dash-stat-icon" style="background:#fff1f2;color:#dc2626"><i class="bi bi-x-circle-fill"></i></div>
                <p class="dash-stat-num">{{ $stats['cancelled_orders'] }}</p>
                <p class="dash-stat-label">Dibatalkan</p>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="od-card">
        <div class="od-card-header">
            <div class="od-card-icon-wrap" style="background:#fdf0e0">
                <i class="bi bi-clock-history" style="color:var(--caramel)"></i>
            </div>
            <h5 class="od-card-title">Pesanan Terbaru</h5>
            <a href="{{ route('orders.index') }}" class="ms-auto" style="font-size:.82rem;color:var(--caramel);text-decoration:none">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="od-card-body p-0">
            @if($recentOrders->isEmpty())
            <div class="text-center py-5">
                <div style="font-size:3rem;opacity:.15">📦</div>
                <p class="mt-2 text-muted" style="font-size:.9rem">Belum ada pesanan. Yuk mulai berbelanja!</p>
                <a href="{{ route('products.index') }}" class="btn-nikalua mt-2">Lihat Menu</a>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:.85rem">
                    <thead style="background:var(--cream-light)">
                        <tr>
                            <th class="ps-4">No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Pengiriman</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td class="ps-4 fw-semibold" style="color:var(--brown-rich)">{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->formatted_grand_total }}</td>
                            <td><span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                            <td>
                                @if($order->shipment)
                                <span class="status-badge" style="background:#f0fdf4;color:#166534;font-size:.6rem">{{ $order->shipment->status_label }}</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm" style="font-size:.75rem;background:var(--cream);color:var(--brown-rich);border:1px solid var(--border)">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                                @if($order->shipment && in_array($order->shipment->status, ['preparing','on_delivery']))
                                <a href="{{ route('orders.track', $order->id) }}" class="btn btn-sm ms-1" style="font-size:.75rem;background:var(--cream);color:var(--caramel);border:1px solid var(--border)">
                                    <i class="bi bi-truck me-1"></i>Lacak
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="row g-3 mt-1">
        <div class="col-md-4">
            <a href="{{ route('cart.index') }}" class="quick-link-card">
                <i class="bi bi-cart3" style="color:var(--caramel)"></i>
                <span>Keranjang Belanja</span>
                <i class="bi bi-chevron-right ms-auto" style="font-size:.8rem;color:var(--text-muted)"></i>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('orders.index') }}" class="quick-link-card">
                <i class="bi bi-bag" style="color:#3b82f6"></i>
                <span>Riwayat Pesanan</span>
                <i class="bi bi-chevron-right ms-auto" style="font-size:.8rem;color:var(--text-muted)"></i>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('products.index') }}" class="quick-link-card">
                <i class="bi bi-grid" style="color:#16a34a"></i>
                <span>Jelajahi Menu</span>
                <i class="bi bi-chevron-right ms-auto" style="font-size:.8rem;color:var(--text-muted)"></i>
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.dash-stat-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);padding:20px;text-align:center;box-shadow:var(--shadow-sm);transition:var(--transition)}
.dash-stat-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px)}
.dash-stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;margin:0 auto 10px}
.dash-stat-num{font-family:var(--font-serif);font-size:1.6rem;font-weight:700;color:var(--text-dark);margin:0 0 2px;line-height:1}
.dash-stat-label{font-size:.75rem;color:var(--text-muted);margin:0}

.quick-link-card{display:flex;align-items:center;gap:12px;background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);padding:16px 20px;text-decoration:none;color:var(--text-dark);font-size:.88rem;font-weight:600;transition:var(--transition);box-shadow:var(--shadow-sm)}
.quick-link-card:hover{border-color:var(--caramel);box-shadow:var(--shadow-md);color:var(--brown-rich)}
.quick-link-card i:first-child{font-size:1.2rem}

.status-badge{font-size:.65rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:4px 10px;border-radius:50px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
.status-pending   {background:#fef9c3;color:#854d0e}
.status-confirmed {background:#dbeafe;color:#1e40af}
.status-processing{background:#ede9fe;color:#6d28d9}
.status-shipped   {background:#e0f2fe;color:#0369a1}
.status-delivered {background:#dcfce7;color:#166534}
.status-cancelled {background:#fee2e2;color:#991b1b}
</style>
@endpush

