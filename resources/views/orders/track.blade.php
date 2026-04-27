@extends('layouts.app')
@section('title', 'Lacak Pengiriman — ' . $order->order_number)

@section('content')
<div class="container py-5">
    <nav class="mb-4">
        <div class="nk-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('orders.index') }}">Pesanan Saya</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('orders.show', $order->id) }}">{{ $order->order_number }}</a>
            <i class="bi bi-chevron-right"></i>
            <span>Lacak</span>
        </div>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-truck" style="color:var(--caramel)"></i>
                    </div>
                    <div>
                        <h5 class="od-card-title mb-0">Lacak Pengiriman</h5>
                        <p class="mb-0" style="font-size:.78rem;color:var(--text-muted)">{{ $order->order_number }}</p>
                    </div>
                    <span class="ms-auto status-badge-lg status-{{ $order->shipment?->status ?? 'preparing' }}">
                        {{ $order->shipment?->status_label ?? 'Menyiapkan' }}
                    </span>
                </div>
                <div class="od-card-body">
                    @if($order->shipment)
                    @php
                        $shipmentSteps = [
                            'preparing'    => ['icon'=>'bi-box-seam',      'label'=>'Pesanan Disiapkan',    'desc'=>'Tim kami sedang menyiapkan pesananmu'],
                            'on_delivery'  => ['icon'=>'bi-truck',         'label'=>'Dalam Perjalanan',     'desc'=>'Kurir/driver sedang mengantar ke alamatmu'],
                            'delivered'    => ['icon'=>'bi-house-check-fill','label'=>'Terkirim',           'desc'=>'Pesanan telah diterima di tujuan'],
                        ];
                        $shKeys = array_keys($shipmentSteps);
                        $shCurrentIdx = array_search($order->shipment->status, $shKeys) ?? 0;
                    @endphp
                    <div class="od-timeline">
                        @foreach($shipmentSteps as $key => $step)
                        @php
                            $idx = array_search($key, $shKeys);
                            $isDone = $idx <= $shCurrentIdx;
                            $isActive = $idx === $shCurrentIdx;
                        @endphp
                        <div class="od-tl-step {{ $isDone?'done':'' }} {{ $isActive?'active':'' }}">
                            <div class="od-tl-col">
                                <div class="od-tl-dot"><i class="bi {{ $step['icon'] }}"></i></div>
                                @if(!$loop->last)<div class="od-tl-line {{ $idx < $shCurrentIdx ? 'done':'' }}"></div>@endif
                            </div>
                            <div class="od-tl-info">
                                <p class="od-tl-name">{{ $step['label'] }}</p>
                                <p class="od-tl-desc">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="od-shipment mt-4">
                        <div class="od-shipment-head"><i class="bi bi-info-circle me-2"></i>Detail Pengiriman</div>
                        <div class="od-shipment-grid">
                            <div><span class="od-sh-label">Metode</span><span class="od-sh-val">{{ $order->shipment->method_label }}</span></div>
                            <div><span class="od-sh-label">Kurir</span><span class="od-sh-val">{{ $order->shipment->courier }}</span></div>
                            <div><span class="od-sh-label">No. Resi</span><span class="od-sh-val od-sh-resi">{{ $order->shipment->tracking_number }}</span></div>
                            <div><span class="od-sh-label">Ongkir</span><span class="od-sh-val">Rp {{ number_format($order->shipment->shipping_cost,0,',','.') }}</span></div>
                            @if($order->shipment->distance_km)
                            <div><span class="od-sh-label">Jarak</span><span class="od-sh-val">{{ $order->shipment->distance_km }} km</span></div>
                            @endif
                            @if($order->shipment->estimated_time)
                            <div><span class="od-sh-label">Estimasi</span><span class="od-sh-val">{{ $order->shipment->estimated_time }}</span></div>
                            @endif
                            <div><span class="od-sh-label">Tgl. Kirim</span><span class="od-sh-val">{{ $order->shipment->shipped_at?->format('d M Y H:i') ?? '-' }}</span></div>
                            <div><span class="od-sh-label">Tgl. Terima</span><span class="od-sh-val">{{ $order->shipment->delivered_at?->format('d M Y H:i') ?? '-' }}</span></div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <div style="font-size:3rem;opacity:.2">📦</div>
                        <p class="mt-3" style="color:var(--text-muted)">Informasi pengiriman belum tersedia.</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="d-flex flex-column gap-2">
                <a href="{{ route('orders.show', $order->id) }}" class="btn-nikalua-ghost justify-content-center">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Detail Pesanan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.nk-breadcrumb{display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--text-muted)}
.nk-breadcrumb a{color:var(--text-muted);text-decoration:none;transition:var(--transition)}
.nk-breadcrumb a:hover{color:var(--caramel)}
.nk-breadcrumb i{font-size:.7rem;opacity:.5}
.nk-breadcrumb span{color:var(--text-dark);font-weight:500}

.od-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-sm)}
.od-card-header{display:flex;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid var(--border);background:var(--cream-light)}
.od-card-icon-wrap{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0}
.od-card-title{font-family:var(--font-serif);font-size:1rem;font-weight:700;color:var(--text-dark);margin:0}
.od-card-body{padding:20px}

.status-badge-lg{font-size:.78rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:8px 18px;border-radius:50px;display:inline-flex;align-items:center;gap:6px}

/* Timeline */
.od-timeline{display:flex;flex-direction:column;gap:0;padding:4px 0}
.od-tl-step{display:flex;gap:16px;align-items:flex-start;opacity:.35;transition:var(--transition)}
.od-tl-step.done{opacity:1}
.od-tl-step.active{opacity:1}
.od-tl-col{display:flex;flex-direction:column;align-items:center;width:36px;flex-shrink:0}
.od-tl-dot{width:36px;height:36px;border-radius:50%;background:var(--border);display:flex;align-items:center;justify-content:center;font-size:.9rem;color:var(--text-muted);transition:var(--transition);flex-shrink:0}
.od-tl-step.done .od-tl-dot{background:linear-gradient(135deg,var(--caramel),var(--brown-rich));color:#fff}
.od-tl-step.active .od-tl-dot{background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso);box-shadow:0 4px 14px rgba(212,168,75,.4)}
.od-tl-line{width:2px;flex:1;min-height:24px;background:var(--border);margin:4px auto;border-radius:2px;transition:var(--transition)}
.od-tl-line.done{background:linear-gradient(to bottom,var(--caramel),var(--caramel))}
.od-tl-info{padding:6px 0 20px;flex:1}
.od-tl-name{font-size:.88rem;font-weight:600;color:var(--text-dark);margin:0 0 2px}
.od-tl-desc{font-size:.76rem;color:var(--text-muted);margin:0}

/* Shipment detail */
.od-shipment{margin-top:16px;padding:14px 16px;background:var(--cream);border-radius:var(--radius-md);border:1px solid var(--border)}
.od-shipment-head{font-size:.82rem;font-weight:700;color:var(--text-dark);margin-bottom:12px;display:flex;align-items:center}
.od-shipment-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.od-sh-label{display:block;font-size:.7rem;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);margin-bottom:2px}
.od-sh-val{font-size:.85rem;font-weight:500;color:var(--text-dark)}
.od-sh-resi{color:var(--brown-rich);font-weight:700}

@media (max-width: 767.98px) {
  .od-card-header {
    flex-wrap: wrap;
  }

  .od-shipment-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 575.98px) {
  .status-badge-lg {
    width: 100%;
    justify-content: center;
  }
}
</style>
@endpush

