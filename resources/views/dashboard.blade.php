@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ── STAT CARDS ─────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

  <div class="col-6 col-xl-3">
    <div class="dash-stat">
      <div class="dash-stat__icon" style="background:rgba(212,168,75,.12);color:var(--gold)">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
      </div>
      <div>
        <p class="dash-stat__label">Total Revenue</p>
        <p class="dash-stat__value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
        <p class="dash-stat__sub" style="color:#22c55e">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          Dari pesanan selesai
        </p>
      </div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="dash-stat">
      <div class="dash-stat__icon" style="background:rgba(59,130,246,.1);color:#3b82f6">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 20a1 1 0 100 2 1 1 0 000-2zm7 0a1 1 0 100 2 1 1 0 000-2zm-7-2h8.5l1.4-7H5.1L6 9M1 1h4l2.68 13.39A2 2 0 009.63 16h8.74a2 2 0 001.96-1.61L22 7H6"/></svg>
      </div>
      <div>
        <p class="dash-stat__label">Total Pesanan</p>
        <p class="dash-stat__value">{{ number_format($stats['total_orders']) }}</p>
        <p class="dash-stat__sub" style="color:#3b82f6">Semua status</p>
      </div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="dash-stat">
      <div class="dash-stat__icon" style="background:rgba(234,179,8,.1);color:#ca8a04">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
      <div>
        <p class="dash-stat__label">Pending</p>
        <p class="dash-stat__value">{{ $stats['pending_orders'] }}</p>
        <p class="dash-stat__sub" style="color:#ca8a04">Menunggu konfirmasi</p>
      </div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="dash-stat">
      <div class="dash-stat__icon" style="background:rgba(34,197,94,.1);color:#16a34a">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
      </div>
      <div>
        <p class="dash-stat__label">Total Pelanggan</p>
        <p class="dash-stat__value">{{ number_format($stats['total_users']) }}</p>
        <p class="dash-stat__sub" style="color:#16a34a">Akun terdaftar</p>
      </div>
    </div>
  </div>
</div>

{{-- ── ROW 2: QUICK STATS + RECENT ORDERS ─────────────────── --}}
<div class="row g-4">

  {{-- Quick overview cards --}}
  <div class="col-lg-4">
    <div class="adm-card h-100">
      <div class="adm-card-header">
        <h6 class="adm-card-title">Overview Produk</h6>
        <a href="{{ route('admin.products.index') }}" class="dash-see-all">Kelola →</a>
      </div>
      <div class="adm-card-body">
        @php
          $totalProd     = \App\Models\Product::count();
          $availProd     = \App\Models\Product::where('is_available',true)->count();
          $bestSellerProd= \App\Models\Product::where('is_best_seller',true)->count();
          $newMenuProd   = \App\Models\Product::where('is_new',true)->count();
          $lowStock      = \App\Models\Product::where('stock','<=',5)->where('stock','>',0)->count();
          $outStock      = \App\Models\Product::where('stock',0)->count();
        @endphp
        <div class="dash-overview-list">
          <div class="dash-ov-item">
            <span class="dash-ov-label">Total Produk</span>
            <span class="dash-ov-val">{{ $totalProd }}</span>
          </div>
          <div class="dash-ov-item">
            <span class="dash-ov-label">Tersedia</span>
            <span class="dash-ov-val" style="color:#22c55e">{{ $availProd }}</span>
          </div>
          <div class="dash-ov-item">
            <span class="dash-ov-label">⭐ Best Seller</span>
            <span class="dash-ov-val" style="color:var(--gold)">{{ $bestSellerProd }}</span>
          </div>
          <div class="dash-ov-item">
            <span class="dash-ov-label">🆕 New Menu</span>
            <span class="dash-ov-val" style="color:#3b82f6">{{ $newMenuProd }}</span>
          </div>
          <div class="dash-ov-item">
            <span class="dash-ov-label">Stok Terbatas</span>
            <span class="dash-ov-val" style="color:#f59e0b">{{ $lowStock }}</span>
          </div>
          <div class="dash-ov-item" style="border-bottom:none">
            <span class="dash-ov-label">Stok Habis</span>
            <span class="dash-ov-val" style="color:#ef4444">{{ $outStock }}</span>
          </div>
        </div>

        @if($outStock > 0 || $lowStock > 0)
        <div class="dash-warning">
          <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          <span>{{ $outStock }} produk habis, {{ $lowStock }} stok terbatas.</span>
        </div>
        @endif

        <div class="mt-3">
          <a href="{{ route('admin.products.create') }}" class="btn-adm btn-adm-primary w-100 justify-content-center">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Produk Baru
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- Recent orders --}}
  <div class="col-lg-8">
    <div class="adm-card">
      <div class="adm-card-header">
        <h6 class="adm-card-title">Pesanan Terbaru</h6>
        <a href="{{ route('admin.orders.index') }}" class="dash-see-all">Lihat Semua →</a>
      </div>
      <div class="table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th>No. Pesanan</th>
              <th>Pelanggan</th>
              <th>Total</th>
              <th>Pembayaran</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentOrders as $order)
            <tr>
              <td>
                <span class="dash-order-num">{{ $order->order_number }}</span>
                <p class="dash-order-date">{{ $order->created_at->format('d M Y') }}</p>
              </td>
              <td>
                <div class="dash-customer">
                  <div class="dash-customer__avatar">{{ strtoupper(substr($order->user->name ?? 'U', 0, 1)) }}</div>
                  <div>
                    <p class="dash-customer__name">{{ $order->user->name ?? 'N/A' }}</p>
                    <p class="dash-customer__email">{{ $order->user->email ?? '' }}</p>
                  </div>
                </div>
              </td>
              <td>
                <span class="dash-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
              </td>
              <td>
                @php
                  $pCls = ['unpaid'=>'status-unpaid','pending'=>'status-pending','verified'=>'status-delivered','failed'=>'status-cancelled'];
                  $pLbl = ['unpaid'=>'Belum Bayar','pending'=>'Menunggu','verified'=>'Lunas','failed'=>'Ditolak'];
                @endphp
                @if($order->payment)
                  <span class="status-badge {{ $pCls[$order->payment->status] ?? '' }}">
                    {{ $pLbl[$order->payment->status] ?? $order->payment->status }}
                  </span>
                @else
                  <span class="status-badge status-unpaid">—</span>
                @endif
              </td>
              <td>
                <span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
              </td>
              <td>
                <a href="{{ route('admin.orders.show', $order->id) }}" class="dash-action-btn">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="text-center py-4" style="color:var(--text-muted);font-size:.85rem">
                Belum ada pesanan.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- ── ROW 3: ORDER STATUS BREAKDOWN ─────────────────────── --}}
<div class="row g-4 mt-0">
  <div class="col-12">
    <div class="adm-card">
      <div class="adm-card-header">
        <h6 class="adm-card-title">Status Pesanan</h6>
        <a href="{{ route('admin.orders.index') }}" class="dash-see-all">Kelola Semua →</a>
      </div>
      <div class="adm-card-body">
        <div class="dash-status-row">
          @php
            $statusData = [
              'pending'    => ['Menunggu',   '#ca8a04','#fef9c3'],
              'confirmed'  => ['Dikonfirmasi','#1e40af','#dbeafe'],
              'processing' => ['Diproses',   '#6d28d9','#ede9fe'],
              'shipped'    => ['Dikirim',    '#0369a1','#e0f2fe'],
              'delivered'  => ['Selesai',    '#166534','#dcfce7'],
              'cancelled'  => ['Dibatalkan', '#991b1b','#fee2e2'],
            ];
          @endphp
          @foreach($statusData as $key => [$label,$color,$bg])
          @php $cnt = \App\Models\Order::where('status',$key)->count(); @endphp
          <a href="{{ route('admin.orders.index', ['status'=>$key]) }}" class="dash-status-card">
            <div class="dash-status-card__count" style="color:{{ $color }}">{{ $cnt }}</div>
            <div class="dash-status-card__label" style="background:{{ $bg }};color:{{ $color }}">{{ $label }}</div>
          </a>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
/* Stat cards */
.dash-stat{background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;display:flex;align-items:flex-start;gap:16px;box-shadow:0 2px 8px rgba(28,10,0,.05);transition:.22s ease}
.dash-stat:hover{box-shadow:0 8px 24px rgba(28,10,0,.09);transform:translateY(-2px)}
.dash-stat__icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.dash-stat__label{font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);margin:0 0 4px}
.dash-stat__value{font-family:var(--font-serif);font-size:1.55rem;font-weight:700;color:var(--text-dark);margin:0 0 4px;line-height:1}
.dash-stat__sub{font-size:.71rem;font-weight:500;margin:0;display:flex;align-items:center;gap:4px}

/* See all link */
.dash-see-all{font-size:.78rem;font-weight:600;color:var(--caramel);text-decoration:none;transition:.2s ease}
.dash-see-all:hover{color:var(--brown-rich)}

/* Overview list */
.dash-overview-list{display:flex;flex-direction:column}
.dash-ov-item{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid var(--border)}
.dash-ov-label{font-size:.83rem;color:var(--text-muted)}
.dash-ov-val{font-size:.9rem;font-weight:700;color:var(--text-dark)}

/* Warning */
.dash-warning{display:flex;align-items:center;gap:8px;padding:10px 12px;background:#fffbeb;border:1px solid rgba(234,179,8,.25);border-radius:10px;font-size:.78rem;color:#92400e;margin-top:14px}

/* Table extras */
.dash-order-num{font-size:.82rem;font-weight:700;color:var(--text-dark);display:block}
.dash-order-date{font-size:.72rem;color:var(--text-muted);margin:0}
.dash-customer{display:flex;align-items:center;gap:10px}
.dash-customer__avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--caramel),var(--brown-rich));color:#fff;font-size:.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.dash-customer__name{font-size:.83rem;font-weight:600;color:var(--text-dark);margin:0}
.dash-customer__email{font-size:.72rem;color:var(--text-muted);margin:0;max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dash-amount{font-family:var(--font-serif);font-size:.9rem;font-weight:700;color:var(--brown-rich)}
.dash-action-btn{width:30px;height:30px;border-radius:8px;background:var(--cream);border:1px solid var(--border);display:inline-flex;align-items:center;justify-content:center;color:var(--text-muted);transition:.2s ease}
.dash-action-btn:hover{background:var(--brown-rich);color:#fff;border-color:var(--brown-rich)}

/* Status row */
.dash-status-row{display:grid;grid-template-columns:repeat(6,1fr);gap:12px}
.dash-status-card{text-align:center;padding:18px 12px;border-radius:14px;background:#fff;border:1px solid var(--border);text-decoration:none;transition:.22s ease;display:flex;flex-direction:column;align-items:center;gap:8px}
.dash-status-card:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgba(28,10,0,.09)}
.dash-status-card__count{font-family:var(--font-serif);font-size:2rem;font-weight:700;line-height:1}
.dash-status-card__label{font-size:.7rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:4px 12px;border-radius:50px}

@media(max-width:991px){.dash-status-row{grid-template-columns:repeat(3,1fr)}}
@media(max-width:576px){.dash-status-row{grid-template-columns:repeat(2,1fr)};.dash-stat{padding:14px}}
</style>
@endpush