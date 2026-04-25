@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<section style="background: linear-gradient(135deg, var(--nikalua-brown) 0%, var(--nikalua-dark) 100%); min-height: 480px;"
         class="d-flex align-items-center">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white">
                <span class="badge mb-3 px-3 py-2 rounded-pill" style="background:var(--nikalua-gold); color:var(--nikalua-dark);">
                    ☕ Premium Cafe Experience
                </span>
                <h1 class="display-4 fw-bold lh-sm mb-3">
                    Nikmati Secangkir<br>
                    <span style="color:var(--nikalua-gold);">Kebahagiaan</span>
                </h1>
                <p class="lead opacity-75 mb-4">
                    Kopi pilihan, makanan lezat, dan suasana nyaman hanya di Nikalua Cafe.
                    Pesan sekarang dan dapatkan pengiriman ke rumahmu.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('products.index') }}" class="btn btn-lg px-4 fw-semibold rounded-pill"
                       style="background:var(--nikalua-gold); color:var(--nikalua-dark);">
                        <i class="bi bi-grid me-2"></i>Lihat Menu
                    </a>
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-lg btn-outline-light px-4 fw-semibold rounded-pill">
                        Daftar Gratis
                    </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6 text-center d-none d-lg-block">
                <div style="font-size:10rem; line-height:1; filter:drop-shadow(0 10px 30px rgba(0,0,0,.3));">☕</div>
            </div>
        </div>
    </div>
</section>

{{-- Category Filter --}}
<section class="py-4" style="background:#fff; border-bottom: 1px solid #eee;">
    <div class="container">
        <div class="d-flex gap-2 flex-wrap justify-content-center">
            <a href="{{ route('products.index') }}"
               class="btn btn-sm rounded-pill {{ !request('category_id') ? 'btn-nikalua' : 'btn-outline-secondary' }}">
                Semua Menu
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category_id' => $cat->id]) }}"
               class="btn btn-sm rounded-pill {{ request('category_id') == $cat->id ? 'btn-nikalua' : 'btn-outline-secondary' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Featured Products --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Menu Pilihan</h2>
                <p class="text-muted mb-0">Hidangan terbaik dari dapur kami</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($products->count())
        <div class="row g-4">
            @foreach($products->take(8) as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                        <div class="bg-light d-flex align-items-center justify-content-center overflow-hidden"
                             style="height:180px;">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                     class="img-fluid w-100 h-100 object-fit-cover" alt="{{ $product->name }}">
                            @else
                                <span style="font-size:4rem;">☕</span>
                            @endif
                        </div>
                    </a>
                    <div class="card-body d-flex flex-column p-3">
                        <span class="badge mb-2 rounded-pill" style="background:#fdf0e0; color:var(--nikalua-brown); font-size:.7rem;">
                            {{ $product->category->name ?? '-' }}
                        </span>
                        <h6 class="fw-semibold mb-1 flex-grow-1">
                            <a href="{{ route('products.show', $product->slug) }}"
                               class="text-decoration-none text-dark">{{ $product->name }}</a>
                        </h6>
                        <p class="fw-bold mb-2" style="color:var(--nikalua-brown);">
                            {{ $product->formatted_price }}
                        </p>
                        @auth
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-sm btn-nikalua w-100 rounded-pill">
                                <i class="bi bi-cart-plus me-1"></i>Tambah
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary w-100 rounded-pill">
                            Login untuk pesan
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5 text-muted">
            <i class="bi bi-cup-hot display-4 d-block mb-3 opacity-25"></i>
            <p>Menu belum tersedia. Pantau terus ya!</p>
        </div>
        @endif
    </div>
</section>

{{-- Why Nikalua --}}
<section class="py-5" style="background: var(--nikalua-brown);">
    <div class="container">
        <h2 class="text-center fw-bold text-white mb-5">Mengapa Nikalua?</h2>
        <div class="row g-4 text-center text-white">
            @foreach([
                ['icon' => '🌿', 'title' => 'Bahan Premium',    'desc' => 'Biji kopi pilihan dan bahan segar setiap hari'],
                ['icon' => '🚀', 'title' => 'Pengiriman Cepat', 'desc' => 'Pesanan diantar langsung ke pintu rumahmu'],
                ['icon' => '💳', 'title' => 'Bayar Mudah',      'desc' => 'Transfer bank, e-wallet, atau tunai'],
                ['icon' => '⭐', 'title' => 'Kualitas Terjaga', 'desc' => 'Dijamin puas atau uang kembali'],
            ] as $item)
            <div class="col-6 col-md-3">
                <div class="p-4 rounded-4" style="background:rgba(255,255,255,.08);">
                    <div class="fs-1 mb-3">{{ $item['icon'] }}</div>
                    <h6 class="fw-bold">{{ $item['title'] }}</h6>
                    <p class="small opacity-75 mb-0">{{ $item['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .product-card { transition: transform .2s, box-shadow .2s; }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,.1) !important; }
    .object-fit-cover { object-fit: cover; }
</style>
@endpush