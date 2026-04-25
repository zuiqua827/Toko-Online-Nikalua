@extends('layouts.app')
@section('title', 'Menu Kami')

@section('content')

{{-- Page Header --}}
<div class="products-header">
    <div class="products-header-bg"></div>
    <div class="container products-header-content">
        <span class="section-label" style="color:var(--gold-light)">Specialty Cafe</span>
        <h1 class="products-header-title">Menu Nikalua</h1>
        <p class="products-header-sub">
            Dari espresso klasik hingga dessert premium — semua tersedia untuk memanjakan harimu.
        </p>
    </div>
</div>

<div class="container py-5">

    {{-- Search & Filter Bar --}}
    <div class="filter-bar">
        <form action="{{ route('products.index') }}" method="GET" class="filter-form">
            <div class="filter-search">
                <i class="bi bi-search filter-search-icon"></i>
                <input type="text" name="search" class="filter-input"
                       placeholder="Cari menu favorit kamu..."
                       value="{{ $filters['search'] ?? '' }}">
                @if(!empty($filters['search']))
                    <a href="{{ route('products.index') }}" class="filter-clear">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
            <select name="category_id" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                            {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn-nikalua">
                <i class="bi bi-funnel"></i>Filter
            </button>
        </form>
    </div>

    {{-- Category Pills --}}
    <div class="d-flex gap-2 flex-wrap mb-4">
        <a href="{{ route('products.index') }}"
           class="cat-pill-sm {{ empty($filters['category_id']) && empty($filters['search']) ? 'active' : '' }}">
            Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('products.index', ['category_id' => $cat->id]) }}"
           class="cat-pill-sm {{ ($filters['category_id'] ?? '') == $cat->id ? 'active' : '' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>

    {{-- Results info --}}
    @if(!empty($filters['search']) || !empty($filters['category_id']))
    <div class="search-info mb-4">
        <i class="bi bi-info-circle me-2"></i>
        Menampilkan <strong>{{ $products->total() }}</strong> hasil
        @if(!empty($filters['search']))
            untuk pencarian "<strong>{{ $filters['search'] }}</strong>"
        @endif
        @if(!empty($filters['category_id']))
            @php $selectedCat = $categories->find($filters['category_id']) @endphp
            @if($selectedCat) dalam kategori "<strong>{{ $selectedCat->name }}</strong>" @endif
        @endif
    </div>
    @endif

    {{-- Grid --}}
    @if($products->count())
    <div class="row g-3 g-lg-4">
        @foreach($products as $product)
        <div class="col-6 col-md-4 col-xl-3">
            <div class="product-card-v2">
                {{-- Image --}}
                <a href="{{ route('products.show', $product->slug) }}" class="pcv2-img-wrap">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="pcv2-img">
                    @else
                        <div class="pcv2-img-placeholder"><span>☕</span></div>
                    @endif
                    <div class="pcv2-overlay">
                        <span class="pcv2-overlay-btn"><i class="bi bi-eye me-1"></i>Detail</span>
                    </div>
                    @if($product->stock === 0)
                        <span class="pcv2-badge sold-out">Habis</span>
                    @elseif($product->stock <= 5)
                        <span class="pcv2-badge low-stock">Terbatas</span>
                    @endif
                </a>

                {{-- Body --}}
                <div class="pcv2-body">
                    <span class="nk-badge mb-2 d-inline-block">{{ $product->category->name ?? '-' }}</span>
                    <h6 class="pcv2-name">
                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                    </h6>
                    @if($product->description)
                        <p class="pcv2-desc">{{ Str::limit($product->description, 65) }}</p>
                    @endif
                    <div class="pcv2-footer">
                        <span class="pcv2-price">{{ $product->formatted_price }}</span>
                        @auth
                            <form action="{{ route('cart.add') }}" method="POST" class="d-flex align-items-center gap-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number" name="quantity" value="1" min="1"
                                       max="{{ $product->stock }}"
                                       class="pcv2-qty" @if($product->stock===0) disabled @endif>
                                <button class="pcv2-add-btn" @if($product->stock===0) disabled @endif>
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="pcv2-add-btn" title="Login dulu">
                                <i class="bi bi-lock"></i>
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
        {{ $products->withQueryString()->links('vendor.pagination.nikalua') }}
    </div>

    @else
    <div class="empty-products">
        <div class="empty-products-icon">☕</div>
        <h5>Menu tidak ditemukan</h5>
        <p class="text-muted">Coba kata kunci atau kategori lain.</p>
        <a href="{{ route('products.index') }}" class="btn-nikalua mt-2">Reset Filter</a>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
/* Header */
.products-header {
    position: relative; background: var(--espresso);
    padding: 64px 0 52px; overflow: hidden;
}
.products-header-bg {
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 60% 80% at 80% 50%, rgba(107,53,34,.5) 0%, transparent 60%),
        radial-gradient(ellipse 40% 60% at 10% 80%, rgba(61,26,0,.6) 0%, transparent 50%);
    background-size: 30px 30px;
}
.products-header-bg::after {
    content:'';position:absolute;inset:0;
    background-image:radial-gradient(circle,rgba(212,168,75,.06) 1px,transparent 1px);
    background-size:28px 28px;
}
.products-header-content { position: relative; z-index: 2; }
.products-header-title {
    font-family: var(--font-serif);
    font-size: clamp(2rem, 5vw, 3.2rem);
    color: #fff; font-weight: 700; margin: 8px 0 14px;
}
.products-header-sub {
    font-size: 1rem; color: rgba(250,240,230,.65);
    max-width: 480px; line-height: 1.7;
}

/* Filter bar */
.filter-bar {
    background: #fff; border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    padding: 16px 20px; margin-bottom: 24px;
}
.filter-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
.filter-search {
    position: relative; flex: 1; min-width: 200px;
}
.filter-search-icon {
    position: absolute; left: 14px; top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted); font-size: .9rem;
    pointer-events: none;
}
.filter-input {
    width: 100%; padding: 10px 14px 10px 38px;
    border: 1.5px solid var(--border); border-radius: var(--radius-sm);
    font-size: .9rem; color: var(--text-dark);
    background: var(--cream-light);
    transition: var(--transition);
}
.filter-input:focus {
    outline: none; border-color: var(--caramel);
    box-shadow: 0 0 0 3px rgba(196,129,58,.1);
    background: #fff;
}
.filter-clear {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted); font-size: .8rem;
    text-decoration: none; transition: var(--transition);
}
.filter-clear:hover { color: var(--brown-rich); }
.filter-select {
    padding: 10px 36px 10px 14px; min-width: 160px;
    border: 1.5px solid var(--border); border-radius: var(--radius-sm);
    font-size: .88rem; color: var(--text-dark);
    background: var(--cream-light);
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%238B6355' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 12px center;
    cursor: pointer; transition: var(--transition);
}
.filter-select:focus { outline: none; border-color: var(--caramel); }

/* Cat pills small */
.cat-pill-sm {
    font-size: .75rem; font-weight: 600; letter-spacing: .3px;
    padding: 6px 14px; border-radius: 50px;
    border: 1.5px solid var(--border);
    color: var(--text-muted); background: #fff;
    text-decoration: none; transition: var(--transition);
}
.cat-pill-sm:hover, .cat-pill-sm.active {
    background: var(--brown-rich); color: #fff;
    border-color: var(--brown-rich);
}

/* Search info */
.search-info {
    font-size: .85rem; color: var(--text-muted);
    padding: 10px 16px; border-radius: var(--radius-sm);
    background: var(--cream); border: 1px solid var(--border);
}

/* Product card v2 */
.product-card-v2 {
    background: #fff; border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    overflow: hidden; transition: var(--transition);
    display: flex; flex-direction: column; height: 100%;
}
.product-card-v2:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
.pcv2-img-wrap {
    display: block; position: relative;
    height: 190px; overflow: hidden;
    background: var(--smoke); text-decoration: none;
    flex-shrink: 0;
}
.pcv2-img { width:100%; height:100%; object-fit:cover; transition:transform .5s ease; }
.product-card-v2:hover .pcv2-img { transform: scale(1.07); }
.pcv2-img-placeholder {
    width:100%; height:100%;
    display:flex; align-items:center; justify-content:center;
    background:linear-gradient(135deg,var(--cream-dark),var(--cream));
    font-size:3.5rem;
}
.pcv2-overlay {
    position:absolute; inset:0;
    background:rgba(28,10,0,.45);
    display:flex; align-items:center; justify-content:center;
    opacity:0; transition:var(--transition);
}
.product-card-v2:hover .pcv2-overlay { opacity:1; }
.pcv2-overlay-btn {
    background:rgba(255,255,255,.95); color:var(--brown-rich);
    font-size:.77rem; font-weight:600; padding:8px 18px; border-radius:50px;
    transform:translateY(8px); transition:var(--transition);
}
.product-card-v2:hover .pcv2-overlay-btn { transform:translateY(0); }
.pcv2-badge {
    position:absolute; top:10px; left:10px;
    font-size:.63rem; font-weight:700; letter-spacing:.5px; text-transform:uppercase;
    padding:4px 10px; border-radius:50px;
}
.pcv2-badge.sold-out { background:#374151; color:#fff; }
.pcv2-badge.low-stock { background:var(--caramel); color:#fff; }
.pcv2-body { padding:14px 15px 16px; display:flex; flex-direction:column; flex:1; }
.pcv2-name {
    font-family:var(--font-serif); font-size:.97rem; font-weight:600;
    margin:4px 0 6px; flex:1;
}
.pcv2-name a { color:var(--text-dark); text-decoration:none; }
.pcv2-name a:hover { color:var(--caramel); }
.pcv2-desc { font-size:.76rem; color:var(--text-muted); line-height:1.5; margin-bottom:12px; }
.pcv2-footer { display:flex; align-items:center; justify-content:space-between; margin-top:auto; gap:8px; }
.pcv2-price { font-family:var(--font-serif); font-size:1.05rem; font-weight:700; color:var(--brown-rich); }
.pcv2-qty {
    width:44px; padding:4px 6px; text-align:center;
    border:1.5px solid var(--border); border-radius:6px;
    font-size:.8rem; color:var(--text-dark); background:var(--cream-light);
}
.pcv2-qty:focus { outline:none; border-color:var(--caramel); }
.pcv2-add-btn {
    width:34px; height:34px; border-radius:50%;
    background:var(--brown-rich); color:#fff;
    border:none; cursor:pointer; display:flex;
    align-items:center; justify-content:center;
    font-size:.88rem; transition:var(--transition);
    text-decoration:none; flex-shrink:0;
}
.pcv2-add-btn:hover { background:var(--espresso); color:#fff; transform:scale(1.1); }
.pcv2-add-btn:disabled { background:#d1d5db; cursor:not-allowed; }

/* Empty */
.empty-products {
    text-align:center; padding:80px 20px; color:var(--text-muted);
}
.empty-products-icon { font-size:5rem; opacity:.2; margin-bottom:16px; }
.empty-products h5 { font-family:var(--font-serif); color:var(--text-dark); }
</style>
@endpush