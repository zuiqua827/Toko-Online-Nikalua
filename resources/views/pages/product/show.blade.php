@extends('layouts.app')
@section('title', $product->name . ' — Nikalua Cafe')

@section('content')
<div class="container py-5">

  {{-- BREADCRUMB --}}
  <nav class="breadcrumb-nk mb-4">
    <a href="{{ route('home') }}">Home</a>
    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
    <a href="{{ route('products.index') }}">Menu</a>
    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
    <span>{{ $product->name }}</span>
  </nav>

  <div class="row g-5 align-items-start">

    {{-- ── IMAGE COLUMN ─────────────────────────────────── --}}
    <div class="col-lg-5">
      <div class="pd__img-wrap">
        @if($product->image)
          <img src="{{ asset('storage/' . $product->image) }}"
               alt="{{ $product->name }}"
               class="pd__img">
        @else
          <div class="pd__img-ph">☕</div>
        @endif

        {{-- Availability pill --}}
        <div class="pd__avail {{ ($product->is_available && $product->stock > 0) ? 'pd__avail--in' : 'pd__avail--out' }}">
          <span class="pd__avail-dot"></span>
          {{ $product->availability_label }}
        </div>

        {{-- Badges --}}
        @if($product->is_best_seller || $product->is_new)
        <div class="pd__img-badges">
          @if($product->is_best_seller)
            <span class="pd__badge pd__badge--bs">⭐ Best Seller</span>
          @endif
          @if($product->is_new)
            <span class="pd__badge pd__badge--new">🆕 New Menu</span>
          @endif
        </div>
        @endif
      </div>

      {{-- Meta pills --}}
      <div class="d-flex gap-2 mt-3 flex-wrap">
        <div class="pd__meta-pill">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
          Stok: {{ $product->stock }}
        </div>
        <div class="pd__meta-pill">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
          {{ $product->category->name ?? '-' }}
        </div>
        <div class="pd__meta-pill">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          Terjamin Segar
        </div>
      </div>
    </div>

    {{-- ── DETAIL COLUMN ────────────────────────────────── --}}
    <div class="col-lg-7">
      <div class="pd__info">
        <span class="pd__cat-badge">{{ $product->category->name ?? 'Nikalua Menu' }}</span>

        <h1 class="pd__title">{{ $product->name }}</h1>

        {{-- Rating (static for design) --}}
        <div class="pd__rating">
          <div class="pd__stars">★★★★★</div>
          <span class="pd__rating-count">5.0 (99+ ulasan)</span>
        </div>

        <div class="pd__price-row">
          <span class="pd__price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
          <span class="pd__price-unit">/ porsi</span>
        </div>

        @if($product->description)
        <div class="pd__desc-box">
          <p>{{ $product->description }}</p>
        </div>
        @endif

        <div class="pd__divider"><span>✦</span></div>

        {{-- ORDER / LOGIN BLOCK --}}
        @auth
          @if($product->is_available && $product->stock > 0)
          <form action="{{ route('cart.add') }}" method="POST" class="pd__form">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div class="pd__qty-block">
              <label class="pd__qty-label">Jumlah Pesanan</label>
              <div class="pd__qty-row">
                <div class="pd__qty-ctrl">
                  <button type="button" class="pd__qty-btn" onclick="changeQty(-1)">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  </button>
                  <input type="number" id="qtyInput" name="quantity"
                         value="1" min="1" max="{{ $product->stock }}"
                         class="pd__qty-input">
                  <button type="button" class="pd__qty-btn" onclick="changeQty(1)">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  </button>
                </div>
                <span class="pd__stock-note">{{ $product->stock }} tersisa</span>
              </div>
            </div>

            <div class="pd__actions">
              <button type="submit" class="pd__btn-add">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                Tambah ke Keranjang
              </button>
              <a href="{{ route('cart.index') }}" class="pd__btn-cart">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 20a1 1 0 100 2 1 1 0 000-2zm7 0a1 1 0 100 2 1 1 0 000-2zm-7-2h8.5l1.4-7H5.1L6 9M1 1h4l2.68 13.39A2 2 0 009.63 16h8.74a2 2 0 001.96-1.61L22 7H6"/></svg>
                Lihat Keranjang
              </a>
            </div>
          </form>
          @else
          <div class="pd__unavailable">
            <div class="pd__unavailable-icon">😔</div>
            <p class="pd__unavailable-title">Produk Tidak Tersedia</p>
            <p class="pd__unavailable-desc">Stok sedang habis. Silakan kunjungi kembali nanti.</p>
            <a href="{{ route('products.index') }}" class="pd__btn-browse">Jelajahi Menu Lain</a>
          </div>
          @endif
        @else
        <div class="pd__login-prompt">
          <div class="pd__login-icon">☕</div>
          <p class="pd__login-title">Ingin memesan?</p>
          <p class="pd__login-desc">Login terlebih dahulu untuk menambahkan menu ke keranjang.</p>
          <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('login') }}"    class="pd__btn-add">Login Sekarang</a>
            <a href="{{ route('register') }}" class="pd__btn-cart">Daftar Gratis</a>
          </div>
        </div>
        @endauth

        {{-- Guarantee strip --}}
        <div class="pd__guarantees">
          @foreach([
            ['truck','Pengiriman gratis ke seluruh kota'],
            ['shield-check','Kualitas terjamin atau uang kembali'],
            ['clock-history','Diproses dalam 30 menit'],
          ] as [$icon,$text])
          <div class="pd__guarantee">
            <i class="bi bi-{{ $icon }} pd__guarantee-ico"></i>
            <span>{{ $text }}</span>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  {{-- ── RELATED PRODUCTS ─────────────────────────────── --}}
  @if($related->count())
  <section class="pd__related">
    <div class="pd__related-head">
      <p class="section-label">Menu Serupa</p>
      <h2 class="pd__related-title">Mungkin Kamu Suka</h2>
    </div>
    <div class="products-grid">
      @foreach($related as $relProduct)
        @include('components.product-card', ['product' => $relProduct])
      @endforeach
    </div>
  </section>
  @endif

</div>
@endsection

@push('styles')
<style>
/* Breadcrumb */
.breadcrumb-nk{display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--text-muted)}
.breadcrumb-nk a{color:var(--text-muted);text-decoration:none;transition:.2s ease}
.breadcrumb-nk a:hover{color:var(--caramel)}
.breadcrumb-nk span{color:var(--text-dark);font-weight:500}
.breadcrumb-nk svg{opacity:.4}

/* Product image */
.pd__img-wrap{position:relative;border-radius:24px;overflow:hidden;background:var(--smoke);aspect-ratio:4/3;box-shadow:0 10px 36px rgba(28,10,0,.1);border:1px solid var(--border)}
.pd__img{width:100%;height:100%;object-fit:cover}
.pd__img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:8rem;background:linear-gradient(135deg,var(--cream-dark),var(--cream))}
.pd__avail{position:absolute;bottom:14px;left:14px;display:flex;align-items:center;gap:6px;font-size:.73rem;font-weight:700;padding:7px 14px;border-radius:50px;backdrop-filter:blur(8px)}
.pd__avail--in{background:rgba(34,197,94,.88);color:#fff}
.pd__avail--out{background:rgba(107,114,128,.88);color:#fff}
.pd__avail-dot{width:6px;height:6px;border-radius:50%;background:#fff;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.35}}
.pd__img-badges{position:absolute;top:14px;left:14px;display:flex;flex-direction:column;gap:6px}
.pd__badge{font-size:.62rem;font-weight:800;letter-spacing:.8px;text-transform:uppercase;padding:5px 11px;border-radius:50px}
.pd__badge--bs{background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso)}
.pd__badge--new{background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff}
.pd__meta-pill{display:inline-flex;align-items:center;gap:5px;font-size:.76rem;font-weight:500;color:var(--text-muted);padding:5px 12px;border-radius:50px;background:var(--cream);border:1px solid var(--border)}

/* Product info */
.pd__info{padding-top:6px}
.pd__cat-badge{font-size:.67rem;font-weight:700;letter-spacing:.8px;text-transform:uppercase;padding:4px 12px;border-radius:50px;background:var(--cream-dark);color:var(--brown-rich);border:1px solid rgba(107,53,34,.12);display:inline-block;margin-bottom:14px}
.pd__title{font-family:var(--font-serif);font-size:clamp(1.9rem,3.5vw,2.6rem);font-weight:700;color:var(--text-dark);line-height:1.15;margin-bottom:14px}
.pd__rating{display:flex;align-items:center;gap:8px;margin-bottom:18px}
.pd__stars{color:var(--gold);font-size:.9rem;letter-spacing:1px}
.pd__rating-count{font-size:.8rem;color:var(--text-muted)}
.pd__price-row{display:flex;align-items:baseline;gap:8px;margin-bottom:18px}
.pd__price{font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--brown-rich)}
.pd__price-unit{font-size:.85rem;color:var(--text-muted)}
.pd__desc-box{padding:16px;border-radius:14px;background:var(--cream);border:1px solid var(--border);font-size:.9rem;color:var(--text-body);line-height:1.78;margin-bottom:18px}
.pd__desc-box p{margin:0}
.pd__divider{display:flex;align-items:center;gap:12px;margin:18px 0;color:var(--gold);font-size:.9rem}
.pd__divider::before,.pd__divider::after{content:'';flex:1;height:1px;background:linear-gradient(to right,transparent,rgba(107,53,34,.12),transparent)}

/* Quantity */
.pd__form{margin-bottom:0}
.pd__qty-block{margin-bottom:20px}
.pd__qty-label{font-size:.72rem;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--text-dark);display:block;margin-bottom:10px}
.pd__qty-row{display:flex;align-items:center;gap:14px}
.pd__qty-ctrl{display:flex;align-items:center;gap:0;background:#fff;border:1.5px solid var(--border);border-radius:50px;overflow:hidden}
.pd__qty-btn{width:40px;height:40px;background:none;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text-dark);transition:.2s ease}
.pd__qty-btn:hover{background:var(--cream);color:var(--caramel)}
.pd__qty-input{width:56px;text-align:center;border:none;border-left:1px solid var(--border);border-right:1px solid var(--border);padding:8px 4px;font-size:1rem;font-weight:700;color:var(--text-dark);background:transparent;outline:none}
.pd__stock-note{font-size:.78rem;color:var(--text-muted)}

/* Action buttons */
.pd__actions{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:22px}
.pd__btn-add{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,var(--caramel),var(--brown-rich));color:#fff;font-weight:700;font-size:.85rem;letter-spacing:.5px;border:none;border-radius:50px;padding:13px 28px;cursor:pointer;transition:.25s ease;box-shadow:0 4px 14px rgba(107,53,34,.3);text-decoration:none}
.pd__btn-add:hover{background:linear-gradient(135deg,var(--brown-rich),var(--espresso));box-shadow:0 8px 22px rgba(107,53,34,.4);transform:translateY(-1px);color:#fff}
.pd__btn-cart{display:inline-flex;align-items:center;gap:8px;background:transparent;color:var(--brown-rich);border:1.5px solid var(--brown-rich);border-radius:50px;padding:12px 24px;font-size:.85rem;font-weight:700;text-decoration:none;transition:.25s ease}
.pd__btn-cart:hover{background:var(--brown-rich);color:#fff}

/* States */
.pd__unavailable,.pd__login-prompt{padding:24px;border-radius:16px;background:var(--cream);border:1px solid var(--border);margin-bottom:20px;text-align:center}
.pd__unavailable-icon,.pd__login-icon{font-size:2.5rem;margin-bottom:8px}
.pd__unavailable-title,.pd__login-title{font-family:var(--font-serif);font-weight:700;color:var(--text-dark);margin-bottom:6px;font-size:1.05rem}
.pd__unavailable-desc,.pd__login-desc{font-size:.85rem;color:var(--text-muted);margin-bottom:14px}
.pd__btn-browse{display:inline-flex;align-items:center;background:var(--brown-rich);color:#fff;border-radius:50px;padding:10px 24px;font-size:.82rem;font-weight:700;text-decoration:none;transition:.22s ease}
.pd__btn-browse:hover{background:var(--espresso);color:#fff}

/* Guarantees */
.pd__guarantees{display:flex;flex-direction:column;gap:10px;padding:18px;background:var(--cream);border-radius:14px;border:1px solid var(--border)}
.pd__guarantee{display:flex;align-items:center;gap:10px;font-size:.83rem;color:var(--text-muted)}
.pd__guarantee-ico{color:var(--caramel);font-size:1rem;flex-shrink:0}

/* Related */
.pd__related{margin-top:72px;padding-top:60px;border-top:1px solid var(--border)}
.pd__related-head{margin-bottom:32px}
.pd__related-title{font-family:var(--font-serif);font-size:1.8rem;font-weight:700;color:var(--text-dark);margin:0}

/* Shared */
.section-label{font-size:.68rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--caramel);display:block;margin-bottom:8px}
.products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px}
/* Product card (from partials) */
.pc{background:#fff;border-radius:20px;border:1px solid var(--border);overflow:hidden;transition:.25s ease;display:flex;flex-direction:column;box-shadow:0 2px 8px rgba(28,10,0,.05)}
.pc:hover{transform:translateY(-6px);box-shadow:0 14px 36px rgba(28,10,0,.11)}
.pc__img-wrap{position:relative;height:190px;overflow:hidden;background:var(--smoke);flex-shrink:0}
.pc__img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
.pc:hover .pc__img{transform:scale(1.06)}
.pc__img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:4rem;background:linear-gradient(135deg,var(--cream-dark),var(--cream))}
.pc__overlay{position:absolute;inset:0;background:rgba(28,10,0,.42);display:flex;align-items:center;justify-content:center;opacity:0;transition:.25s ease}
.pc:hover .pc__overlay{opacity:1}
.pc__overlay-btn{background:rgba(255,255,255,.95);color:var(--brown-rich);font-size:.76rem;font-weight:700;padding:8px 20px;border-radius:50px;transform:translateY(8px);transition:.22s ease;text-decoration:none}
.pc:hover .pc__overlay-btn{transform:translateY(0)}
.pc__badges{position:absolute;top:10px;left:10px;display:flex;flex-direction:column;gap:5px}
.pc__badge{font-size:.6rem;font-weight:800;letter-spacing:.8px;text-transform:uppercase;padding:4px 9px;border-radius:50px}
.pc__badge--bs{background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso)}
.pc__badge--new{background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff}
.pc__badge--low{background:rgba(239,68,68,.9);color:#fff}
.pc__badge--out{background:#374151;color:#fff}
.pc__body{padding:16px;display:flex;flex-direction:column;flex:1}
.pc__cat{font-size:.65rem;font-weight:700;letter-spacing:.8px;text-transform:uppercase;padding:3px 10px;border-radius:50px;background:var(--cream-dark);color:var(--brown-rich);border:1px solid rgba(107,53,34,.12);display:inline-block;margin-bottom:8px;width:fit-content}
.pc__name{font-family:var(--font-serif);font-size:.98rem;font-weight:700;color:var(--text-dark);margin:0 0 6px;line-height:1.3;flex:1}
.pc__name a{color:inherit;text-decoration:none}
.pc__name a:hover{color:var(--caramel)}
.pc__desc{font-size:.75rem;color:var(--text-muted);line-height:1.5;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.pc__footer{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:auto}
.pc__price{font-family:var(--font-serif);font-size:1.08rem;font-weight:700;color:var(--brown-rich)}
.pc__add{width:36px;height:36px;border-radius:50%;background:var(--brown-rich);color:#fff;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.9rem;transition:.22s ease;text-decoration:none;flex-shrink:0}
.pc__add:hover{background:var(--espresso);color:#fff;transform:scale(1.1)}
.pc__add:disabled{background:#d1d5db;cursor:not-allowed;transform:none}
</style>
@endpush

@push('scripts')
<script>
function changeQty(delta) {
  const input = document.getElementById('qtyInput');
  const max   = parseInt(input.max);
  input.value = Math.min(Math.max(1, parseInt(input.value) + delta), max);
}
</script>
@endpush