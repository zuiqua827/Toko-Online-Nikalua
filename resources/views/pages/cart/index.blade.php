@extends('layouts.app')
@section('title', 'Keranjang')
@section('meta_title', 'Keranjang Belanja')
@section('meta_description', 'Lihat dan kelola item di keranjang belanja Nikalua Cafe. Pesan sekarang dan nikmati pengiriman cepat.')

@section('content')
<div class="container py-5">
    <div class="cart-header">
        <div>
            <h2 class="cart-title">Keranjang Belanja</h2>
            <p class="cart-sub">{{ count($cart) }} item dalam keranjangmu</p>
        </div>
        @if(!empty($cart))
        <form action="{{ route('cart.clear') }}" method="POST"
              onsubmit="return confirm('Kosongkan seluruh keranjang?')">
            @csrf @method('DELETE')
            <button class="cart-clear-btn"><i class="bi bi-trash me-1"></i>Kosongkan</button>
        </form>
        @endif
    </div>

    @if(empty($cart))
    {{-- Empty State --}}
    <div class="cart-empty">
        <div class="cart-empty-visual">🛒</div>
        <h4 class="cart-empty-title">Keranjangmu Kosong</h4>
        <p class="cart-empty-sub">
            Sepertinya kamu belum menambahkan apapun.<br>
            Yuk, jelajahi menu kami!
        </p>
        <a href="{{ route('products.index') }}" class="btn-nikalua mt-2">
            <i class="bi bi-grid me-1"></i>Lihat Menu
        </a>
    </div>

    @else
    <div class="row g-4">
        {{-- Items --}}
        <div class="col-lg-8">
            <div class="cart-list">
                @foreach($cart as $productId => $item)
                <div class="cart-item">
                    {{-- Image --}}
                    <div class="cart-item-img">
                        <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : asset('images/default.png') }}" alt="{{ $item['name'] }}">
                    </div>

                    {{-- Info --}}
                    <div class="cart-item-info">
                        <h6 class="cart-item-name">{{ $item['name'] }}</h6>
                        <p class="cart-item-unit">Rp {{ number_format($item['price'], 0, ',', '.') }} / item</p>
                    </div>

                    {{-- Qty control --}}
                    <div class="cart-item-qty">
                        <form action="{{ route('cart.update', $productId) }}" method="POST"
                              class="cart-qty-form" id="qtyForm{{ $productId }}">
                            @csrf @method('PATCH')
                            <button type="submit" name="quantity"
                                    value="{{ max(1, $item['quantity'] - 1) }}"
                                    class="cart-qty-btn">
                                <i class="bi bi-dash"></i>
                            </button>
                            <span class="cart-qty-val">{{ $item['quantity'] }}</span>
                            <button type="submit" name="quantity"
                                    value="{{ $item['quantity'] + 1 }}"
                                    class="cart-qty-btn">
                                <i class="bi bi-plus"></i>
                            </button>
                        </form>
                    </div>

                    {{-- Subtotal --}}
                    <div class="cart-item-subtotal">
                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                    </div>

                    {{-- Remove --}}
                    <form action="{{ route('cart.remove', $productId) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="cart-remove-btn" title="Hapus item">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 px-1">
                <a href="{{ route('products.index') }}" class="cart-continue-link">
                    <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
                </a>
                <span class="text-muted" style="font-size:.82rem">
                    <i class="bi bi-shield-check me-1 text-success"></i>Belanja aman &amp; terjamin
                </span>
            </div>
        </div>

        {{-- Summary --}}
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5 class="cart-summary-title">Ringkasan Pesanan</h5>

                <div class="cart-summary-rows">
                    @foreach($cart as $item)
                    <div class="cart-summary-row">
                        <span class="cart-summary-item-name">
                            {{ Str::limit($item['name'], 22) }}
                            <span class="text-muted">×{{ $item['quantity'] }}</span>
                        </span>
                        <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Coupon --}}
                <div class="mb-3">
                    @if($coupon)
                        <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <div>
                                <span class="small fw-semibold" style="color:#166534;"><i class="bi bi-ticket-perforated me-1"></i>{{ $coupon['code'] }}</span>
                                <p class="mb-0" style="font-size:.72rem;color:#15803d;">Diskon {{ $coupon['type'] === 'percent' ? $coupon['value'].'%' : 'Rp '.number_format($coupon['value'],0,',','.') }}</p>
                            </div>
                            <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-link text-danger p-0" style="font-size:.75rem;">Hapus</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <input type="text" name="code" class="form-control form-control-sm" placeholder="Kode voucher" style="font-size:.8rem;" required>
                            <button class="btn btn-sm btn-outline-secondary" style="font-size:.8rem;white-space:nowrap;">Pakai</button>
                        </form>
                    @endif
                </div>

                <div class="cart-summary-divider"></div>
                <div class="cart-summary-line">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                @if($discount > 0)
                <div class="cart-summary-line" style="color:#16a34a;">
                    <span>Diskon</span>
                    <span>-Rp {{ number_format($discount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="cart-summary-line">
                    <span>Ongkos Kirim</span>
                    <span class="cart-free-ship"><i class="bi bi-truck me-1"></i>Gratis</span>
                </div>
                <div class="cart-summary-divider"></div>
                <div class="cart-summary-total">
                    <span>Total Pembayaran</span>
                    <span class="cart-total-price">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <a href="{{ route('orders.create') }}" class="btn-gold cart-checkout-btn">
                    <i class="bi bi-bag-check-fill"></i>Checkout Sekarang
                </a>

                {{-- Payment methods --}}
                <div class="cart-payment-icons">
                    <span style="font-size:.72rem;color:var(--text-muted);letter-spacing:.5px">METODE PEMBAYARAN</span>
                    <div class="d-flex gap-2 mt-2 flex-wrap">
                        @foreach(['🏦 Transfer','📱 E-Wallet','💵 COD'] as $method)
                        <span class="cart-pay-badge">{{ $method }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.cart-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:28px}
.cart-title{font-family:var(--font-serif);font-size:1.9rem;font-weight:700;color:var(--text-dark);margin:0}
.cart-sub{font-size:.88rem;color:var(--text-muted);margin:4px 0 0}
.cart-clear-btn{background:none;border:1.5px solid rgba(239,68,68,.25);color:#ef4444;border-radius:50px;padding:7px 16px;font-size:.8rem;font-weight:600;cursor:pointer;transition:var(--transition);display:flex;align-items:center}
.cart-clear-btn:hover{background:#ef4444;color:#fff;border-color:#ef4444}

/* Empty */
.cart-empty{text-align:center;padding:80px 20px}
.cart-empty-visual{font-size:6rem;opacity:.18;margin-bottom:16px}
.cart-empty-title{font-family:var(--font-serif);font-size:1.5rem;color:var(--text-dark)}
.cart-empty-sub{color:var(--text-muted);font-size:.92rem;line-height:1.7;margin-bottom:0}

/* Item list */
.cart-list{display:flex;flex-direction:column;gap:0;background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-sm)}
.cart-item{display:flex;align-items:center;gap:14px;padding:16px 20px;border-bottom:1px solid var(--border);transition:var(--transition)}
.cart-item:last-child{border-bottom:none}
.cart-item:hover{background:var(--cream-light)}
.cart-item-img{width:72px;height:72px;border-radius:var(--radius-md);overflow:hidden;background:var(--smoke);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:2rem}
.cart-item-img img{width:100%;height:100%;object-fit:cover}
.cart-item-info{flex:1;min-width:0}
.cart-item-name{font-family:var(--font-serif);font-size:.95rem;font-weight:600;color:var(--text-dark);margin:0 0 3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cart-item-unit{font-size:.78rem;color:var(--text-muted);margin:0}
.cart-item-qty{flex-shrink:0}
.cart-qty-form{display:flex;align-items:center;gap:6px}
.cart-qty-btn{width:28px;height:28px;border-radius:50%;border:1.5px solid var(--border);background:#fff;color:var(--text-dark);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.8rem;transition:var(--transition)}
.cart-qty-btn:hover{border-color:var(--caramel);color:var(--caramel)}
.cart-qty-val{width:28px;text-align:center;font-size:.9rem;font-weight:600;color:var(--text-dark)}
.cart-item-subtotal{font-family:var(--font-serif);font-size:.95rem;font-weight:700;color:var(--brown-rich);flex-shrink:0;min-width:100px;text-align:right}
.cart-remove-btn{width:28px;height:28px;border-radius:50%;background:none;border:1.5px solid rgba(239,68,68,.2);color:rgba(239,68,68,.5);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.72rem;transition:var(--transition);flex-shrink:0}
.cart-remove-btn:hover{background:#ef4444;border-color:#ef4444;color:#fff}
.cart-continue-link{font-size:.83rem;font-weight:600;color:var(--text-muted);text-decoration:none;transition:var(--transition);display:flex;align-items:center}
.cart-continue-link:hover{color:var(--caramel)}

/* Summary */
.cart-summary{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);padding:24px;box-shadow:var(--shadow-sm);position:sticky;top:80px}
.cart-summary-title{font-family:var(--font-serif);font-size:1.15rem;font-weight:700;color:var(--text-dark);margin-bottom:16px}
.cart-summary-rows{display:flex;flex-direction:column;gap:6px;margin-bottom:14px;max-height:160px;overflow-y:auto}
.cart-summary-row{display:flex;justify-content:space-between;gap:8px;font-size:.78rem;color:var(--text-muted)}
.cart-summary-item-name{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cart-summary-divider{height:1px;background:var(--border);margin:12px 0}
.cart-summary-line{display:flex;justify-content:space-between;font-size:.87rem;color:var(--text-muted);margin-bottom:8px}
.cart-free-ship{color:#22c55e;font-weight:600;font-size:.83rem;display:flex;align-items:center}
.cart-summary-total{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.cart-summary-total>span:first-child{font-weight:700;font-size:.95rem;color:var(--text-dark)}
.cart-total-price{font-family:var(--font-serif);font-size:1.25rem;font-weight:700;color:var(--brown-rich)}
.cart-checkout-btn{width:100%;justify-content:center;padding:14px;font-size:.9rem}
.cart-payment-icons{margin-top:16px;padding-top:14px;border-top:1px solid var(--border)}
.cart-pay-badge{font-size:.72rem;padding:4px 10px;border-radius:50px;background:var(--cream);border:1px solid var(--border);color:var(--text-muted)}

@media (max-width: 991.98px) {
  .cart-summary {
    position: static;
  }
}

@media (max-width: 767.98px) {
  .cart-item {
    flex-wrap: wrap;
    gap: 10px;
  }

  .cart-item-subtotal {
    min-width: unset;
    width: 100%;
    text-align: left;
  }

  .cart-item-qty {
    width: 100%;
  }

  .d-flex.justify-content-between.align-items-center.mt-3.px-1 {
    flex-direction: column;
    align-items: flex-start !important;
  }
}

@media (max-width: 575.98px) {
  .cart-summary {
    padding: 18px;
  }

  .cart-item {
    padding: 14px;
  }
}
</style>
@endpush
