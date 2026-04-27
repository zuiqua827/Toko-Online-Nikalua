@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="container py-5">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h2 class="font-serif fw-bold text-dark mb-1">Pesanan Saya</h2>
            <p class="text-muted mb-0" style="font-size:.88rem">Kelola dan lacak semua pesananmu</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-nikalua">
            <i class="bi bi-bag-plus me-1"></i>Pesan Lagi
        </a>
    </div>

    @if($orders->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:4rem;opacity:.15">📦</div>
        <h5 class="font-serif fw-bold text-dark mt-3">Belum Ada Pesanan</h5>
        <p class="text-muted" style="font-size:.9rem">Yuk, jelajahi menu dan buat pesanan pertamamu!</p>
        <a href="{{ route('products.index') }}" class="btn-nikalua mt-2">Lihat Menu</a>
    </div>
    @else
    <div class="row g-3">
        @foreach($orders as $order)
        <div class="col-12">
            <div class="order-card">
                <div class="order-card-header">
                    <div>
                        <span class="order-number">{{ $order->order_number }}</span>
                        <span class="order-date">
                            <i class="bi bi-calendar3"></i>
                            {{ $order->created_at->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
                </div>

                <div class="order-card-body">
                    <div class="order-items-preview">
                        @foreach($order->items->take(3) as $item)
                        <div class="order-item-preview">
                            <div class="order-item-img">
                                <img src="{{ $item->product?->image ? asset('storage/' . $item->product->image) : asset('images/default.png') }}" alt="{{ $item->product_name }}">
                            </div>
                            <div class="order-item-info">
                                <p class="order-item-name">{{ Str::limit($item->product_name, 30) }}</p>
                                <p class="order-item-meta">×{{ $item->quantity }}</p>
                            </div>
                        </div>
                        @endforeach
                        @if($order->items->count() > 3)
                        <div class="order-more">+{{ $order->items->count() - 3 }} item lainnya</div>
                        @endif
                    </div>

                    <div class="order-footer">
                        <div class="order-total">
                            <span class="order-total-label">Total</span>
                            <span class="order-total-val">{{ $order->formatted_grand_total }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('orders.show', $order->id) }}" class="btn-nikalua-ghost btn-sm">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                            @if($order->shipment && in_array($order->shipment->status, ['preparing','on_delivery']))
                            <a href="{{ route('orders.track', $order->id) }}" class="btn-nikalua btn-sm" style="padding:6px 14px;font-size:.75rem">
                                <i class="bi bi-truck me-1"></i>Lacak
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $orders->links('vendor.pagination.nikalua') }}
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.order-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-sm);transition:var(--transition)}
.order-card:hover{box-shadow:var(--shadow-md);border-color:rgba(107,53,34,.15)}
.order-card-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 18px;border-bottom:1px solid var(--border);background:var(--cream-light);flex-wrap:wrap}
.order-number{font-family:var(--font-serif);font-size:.95rem;font-weight:700;color:var(--brown-rich)}
.order-date{font-size:.75rem;color:var(--text-muted);margin-left:10px;display:inline-flex;align-items:center;gap:4px}
.order-card-body{padding:16px 18px}
.order-items-preview{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:14px}
.order-item-preview{display:flex;align-items:center;gap:10px}
.order-item-img{width:44px;height:44px;border-radius:var(--radius-sm);overflow:hidden;background:var(--smoke);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.order-item-img img{width:100%;height:100%;object-fit:cover}
.order-item-name{font-size:.82rem;font-weight:600;color:var(--text-dark);margin:0 0 1px}
.order-item-meta{font-size:.72rem;color:var(--text-muted);margin:0}
.order-more{font-size:.75rem;color:var(--text-muted);background:var(--cream);padding:4px 10px;border-radius:50px;border:1px solid var(--border)}
.order-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;padding-top:14px;border-top:1px solid var(--border)}
.order-total{display:flex;flex-direction:column}
.order-total-label{font-size:.72rem;color:var(--text-muted);letter-spacing:.5px;text-transform:uppercase}
.order-total-val{font-family:var(--font-serif);font-size:1.1rem;font-weight:700;color:var(--brown-rich)}

.status-badge{font-size:.65rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:5px 12px;border-radius:50px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
.status-pending   {background:#fef9c3;color:#854d0e}
.status-confirmed {background:#dbeafe;color:#1e40af}
.status-processing{background:#ede9fe;color:#6d28d9}
.status-shipped   {background:#e0f2fe;color:#0369a1}
.status-delivered {background:#dcfce7;color:#166534}
.status-cancelled {background:#fee2e2;color:#991b1b}

@media (max-width: 767.98px) {
  .order-footer {
    flex-direction: column;
    align-items: stretch;
  }

  .order-footer > div:last-child {
    width: 100%;
    display: flex;
    flex-direction: column;
  }

  .order-footer .btn-nikalua-ghost,
  .order-footer .btn-nikalua {
    width: 100%;
    justify-content: center;
  }
}
</style>
@endpush

