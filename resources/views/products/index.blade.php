@extends('layouts.app')
@section('title', 'Menu')
@section('meta_title', 'Menu Kami')
@section('meta_description', 'Jelajahi menu kopi premium, dessert, dan minuman spesial Nikalua Cafe. Pesan online dengan pengiriman cepat.')

@section('content')
<div class="container py-5">
    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="font-family:var(--font-serif);color:var(--text-dark)">
                <i class="bi bi-cup-hot me-2" style="color:var(--caramel)"></i>Menu Kami
            </h2>
            <p class="text-muted mb-0" style="font-size:.9rem">Temukan pilihan kopi premium dan dessert terbaik</p>
        </div>

        @auth
        <a href="{{ route('cart.index') }}" class="btn-nikalua">
            <i class="bi bi-bag me-1"></i>Keranjang
        </a>
        @endauth
    </div>

    {{-- Category Filter --}}
    @if(isset($categories) && $categories->count())
    <div class="category-filter">
        <a href="{{ route('products.index') }}" class="cat-pill {{ !request('category_id') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap me-1"></i>Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('products.index', ['category_id' => $cat->id]) }}"
           class="cat-pill {{ request('category_id') == $cat->id ? 'active' : '' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>
    @endif

    {{-- Products Grid --}}
    @if($products->count())
    <div class="row g-3 g-lg-4">
        @foreach($products as $product)
        <div class="col-6 col-md-4 col-xl-3">
            <div class="product-card">
                {{-- Image --}}
                <a href="{{ route('products.show', $product->slug) }}" class="product-img-wrap">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="product-img">
                    @else
                        <div class="product-img-placeholder">
                            <span>☕</span>
                        </div>
                    @endif
                    <div class="product-img-overlay">
                        <span class="product-overlay-btn"><i class="bi bi-eye me-1"></i>Detail</span>
                    </div>
                    @if($product->stock <= 5 && $product->stock > 0)
                        <span class="product-badge-stock">Stok Terbatas</span>
                    @elseif($product->stock === 0)
                        <span class="product-badge-stock sold-out">Habis</span>
                    @endif
                </a>

                {{-- Body --}}
                <div class="product-body">
                    <span class="nk-badge mb-2">{{ $product->category->name ?? '-' }}</span>
                    <h6 class="product-name">
                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                    </h6>
                    @if($product->description)
                    <p class="product-desc">{{ Str::limit($product->description, 60) }}</p>
                    @endif
                    <div class="product-footer">
                        <span class="product-price">{{ $product->formatted_price }}</span>
                        @auth
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity"   value="1">
                                <button class="product-add-btn" @if($product->stock===0) disabled @endif
                                        title="{{ $product->stock>0 ? 'Tambah ke keranjang' : 'Stok habis' }}">
                                    <i class="bi bi-{{ $product->stock>0 ? 'plus-lg' : 'x-lg' }}"></i>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="product-add-btn" title="Login untuk pesan">
                                <i class="bi bi-person"></i>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-5 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
    @else
    <div class="empty-state">
        <span>☕</span>
        <p>Menu sedang dipersiapkan. Pantau terus ya!</p>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
/* ── Category Filter ─────────────────────────── */
.category-filter {
    display: flex; gap: 8px; flex-wrap: wrap;
    margin-bottom: 36px;
}
.cat-pill {
    font-size: .78rem; font-weight: 600; letter-spacing: .5px;
    padding: 8px 18px; border-radius: 50px;
    border: 1.5px solid var(--border);
    color: var(--text-muted); background: #fff;
    text-decoration: none; transition: var(--transition);
    white-space: nowrap;
}
.cat-pill:hover, .cat-pill.active {
    background: var(--brown-rich); color: #fff;
    border-color: var(--brown-rich);
}

/* ── Product Cards ───────────────────────────── */
.product-card {
    background: #fff; border-radius: var(--radius-lg);
    border: 1px solid var(--border); overflow: hidden;
    transition: var(--transition);
    height: 100%;
    display: flex; flex-direction: column;
}
.product-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); }
.product-card--featured { border-color: var(--gold); }
.product-img-wrap {
    display: block; position: relative;
    height: 185px; overflow: hidden;
    background: var(--smoke); text-decoration: none;
    flex-shrink: 0;
}
.product-img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .5s ease;
}
.product-card:hover .product-img { transform: scale(1.06); }
.product-img-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, var(--cream-dark) 0%, var(--cream) 100%);
    font-size: 4rem;
}
.product-img-overlay {
    position: absolute; inset: 0;
    background: rgba(28,10,0,.45);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: var(--transition);
}
.product-card:hover .product-img-overlay { opacity: 1; }
.product-overlay-btn {
    background: rgba(255,255,255,.95);
    color: var(--brown-rich); font-size: .78rem; font-weight: 600;
    letter-spacing: .5px; padding: 8px 18px; border-radius: 50px;
    transform: translateY(8px); transition: var(--transition);
}
.product-card:hover .product-overlay-btn { transform: translateY(0); }
.product-badge-stock {
    position: absolute; top: 10px; left: 10px;
    font-size: .65rem; font-weight: 700; letter-spacing: .5px;
    text-transform: uppercase; padding: 4px 10px;
    border-radius: 50px;
    background: var(--caramel); color: #fff;
}
.product-badge-stock.sold-out { background: #374151; }
.product-body { padding: 14px 16px 16px; display: flex; flex-direction: column; flex: 1; }
.product-name {
    font-family: var(--font-serif);
    font-size: .98rem; font-weight: 600;
    margin: 4px 0 6px; flex: 1;
}
.product-name a { color: var(--text-dark); text-decoration: none; }
.product-name a:hover { color: var(--caramel); }
.product-desc {
    font-size: .77rem; color: var(--text-muted);
    line-height: 1.5; margin-bottom: 12px;
}
.product-footer {
    display: flex; align-items: center;
    justify-content: space-between; margin-top: auto;
}
.product-price {
    font-family: var(--font-serif);
    font-size: 1.05rem; font-weight: 700;
    color: var(--brown-rich);
}
.product-add-btn {
    width: 34px; height: 34px; border-radius: 50%;
    background: var(--brown-rich); color: #fff;
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; transition: var(--transition);
    text-decoration: none;
    flex-shrink: 0;
}
.product-add-btn:hover { background: var(--espresso); transform: scale(1.1); color:#fff; }
.product-add-btn:disabled { background: #ccc; cursor: not-allowed; }

/* ── Empty state ─────────────────────────────── */
.empty-state {
    text-align: center; padding: 60px 20px;
    color: var(--text-muted);
}
.empty-state span { font-size: 5rem; opacity: .25; display: block; margin-bottom: 12px; }

/* ── Responsive ──────────────────────────────── */
@media (max-width: 767px) {
    .product-img-wrap { height: 150px; }
}
</style>
@endpush

