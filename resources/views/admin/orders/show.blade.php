@extends('layouts.app')
@section('title', 'Detail Pesanan — ' . $order->order_number)

@section('content')
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav class="mb-4">
        <div class="nk-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('orders.index') }}">Pesanan Saya</a>
            <i class="bi bi-chevron-right"></i>
            <span>{{ $order->order_number }}</span>
        </div>
    </nav>

    {{-- Page header --}}
    <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-4">
        <div>
            <h2 class="od-title">{{ $order->order_number }}</h2>
            <p class="od-date">
                <i class="bi bi-calendar3 me-1"></i>
                Dipesan {{ $order->created_at->translatedFormat('d F Y') }} pukul {{ $order->created_at->format('H:i') }} WIB
            </p>
        </div>
        <span class="status-badge-lg status-{{ $order->status }}">{{ $order->status_label }}</span>
    </div>

    <div class="row g-4">

        {{-- ══ LEFT ══════════════════════════════════════════════ --}}
        <div class="col-lg-8">

            {{-- 1. Order Timeline --}}
            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-clock-history" style="color:var(--caramel)"></i>
                    </div>
                    <h5 class="od-card-title">Status Pesanan</h5>
                </div>
                <div class="od-card-body">

                    @if($order->status === 'cancelled')
                    <div class="od-banner od-banner--danger">
                        <i class="bi bi-x-octagon-fill"></i>
                        <span>Pesanan ini telah <strong>dibatalkan</strong>. Stok produk sudah dikembalikan.</span>
                    </div>
                    @else
                    @php
                        $steps = [
                            'pending'    => ['icon'=>'bi-bag-plus',    'label'=>'Pesanan Dibuat',       'desc'=>'Menunggu konfirmasi dari admin'],
                            'confirmed'  => ['icon'=>'bi-check-circle','label'=>'Dikonfirmasi',         'desc'=>'Admin telah memproses pesanan'],
                            'processing' => ['icon'=>'bi-gear-fill',   'label'=>'Sedang Diproses',      'desc'=>'Pesanan sedang disiapkan'],
                            'shipped'    => ['icon'=>'bi-truck',       'label'=>'Dalam Pengiriman',     'desc'=>'Paket dalam perjalanan ke alamatmu'],
                            'delivered'  => ['icon'=>'bi-house-check-fill','label'=>'Selesai',          'desc'=>'Pesanan telah diterima — Terima kasih!'],
                        ];
                        $keys       = array_keys($steps);
                        $currentIdx = array_search($order->status, $keys) ?? 0;
                    @endphp
                    <div class="od-timeline">
                        @foreach($steps as $key => $step)
                        @php
                            $idx      = array_search($key, $keys);
                            $isDone   = $idx <= $currentIdx;
                            $isActive = $idx === $currentIdx;
                        @endphp
                        <div class="od-tl-step {{ $isDone?'done':'' }} {{ $isActive?'active':'' }}">
                            <div class="od-tl-col">
                                <div class="od-tl-dot"><i class="bi {{ $step['icon'] }}"></i></div>
                                @if(!$loop->last)<div class="od-tl-line {{ $idx < $currentIdx ? 'done':'' }}"></div>@endif
                            </div>
                            <div class="od-tl-info">
                                <p class="od-tl-name">{{ $step['label'] }}</p>
                                <p class="od-tl-desc">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    {{-- Shipment info --}}
                    @if($order->shipment)
                    <div class="od-shipment">
                        <div class="od-shipment-head"><i class="bi bi-truck me-2"></i>Informasi Pengiriman</div>
                        <div class="od-shipment-grid">
                            <div><span class="od-sh-label">Kurir</span><span class="od-sh-val">{{ $order->shipment->courier }}</span></div>
                            <div><span class="od-sh-label">No. Resi</span><span class="od-sh-val od-sh-resi">{{ $order->shipment->tracking_number }}</span></div>
                            <div><span class="od-sh-label">Tgl. Kirim</span><span class="od-sh-val">{{ $order->shipment->shipped_at?->format('d M Y') ?? '-' }}</span></div>
                            <div><span class="od-sh-label">Est. Tiba</span><span class="od-sh-val">{{ $order->shipment->estimated_arrival?->format('d M Y') ?? '-' }}</span></div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- 2. Order Items --}}
            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-bag" style="color:var(--caramel)"></i>
                    </div>
                    <h5 class="od-card-title">Item Pesanan</h5>
                    <span class="ms-auto od-item-count">{{ $order->items->count() }} item</span>
                </div>
                <div class="od-items">
                    @foreach($order->items as $item)
                    <div class="od-item">
                        <div class="od-item-img">
                            @if($item->product?->image)
                                <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product_name }}">
                            @else
                                <span>☕</span>
                            @endif
                        </div>
                        <div class="od-item-info">
                            <p class="od-item-name">{{ $item->product_name }}</p>
                            <p class="od-item-meta">{{ $item->quantity }} porsi × Rp {{ number_format($item->price, 0,',','.') }}</p>
                        </div>
                        <div class="od-item-subtotal">Rp {{ number_format($item->subtotal, 0,',','.') }}</div>
                    </div>
                    @endforeach
                    <div class="od-items-total">
                        <span>Total Pembayaran</span>
                        <span class="od-grand">Rp {{ number_format($order->total_amount, 0,',','.') }}</span>
                    </div>
                </div>
            </div>

            {{-- 3. Payment Upload / Status --}}
            @if($order->payment)
                @if($order->payment->status === 'unpaid' && $order->status !== 'cancelled')
                <div class="od-card od-card--gold mb-4">
                    <div class="od-card-header">
                        <div class="od-card-icon-wrap" style="background:rgba(212,168,75,.15)">
                            <i class="bi bi-upload" style="color:var(--gold)"></i>
                        </div>
                        <h5 class="od-card-title">Upload Bukti Pembayaran</h5>
                    </div>
                    <div class="od-card-body">
                        <div class="od-pay-meta">
                            <div class="od-pay-meta-item">
                                <span class="od-pay-meta-label">Nominal</span>
                                <span class="od-pay-meta-val">Rp {{ number_format($order->payment->amount, 0,',','.') }}</span>
                            </div>
                            <div class="od-pay-meta-item">
                                <span class="od-pay-meta-label">Metode</span>
                                <span class="od-pay-meta-val">
                                    @php $ml=['bank_transfer'=>'🏦 Transfer Bank','e_wallet'=>'📱 E-Wallet','cash'=>'💵 COD'] @endphp
                                    {{ $ml[$order->payment->method] ?? $order->payment->method }}
                                </span>
                            </div>
                        </div>

                        @if($order->payment->method !== 'cash')
                        <form action="{{ route('orders.payment.proof', $order->id) }}" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="od-upload-area" onclick="document.getElementById('proofFile').click()">
                                <input type="file" id="proofFile" name="proof_image"
                                       accept="image/jpeg,image/png,image/jpg"
                                       class="d-none" required
                                       onchange="previewProof(event)">
                                <div id="uploadPlaceholder" class="od-upload-placeholder">
                                    <i class="bi bi-cloud-upload od-upload-ico"></i>
                                    <p class="od-upload-text">Klik untuk pilih gambar bukti transfer</p>
                                    <p class="od-upload-hint">JPG, PNG — Maks. 2MB</p>
                                </div>
                                <img id="uploadPreview" class="od-upload-preview d-none" src="" alt="">
                            </div>
                            @error('proof_image')
                                <p class="od-field-error">{{ $message }}</p>
                            @enderror
                            <button type="submit" class="btn-nikalua w-100 justify-content-center mt-3">
                                <i class="bi bi-send-fill"></i>Kirim Bukti Pembayaran
                            </button>
                        </form>
                        @else
                        <div class="od-banner od-banner--info mt-0">
                            <i class="bi bi-info-circle-fill"></i>
                            <span>Metode <strong>COD</strong> — pembayaran dilakukan saat barang tiba.</span>
                        </div>
                        @endif
                    </div>
                </div>

                @elseif($order->payment->status === 'pending')
                <div class="od-banner od-banner--warning mb-4">
                    <i class="bi bi-hourglass-split" style="font-size:1.3rem"></i>
                    <div>
                        <p class="fw-semibold mb-0">Bukti Pembayaran Terkirim</p>
                        <p class="mb-0" style="font-size:.82rem;opacity:.8">Sedang menunggu verifikasi admin (1×24 jam kerja).</p>
                    </div>
                </div>

                @elseif($order->payment->status === 'verified')
                <div class="od-banner od-banner--success mb-4">
                    <i class="bi bi-patch-check-fill" style="font-size:1.3rem"></i>
                    <div>
                        <p class="fw-semibold mb-0">Pembayaran Terverifikasi ✅</p>
                        <p class="mb-0" style="font-size:.82rem;opacity:.8">
                            Dibayar: {{ $order->payment->paid_at?->format('d M Y, H:i') ?? '-' }} WIB
                        </p>
                    </div>
                </div>

                @elseif($order->payment->status === 'failed')
                <div class="od-banner od-banner--danger mb-4">
                    <i class="bi bi-x-circle-fill" style="font-size:1.3rem"></i>
                    <div>
                        <p class="fw-semibold mb-0">Pembayaran Ditolak</p>
                        @if($order->payment->notes)
                        <p class="mb-0" style="font-size:.82rem;opacity:.8">{{ $order->payment->notes }}</p>
                        @endif
                    </div>
                </div>
                @endif
            @endif

            {{-- 4. Cancel button --}}
            @if(in_array($order->status, ['pending','confirmed']) && auth()->id() === $order->user_id)
            <div class="od-cancel-wrap">
                <form action="{{ route('orders.cancel', $order->id) }}" method="POST"
                      onsubmit="return confirm('Batalkan pesanan ini? Stok akan otomatis dikembalikan.')">
                    @csrf @method('PATCH')
                    <button type="submit" class="od-cancel-btn">
                        <i class="bi bi-x-circle me-2"></i>Batalkan Pesanan
                    </button>
                </form>
                <p class="od-cancel-note">Pesanan hanya bisa dibatalkan sebelum diproses.</p>
            </div>
            @endif
        </div>

        {{-- ══ RIGHT ══════════════════════════════════════════════ --}}
        <div class="col-lg-4">

            {{-- Shipping address --}}
            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-geo-alt-fill" style="color:var(--caramel)"></i>
                    </div>
                    <h5 class="od-card-title">Alamat Pengiriman</h5>
                </div>
                <div class="od-card-body">
                    <p class="fw-semibold mb-1" style="color:var(--text-dark)">{{ $order->shipping_name }}</p>
                    <p class="mb-1" style="font-size:.84rem;color:var(--text-muted)">
                        <i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}
                    </p>
                    <p class="mb-0" style="font-size:.84rem;color:var(--text-muted);line-height:1.65">
                        <i class="bi bi-map me-1"></i>{{ $order->shipping_address }}
                    </p>
                    @if($order->notes)
                    <div class="od-notes">
                        <p class="od-notes-label"><i class="bi bi-chat-text me-1"></i>Catatan</p>
                        <p class="od-notes-text">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Shipment info admin --}}
            @if($order->shipment)
            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-truck" style="color:var(--caramel)"></i>
                    </div>
                    <h5 class="od-card-title">Pengiriman — {{ $order->shipment->method_label }}</h5>
                </div>
                <div class="od-card-body">
                    <div class="od-shipment-grid">
                        <div><span class="od-sh-label">Status</span><span class="od-sh-val">{{ $order->shipment->status_label }}</span></div>
                        <div><span class="od-sh-label">Ongkir</span><span class="od-sh-val">Rp {{ number_format($order->shipment->shipping_cost,0,',','.') }}</span></div>
                        <div><span class="od-sh-label">Kurir</span><span class="od-sh-val">{{ $order->shipment->courier }}</span></div>
                        <div><span class="od-sh-label">Resi</span><span class="od-sh-val od-sh-resi">{{ $order->shipment->tracking_number }}</span></div>
                        @if($order->shipment->estimated_time)
                        <div><span class="od-sh-label">Estimasi</span><span class="od-sh-val">{{ $order->shipment->estimated_time }}</span></div>
                        @endif
                        @if($order->shipment->distance_km)
                        <div><span class="od-sh-label">Jarak</span><span class="od-sh-val">{{ $order->shipment->distance_km }} km</span></div>
                        @endif
                    </div>

                    @if($order->shipment->isExternal())
                    <div class="od-banner od-banner--info mt-3">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Pesanan via <strong>{{ $order->shipment->method_label }}</strong>. Admin perlu update status manual setelah driver mengambil pesanan.</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Payment summary --}}
            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-receipt" style="color:var(--caramel)"></i>
                    </div>
                    <h5 class="od-card-title">Ringkasan Pembayaran</h5>
                </div>
                <div class="od-card-body">
                    <div class="od-sum-line"><span>Subtotal</span><span>Rp {{ number_format($order->total_amount,0,',','.') }}</span></div>
                    <div class="od-sum-line"><span>Ongkir ({{ $order->shipment?->method_label ?? '-' }})</span><span>Rp {{ number_format($order->shipping_cost,0,',','.') }}</span></div>
                    <div class="od-sum-total">
                        <span>Total</span>
                        <span>{{ $order->formatted_grand_total }}</span>
                    </div>
                    @if($order->payment)
                    <div class="mt-3 pt-3" style="border-top:1px solid var(--border)">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-size:.8rem;color:var(--text-muted)">Status Bayar</span>
                            @php $pl=['unpaid'=>'Belum Bayar','pending'=>'Menunggu Verifikasi','verified'=>'Lunas','failed'=>'Ditolak'] @endphp
                            <span class="status-badge status-{{ $order->payment->status }}" style="font-size:.65rem">
                                {{ $pl[$order->payment->status] ?? $order->payment->status }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Quick actions --}}
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('orders.index') }}" class="btn-nikalua-ghost justify-content-center">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
                </a>
                <a href="{{ route('products.index') }}" class="btn-nikalua justify-content-center">
                    <i class="bi bi-bag-plus me-1"></i>Pesan Lagi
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

.od-title{font-family:var(--font-serif);font-size:1.7rem;font-weight:700;color:var(--text-dark);margin:0}
.od-date{font-size:.83rem;color:var(--text-muted);margin:4px 0 0;display:flex;align-items:center}
.status-badge-lg{font-size:.78rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:8px 18px;border-radius:50px;display:inline-flex;align-items:center;gap:6px}

/* Cards */
.od-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-sm)}
.od-card--gold{border-color:rgba(212,168,75,.3)}
.od-card-header{display:flex;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid var(--border);background:var(--cream-light)}
.od-card-icon-wrap{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0}
.od-card-title{font-family:var(--font-serif);font-size:1rem;font-weight:700;color:var(--text-dark);margin:0}
.od-card-body{padding:20px}
.od-item-count{font-size:.78rem;font-weight:600;color:var(--text-muted)}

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

/* Shipment */
.od-shipment{margin-top:16px;padding:14px 16px;background:var(--cream);border-radius:var(--radius-md);border:1px solid var(--border)}
.od-shipment-head{font-size:.82rem;font-weight:700;color:var(--text-dark);margin-bottom:12px;display:flex;align-items:center}
.od-shipment-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.od-sh-label{display:block;font-size:.7rem;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);margin-bottom:2px}
.od-sh-val{font-size:.85rem;font-weight:500;color:var(--text-dark)}
.od-sh-resi{color:var(--brown-rich);font-weight:700}

/* Items */
.od-items{display:flex;flex-direction:column}
.od-item{display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid var(--border)}
.od-item:last-child{border-bottom:none}
.od-item-img{width:52px;height:52px;border-radius:var(--radius-sm);overflow:hidden;background:var(--smoke);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.6rem}
.od-item-img img{width:100%;height:100%;object-fit:cover}
.od-item-name{font-family:var(--font-serif);font-size:.9rem;font-weight:600;color:var(--text-dark);margin:0 0 2px}
.od-item-meta{font-size:.77rem;color:var(--text-muted);margin:0}
.od-item-subtotal{font-family:var(--font-serif);font-size:.92rem;font-weight:700;color:var(--brown-rich);margin-left:auto;flex-shrink:0}
.od-items-total{display:flex;justify-content:space-between;align-items:center;padding:14px 20px;background:var(--cream-light)}
.od-grand{font-family:var(--font-serif);font-size:1.15rem;font-weight:700;color:var(--brown-rich)}

/* Payment upload */
.od-pay-meta{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;padding:14px;background:var(--cream);border-radius:var(--radius-md);border:1px solid var(--border)}
.od-pay-meta-label{font-size:.7rem;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);display:block;margin-bottom:3px}
.od-pay-meta-val{font-size:.92rem;font-weight:700;color:var(--text-dark)}
.od-upload-area{border:2px dashed var(--border);border-radius:var(--radius-md);min-height:120px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:var(--transition);overflow:hidden}
.od-upload-area:hover{border-color:var(--caramel);background:var(--cream-light)}
.od-upload-placeholder{text-align:center;padding:24px}
.od-upload-ico{font-size:2rem;color:var(--text-muted);margin-bottom:8px;display:block}
.od-upload-text{font-size:.85rem;font-weight:600;color:var(--text-dark);margin:0 0 4px}
.od-upload-hint{font-size:.75rem;color:var(--text-muted);margin:0}
.od-upload-preview{width:100%;max-height:200px;object-fit:contain;padding:8px}
.od-field-error{font-size:.78rem;color:#ef4444;margin:6px 0 0;display:flex;align-items:center;gap:4px}

/* Banners */
.od-banner{display:flex;align-items:flex-start;gap:12px;padding:14px 16px;border-radius:var(--radius-md);border:1px solid;font-size:.85rem}
.od-banner--danger {background:#fff1f2;border-color:rgba(239,68,68,.25);color:#991b1b}
.od-banner--warning{background:#fffbeb;border-color:rgba(234,179,8,.3);color:#854d0e}
.od-banner--info   {background:#eff6ff;border-color:rgba(59,130,246,.25);color:#1e40af}
.od-banner--success{background:#f0fdf4;border-color:rgba(34,197,94,.3);color:#166534}

/* Cancel */
.od-cancel-wrap{text-align:center;padding:20px;background:var(--cream);border-radius:var(--radius-lg);border:1px dashed rgba(239,68,68,.2)}
.od-cancel-btn{background:none;border:1.5px solid rgba(239,68,68,.3);color:#dc2626;border-radius:50px;padding:10px 24px;font-size:.82rem;font-weight:600;cursor:pointer;transition:var(--transition);display:inline-flex;align-items:center}
.od-cancel-btn:hover{background:#ef4444;color:#fff;border-color:#ef4444}
.od-cancel-note{font-size:.75rem;color:var(--text-muted);margin:8px 0 0}

/* Notes */
.od-notes{margin-top:14px;padding:12px;background:var(--cream);border-radius:var(--radius-sm);border:1px solid var(--border)}
.od-notes-label{font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);margin:0 0 4px;display:flex;align-items:center}
.od-notes-text{font-size:.84rem;color:var(--text-body);margin:0;line-height:1.6;font-style:italic}

/* Summary */
.od-sum-line{display:flex;justify-content:space-between;font-size:.85rem;color:var(--text-muted);margin-bottom:8px}
.od-sum-total{display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid var(--border);margin-top:4px}
.od-sum-total>span:first-child{font-size:.95rem;font-weight:700;color:var(--text-dark)}
.od-sum-total>span:last-child{font-family:var(--font-serif);font-size:1.2rem;font-weight:700;color:var(--brown-rich)}

/* Status badges (reuse from index) */
.status-badge{font-size:.67rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:4px 10px;border-radius:50px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
.status-pending   {background:#fef9c3;color:#854d0e}
.status-confirmed {background:#dbeafe;color:#1e40af}
.status-processing{background:#ede9fe;color:#6d28d9}
.status-shipped   {background:#e0f2fe;color:#0369a1}
.status-delivered {background:#dcfce7;color:#166534}
.status-cancelled {background:#fee2e2;color:#991b1b}
.status-unpaid    {background:#f3f4f6;color:#6b7280}
.status-pending   {background:#fef9c3;color:#854d0e}
.status-verified  {background:#dcfce7;color:#166534}
.status-failed    {background:#fee2e2;color:#991b1b}
</style>
@endpush

@push('scripts')
<script>
function previewProof(e) {
    const file    = e.target.files[0];
    if (!file) return;
    const preview = document.getElementById('uploadPreview');
    const holder  = document.getElementById('uploadPlaceholder');
    const reader  = new FileReader();
    reader.onload = ev => {
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
        holder.classList.add('d-none');
    };
    reader.readAsDataURL(file);
}
</script>
@endpush