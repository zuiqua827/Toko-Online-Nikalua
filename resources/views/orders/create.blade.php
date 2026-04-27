@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="checkout-header">
        <div class="checkout-steps">
            <div class="checkout-step done"><span>1</span><small>Keranjang</small></div>
            <div class="checkout-step-line done"></div>
            <div class="checkout-step active"><span>2</span><small>Checkout</small></div>
            <div class="checkout-step-line"></div>
            <div class="checkout-step"><span>3</span><small>Konfirmasi</small></div>
        </div>
    </div>

    <form action="{{ route('orders.store') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="row g-4">

            {{-- ── Left column ───────────────────── --}}
            <div class="col-lg-7">

                {{-- Shipping Info --}}
                <div class="checkout-card mb-4">
                    <div class="checkout-card-header">
                        <div class="checkout-card-icon" style="background:#fdf0e0;color:var(--caramel)">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h5 class="checkout-card-title">Informasi Pengiriman</h5>
                    </div>
                    <div class="checkout-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Penerima</label>
                                <input type="text" name="shipping_name"
                                       class="form-control @error('shipping_name') is-invalid @enderror"
                                       value="{{ old('shipping_name', auth()->user()->name) }}"
                                       placeholder="Nama lengkap" required>
                                @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="shipping_phone"
                                       class="form-control @error('shipping_phone') is-invalid @enderror"
                                       value="{{ old('shipping_phone', auth()->user()->phone) }}"
                                       placeholder="08xxxxxxxxxx" required>
                                @error('shipping_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Pengiriman</label>
                                <textarea name="shipping_address" rows="3" id="shippingAddress"
                                          class="form-control @error('shipping_address') is-invalid @enderror"
                                          placeholder="Jl. Contoh No. 1, Kelurahan, Kecamatan, Kota, Kode Pos"
                                          required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                                @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan Pesanan <span style="font-weight:400;color:var(--text-muted)">(opsional)</span></label>
                                <textarea name="notes" rows="2" class="form-control"
                                          placeholder="Contoh: tanpa es, kurangi gula, atau instruksi khusus">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Shipment Method --}}
                <div class="checkout-card mb-4">
                    <div class="checkout-card-header">
                        <div class="checkout-card-icon" style="background:#f0fdf4;color:#22c55e">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h5 class="checkout-card-title">Metode Pengiriman</h5>
                    </div>
                    <div class="checkout-card-body">
                        <div class="row g-3">
                            @php
                            $shipMethods = [
                                'internal' => [
                                    'icon'  => '🛵',
                                    'label' => 'Delivery Internal',
                                    'desc'  => 'Ongkir per km — estimasi real-time',
                                    'color' => '#f0fdf4',
                                ],
                                'gofood' => [
                                    'icon'  => '🟢',
                                    'label' => 'GoFood',
                                    'desc'  => 'Flat rate — redirect ke aplikasi',
                                    'color' => '#dcfce7',
                                ],
                                'shopeefood' => [
                                    'icon'  => '🟠',
                                    'label' => 'ShopeeFood',
                                    'desc'  => 'Flat rate — redirect ke aplikasi',
                                    'color' => '#ffedd5',
                                ],
                            ];
                            @endphp

                            @foreach($shipMethods as $value => $method)
                            <div class="col-12 col-sm-4">
                                <label class="ship-method-label">
                                    <input type="radio" name="shipment_method" value="{{ $value }}"
                                           class="ship-method-radio"
                                           data-cost="{{ $value === 'internal' ? 'dynamic' : 'flat' }}"
                                           {{ old('shipment_method', 'internal') === $value ? 'checked' : '' }}>
                                    <div class="ship-method-card">
                                        <div class="ship-method-icon" style="background:{{ $method['color'] }}">
                                            <i class="bi bi-{{ match($value) {
                                                'internal' => 'bicycle',
                                                'gofood' => 'shop',
                                                'shopeefood' => 'bag-heart',
                                                default => 'truck',
                                            } }}"></i>
                                        </div>
                                        <p class="ship-method-name">{{ $method['label'] }}</p>
                                        <p class="ship-method-desc">{{ match($value) {
                                            'internal' => 'Ongkir per km - estimasi real-time',
                                            'gofood' => 'Flat rate - redirect ke aplikasi',
                                            'shopeefood' => 'Flat rate - redirect ke aplikasi',
                                            default => $method['desc'],
                                        } }}</p>
                                        <div class="ship-method-check"><i class="bi bi-check-lg"></i></div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>

                        {{-- Distance calculator for internal --}}
                        <div id="distanceSection" class="mt-3 {{ old('shipment_method', 'internal') !== 'internal' ? 'd-none' : '' }}">
                            <label class="form-label" style="font-size:.85rem">Jarak pengiriman (km)</label>
                            <div class="d-flex gap-2 align-items-center">
                                <input type="number" name="distance_km" id="distanceKm"
                                       class="form-control" style="max-width:120px" step="0.1" min="0.1" max="50"
                                       value="{{ old('distance_km', 3) }}">
                                <span class="text-muted" style="font-size:.8rem">Biaya: Rp 5.000/km</span>
                            </div>
                            <input type="hidden" name="delivery_lat" id="deliveryLat" value="{{ old('delivery_lat') }}">
                            <input type="hidden" name="delivery_lng" id="deliveryLng" value="{{ old('delivery_lng') }}">
                        </div>

                        @error('shipment_method')
                        <p class="mt-2 mb-0" style="font-size:.78rem;color:#ef4444">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="checkout-card">
                    <div class="checkout-card-header">
                        <div class="checkout-card-icon" style="background:#eff6ff;color:#3b82f6">
                            <i class="bi bi-credit-card-fill"></i>
                        </div>
                        <h5 class="checkout-card-title">Metode Pembayaran</h5>
                    </div>
                    <div class="checkout-card-body">
                        <div class="row g-3">
                            @php
                            $methods = [
                                'bank_transfer' => [
                                    'icon'  => '🏦',
                                    'label' => 'Transfer Bank',
                                    'desc'  => 'BCA · BRI · BNI · Mandiri',
                                    'color' => '#eff6ff',
                                ],
                                'e_wallet' => [
                                    'icon'  => '📱',
                                    'label' => 'E-Wallet',
                                    'desc'  => 'GoPay · OVO · DANA · ShopeePay',
                                    'color' => '#fdf4ff',
                                ],
                                'cash' => [
                                    'icon'  => '💵',
                                    'label' => 'Bayar di Tempat',
                                    'desc'  => 'COD / Bayar Tunai',
                                    'color' => '#f0fdf4',
                                ],
                            ];
                            @endphp

                            @foreach($methods as $value => $method)
                            <div class="col-12 col-sm-4">
                                <label class="pay-method-label">
                                    <input type="radio" name="payment_method" value="{{ $value }}"
                                           class="pay-method-radio"
                                           {{ old('payment_method', 'bank_transfer') === $value ? 'checked' : '' }}>
                                    <div class="pay-method-card">
                                        <div class="pay-method-icon" style="background:{{ $method['color'] }}">
                                            <i class="bi bi-{{ match($value) {
                                                'bank_transfer' => 'bank',
                                                'e_wallet' => 'phone',
                                                'cash' => 'cash-coin',
                                                default => 'wallet2',
                                            } }}"></i>
                                        </div>
                                        <p class="pay-method-name">{{ $method['label'] }}</p>
                                        <p class="pay-method-desc">{{ match($value) {
                                            'bank_transfer' => 'BCA / BRI / BNI / Mandiri',
                                            'e_wallet' => 'GoPay / OVO / DANA / ShopeePay',
                                            'cash' => 'COD / Bayar Tunai',
                                            default => $method['desc'],
                                        } }}</p>
                                        <div class="pay-method-check"><i class="bi bi-check-lg"></i></div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @error('payment_method')
                        <p class="mt-2 mb-0" style="font-size:.78rem;color:#ef4444">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Right: Summary ──────────────────── --}}
            <div class="col-lg-5">
                <div class="checkout-summary">
                    <h5 class="checkout-summary-title">Ringkasan Pesanan</h5>

                    <div class="checkout-items">
                        @foreach($cart as $item)
                        <div class="checkout-item">
                            <div class="checkout-item-img">
                                <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : asset('images/default.png') }}" alt="{{ $item['name'] }}">
                            </div>
                            <div class="checkout-item-detail">
                                <p class="checkout-item-name">{{ $item['name'] }}</p>
                                <p class="checkout-item-meta">
                                    {{ $item['quantity'] }} × Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="checkout-item-price">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                    <div class="checkout-totals">
                        <div class="checkout-total-line">
                            <span>Subtotal ({{ count($cart) }} item)</span>
                            <span id="summarySubtotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="checkout-total-line">
                            <span>Ongkos Kirim</span>
                            <span id="summaryShipping" style="color:var(--brown-rich);font-weight:600">Rp 15.000</span>
                        </div>
                        <div class="checkout-total-grand">
                            <span>Total</span>
                            <span id="summaryGrandTotal">Rp {{ number_format($total + 15000, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-gold checkout-submit-btn">
                        <i class="bi bi-bag-check-fill"></i>Buat Pesanan
                    </button>

                    <a href="{{ route('cart.index') }}" class="checkout-back-link">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Keranjang
                    </a>

                    <div class="checkout-security">
                        <i class="bi bi-shield-lock-fill checkout-security-icon"></i>
                        <span>Transaksi aman &amp; terenkripsi. Data kamu terlindungi.</span>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
/* Steps */
.checkout-header{margin-bottom:32px;display:flex;justify-content:center}
.checkout-steps{display:flex;align-items:center;gap:0}
.checkout-step{display:flex;flex-direction:column;align-items:center;gap:4px;opacity:.35}
.checkout-step.active,.checkout-step.done{opacity:1}
.checkout-step span{width:32px;height:32px;border-radius:50%;background:var(--border);color:var(--text-muted);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;transition:var(--transition)}
.checkout-step.active span{background:var(--brown-rich);color:#fff}
.checkout-step.done span{background:var(--caramel);color:#fff}
.checkout-step small{font-size:.7rem;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);white-space:nowrap}
.checkout-step.active small{color:var(--brown-rich)}
.checkout-step-line{width:60px;height:2px;background:var(--border);margin:0 8px;margin-bottom:16px;transition:var(--transition)}
.checkout-step-line.done{background:var(--caramel)}

/* Card */
.checkout-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-sm)}
.checkout-card-header{display:flex;align-items:center;gap:12px;padding:18px 22px;border-bottom:1px solid var(--border)}
.checkout-card-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0}
.checkout-card-title{font-family:var(--font-serif);font-size:1.05rem;font-weight:700;color:var(--text-dark);margin:0}
.checkout-card-body{padding:22px}

/* Shipment methods */
.ship-method-label{display:block;cursor:pointer;margin:0;height:100%}
.ship-method-radio{display:none}
.ship-method-card{border:2px solid var(--border);border-radius:var(--radius-md);padding:16px 12px;text-align:center;transition:var(--transition);position:relative;height:100%;display:flex;flex-direction:column;align-items:center}
.ship-method-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin:0 auto 10px}
.ship-method-name{font-size:.85rem;font-weight:700;color:var(--text-dark);margin:0 0 3px}
.ship-method-desc{font-size:.7rem;color:var(--text-muted);margin:0;line-height:1.4}
.ship-method-check{width:20px;height:20px;border-radius:50%;background:var(--brown-rich);color:#fff;font-size:.65rem;display:none;align-items:center;justify-content:center;position:absolute;top:-8px;right:-8px}
.ship-method-radio:checked + .ship-method-card{border-color:var(--brown-rich);background:rgba(107,53,34,.04);box-shadow:0 0 0 3px rgba(107,53,34,.08)}
.ship-method-radio:checked + .ship-method-card .ship-method-check{display:flex}

/* Payment methods */
.pay-method-label{display:block;cursor:pointer;margin:0;height:100%}
.pay-method-radio{display:none}
.pay-method-card{border:2px solid var(--border);border-radius:var(--radius-md);padding:16px 12px;text-align:center;transition:var(--transition);position:relative;height:100%;display:flex;flex-direction:column;align-items:center}
.pay-method-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin:0 auto 10px}
.pay-method-name{font-size:.85rem;font-weight:700;color:var(--text-dark);margin:0 0 3px}
.pay-method-desc{font-size:.7rem;color:var(--text-muted);margin:0;line-height:1.4}
.pay-method-check{width:20px;height:20px;border-radius:50%;background:var(--brown-rich);color:#fff;font-size:.65rem;display:none;align-items:center;justify-content:center;position:absolute;top:-8px;right:-8px}
.pay-method-radio:checked + .pay-method-card{border-color:var(--brown-rich);background:rgba(107,53,34,.04);box-shadow:0 0 0 3px rgba(107,53,34,.08)}
.pay-method-radio:checked + .pay-method-card .pay-method-check{display:flex}

/* Summary */
.checkout-summary{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);padding:24px;box-shadow:var(--shadow-sm);position:sticky;top:80px}
.checkout-summary-title{font-family:var(--font-serif);font-size:1.1rem;font-weight:700;color:var(--text-dark);margin-bottom:16px}
.checkout-items{display:flex;flex-direction:column;gap:12px;max-height:260px;overflow-y:auto;padding-right:2px;margin-bottom:16px}
.checkout-items::-webkit-scrollbar{width:3px}
.checkout-items::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}
.checkout-item{display:flex;align-items:center;gap:10px}
.checkout-item-img{width:46px;height:46px;border-radius:var(--radius-sm);overflow:hidden;background:var(--smoke);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.4rem}
.checkout-item-img img{width:100%;height:100%;object-fit:cover}
.checkout-item-detail{flex:1;min-width:0}
.checkout-item-name{font-size:.83rem;font-weight:600;color:var(--text-dark);margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.checkout-item-meta{font-size:.74rem;color:var(--text-muted);margin:0}
.checkout-item-price{font-size:.83rem;font-weight:600;color:var(--brown-rich);flex-shrink:0}
.checkout-totals{padding:14px 0;border-top:1px solid var(--border)}
.checkout-total-line{display:flex;justify-content:space-between;font-size:.85rem;color:var(--text-muted);margin-bottom:8px}
.checkout-total-grand{display:flex;justify-content:space-between;align-items:center;padding:14px 0 16px;border-top:1px solid var(--border);margin-top:4px}
.checkout-total-grand>span:first-child{font-size:1rem;font-weight:700;color:var(--text-dark)}
.checkout-total-grand>span:last-child{font-family:var(--font-serif);font-size:1.3rem;font-weight:700;color:var(--brown-rich)}
.checkout-submit-btn{width:100%;justify-content:center;padding:14px;font-size:.92rem}
.checkout-back-link{display:flex;align-items:center;justify-content:center;margin-top:12px;font-size:.82rem;color:var(--text-muted);text-decoration:none;transition:var(--transition)}
.checkout-back-link:hover{color:var(--caramel)}
.checkout-security{display:flex;align-items:center;gap:8px;margin-top:14px;padding:10px 14px;border-radius:var(--radius-sm);background:var(--cream);font-size:.76rem;color:var(--text-muted)}
.checkout-security-icon{color:var(--caramel);font-size:1rem;flex-shrink:0}

@media (max-width: 991.98px) {
  .checkout-summary {
    position: static;
  }
}

@media (max-width: 767.98px) {
  .checkout-step-line {
    width: 36px;
    margin-inline: 6px;
  }

  .checkout-card-header,
  .checkout-card-body,
  .checkout-summary {
    padding-left: 18px;
    padding-right: 18px;
  }

  .checkout-item {
    align-items: flex-start;
    flex-wrap: wrap;
  }

  .checkout-item-price {
    width: 100%;
    padding-left: 56px;
  }

  .checkout-security {
    align-items: flex-start;
  }
}

@media (max-width: 575.98px) {
  .checkout-header {
    overflow-x: auto;
    justify-content: flex-start;
  }

  .checkout-steps {
    min-width: max-content;
  }

  .checkout-total-line,
  .checkout-total-grand {
    gap: 12px;
  }
}
</style>
@endpush

@push('scripts')
<script>
const subtotal = {{ $total }};
const costPerKm = 5000;
const flatRate = 15000;

function formatRupiah(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
}

function updateSummary() {
    const method = document.querySelector('input[name="shipment_method"]:checked')?.value || 'internal';
    let shipping = flatRate;

    if (method === 'internal') {
        const km = parseFloat(document.getElementById('distanceKm').value) || 1;
        shipping = costPerKm * Math.max(1, km);
    }

    document.getElementById('summaryShipping').textContent = formatRupiah(shipping);
    document.getElementById('summaryGrandTotal').textContent = formatRupiah(subtotal + shipping);
}

document.querySelectorAll('input[name="shipment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const isInternal = this.value === 'internal';
        document.getElementById('distanceSection').classList.toggle('d-none', !isInternal);
        updateSummary();
    });
});

document.getElementById('distanceKm').addEventListener('input', updateSummary);

// Initial calc
updateSummary();
</script>
@endpush

