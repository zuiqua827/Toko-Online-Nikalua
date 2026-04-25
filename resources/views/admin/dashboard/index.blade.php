@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="font-family:var(--font-serif)">Dashboard</h2>
            <p class="text-muted mb-0" style="font-size:.85rem">Ringkasan sistem Nikalua hari ini</p>
        </div>
        <span class="text-muted" style="font-size:.82rem">{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon" style="background:#fdf0e0;color:var(--caramel)"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <p class="admin-stat-num">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                    <p class="admin-stat-label">Total Pendapatan</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="admin-stat-card">
                <div class="admin-stat-icon" style="background:#eff6ff;color:#3b82f6"><i class="bi bi-bag"></i></div>
                <div>
                    <p class="admin-stat-num">{{ $stats['total_orders'] }}</p>
                    <p class="admin-stat-label">Total Pesanan</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="admin-stat-card">
                <div class="admin-stat-icon" style="background:#fffbeb;color:#d97706"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <p class="admin-stat-num">{{ $stats['pending_orders'] }}</p>
                    <p class="admin-stat-label">Menunggu</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="admin-stat-card">
                <div class="admin-stat-icon" style="background:#f0fdf4;color:#16a34a"><i class="bi bi-check-circle-fill"></i></div>
                <div>
                    <p class="admin-stat-num">{{ $stats['pending_payments'] }}</p>
                    <p class="admin-stat-label">Payment Verify</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon" style="background:#fdf4ff;color:#9333ea"><i class="bi bi-people-fill"></i></div>
                <div>
                    <p class="admin-stat-num">{{ $stats['total_customers'] }}</p>
                    <p class="admin-stat-label">Pelanggan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Recent Orders --}}
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="admin-card-title"><i class="bi bi-clock-history me-2" style="color:var(--caramel)"></i>Pesanan Terbaru</h5>
                    <a href="{{ route('admin.orders.index') }}" style="font-size:.8rem;color:var(--caramel)">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:.82rem">
                        <thead>
                            <tr>
                                <th>No. Order</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Bayar</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td class="fw-semibold" style="color:var(--brown-rich)">{{ $order->order_number }}</td>
                                <td>{{ $order->user?->name ?? '-' }}</td>
                                <td>{{ $order->formatted_grand_total }}</td>
                                <td><span class="status-badge-sm status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                                <td>
                                    @php $pl=['unpaid'=>'Belum','pending'=>'Verify','verified'=>'Lunas','failed'=>'Gagal'] @endphp
                                    <span class="status-badge-sm status-pay-{{ $order->payment?->status ?? 'unpaid' }}">{{ $pl[$order->payment?->status ?? 'unpaid'] }}</span>
                                </td>
                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada pesanan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            {{-- Low Stock Alert --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5 class="admin-card-title"><i class="bi bi-exclamation-triangle-fill me-2" style="color:#ef4444"></i>Stok Menipis</h5>
                    <span class="badge" style="background:#fee2e2;color:#991b1b">{{ $stats['low_stock_products'] }}</span>
                </div>
                <div class="p-3">
                    @if($stats['low_stock_products'] > 0)
                    <div class="alert alert-sm" style="background:#fffbeb;border-color:rgba(234,179,8,.3);color:#854d0e;font-size:.82rem">
                        <i class="bi bi-info-circle me-1"></i>{{ $stats['low_stock_products'] }} produk memiliki stok ≤ 5. Segera restock!
                    </div>
                    @else
                    <div class="alert alert-sm" style="background:#f0fdf4;border-color:rgba(34,197,94,.3);color:#166534;font-size:.82rem">
                        <i class="bi bi-check-circle me-1"></i>Semua stok dalam kondisi aman.
                    </div>
                    @endif
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm w-100 mt-2" style="background:var(--cream);color:var(--brown-rich);border:1px solid var(--border);font-size:.8rem">
                        <i class="bi bi-box-seam me-1"></i>Kelola Produk
                    </a>
                </div>
            </div>

            {{-- Top Products --}}
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="admin-card-title"><i class="bi bi-trophy-fill me-2" style="color:var(--gold)"></i>Produk Terlaris</h5>
                </div>
                <div class="p-3">
                    @forelse($topProducts as $product)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:var(--border)">
                        <div class="flex-shrink-0" style="width:40px;height:40px;border-radius:8px;background:var(--smoke);display:flex;align-items:center;justify-content:center;font-size:1.2rem;overflow:hidden">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                            @else
                                <span>☕</span>
                            @endif
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <p class="mb-0 fw-semibold" style="font-size:.85rem;color:var(--text-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $product->name }}</p>
                            <p class="mb-0" style="font-size:.75rem;color:var(--text-muted)">{{ $product->order_items_count }} terjual</p>
                        </div>
                        <span class="flex-shrink-0 fw-bold" style="font-size:.85rem;color:var(--brown-rich)">{{ $product->formatted_price }}</span>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3 mb-0" style="font-size:.85rem">Belum ada data penjualan</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.admin-stat-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);padding:18px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow-sm);transition:var(--transition)}
.admin-stat-card:hover{box-shadow:var(--shadow-md)}
.admin-stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.admin-stat-num{font-family:var(--font-serif);font-size:1.25rem;font-weight:700;color:var(--text-dark);margin:0 0 2px;line-height:1}
.admin-stat-label{font-size:.75rem;color:var(--text-muted);margin:0}

.admin-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
.admin-card-header{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border);background:var(--cream-light)}
.admin-card-title{font-family:var(--font-serif);font-size:.95rem;font-weight:700;color:var(--text-dark);margin:0}

.status-badge-sm{font-size:.6rem;font-weight:700;letter-spacing:.4px;text-transform:uppercase;padding:3px 8px;border-radius:50px;display:inline-flex;align-items:center;white-space:nowrap}
.status-pending   {background:#fef9c3;color:#854d0e}
.status-confirmed {background:#dbeafe;color:#1e40af}
.status-processing{background:#ede9fe;color:#6d28d9}
.status-shipped   {background:#e0f2fe;color:#0369a1}
.status-delivered {background:#dcfce7;color:#166534}
.status-cancelled {background:#fee2e2;color:#991b1b}
.status-pay-unpaid   {background:#f3f4f6;color:#6b7280}
.status-pay-pending  {background:#fef9c3;color:#854d0e}
.status-pay-verified {background:#dcfce7;color:#166534}
.status-pay-failed   {background:#fee2e2;color:#991b1b}
</style>
@endpush

