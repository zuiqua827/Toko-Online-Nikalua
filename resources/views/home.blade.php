@extends('layouts.app')
@section('title', 'Beranda')
@section('meta_title', 'Beranda')
@section('meta_description', 'Nikalua Cafe — Kopi specialty premium, dessert lezat, dan suasana nyaman. Pesan online dengan pengiriman cepat ke rumahmu.')

@section('content')

{{-- ═══════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════ --}}
<section class="hero-section" id="home">
    <div class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-pattern"></div>
    </div>
    <div class="container hero-content">
        <div class="row align-items-center min-vh-hero">
            <div class="col-lg-7 col-xl-6">
                <div class="hero-text" data-aos="fade-up">
                    <span class="hero-eyebrow">
                        <span class="hero-eyebrow-line"></span>
                        Premium Specialty Cafe
                        <span class="hero-eyebrow-line"></span>
                    </span>
                    <h1 class="hero-title">
                        Rasa yang<br>
                        <em>Menghangatkan</em><br>
                        Harimu
                    </h1>
                    <p class="hero-subtitle">
                        Setiap tegukan kopi kami adalah sebuah cerita — diseduh dengan cinta,
                        dari biji pilihan terbaik Nusantara, untuk memulai harimu dengan sempurna.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('products.index') }}" class="btn-gold">
                            <i class="bi bi-bag-heart"></i>
                            Pesan Sekarang
                        </a>
                        <a href="#menu" class="hero-link-btn">
                            <span class="hero-link-circle">
                                <i class="bi bi-arrow-down"></i>
                            </span>
                            Lihat Menu
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <span class="hero-stat-num">50+</span>
                            <span class="hero-stat-label">Menu Pilihan</span>
                        </div>
                        <div class="hero-stat-divider"></div>
                        <div class="hero-stat">
                            <span class="hero-stat-num">1K+</span>
                            <span class="hero-stat-label">Pelanggan Puas</span>
                        </div>
                        <div class="hero-stat-divider"></div>
                        <div class="hero-stat">
                            <span class="hero-stat-num">5★</span>
                            <span class="hero-stat-label">Rating Rata-rata</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-center align-items-center">
                <div class="hero-visual">
                    <div class="hero-cup-wrap">
                        <div class="hero-cup">☕</div>
                        <div class="hero-steam s1"></div>
                        <div class="hero-steam s2"></div>
                        <div class="hero-steam s3"></div>
                    </div>
                    <div class="hero-pill pill-1"><i class="bi bi-stars me-2"></i>Premium Blend</div>
                    <div class="hero-pill pill-2"><i class="bi bi-truck me-2"></i>Free Delivery</div>
                    <div class="hero-pill pill-3"><i class="bi bi-heart-fill me-2"></i>Made with Love</div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-scroll-hint">
        <span></span>
    </div>
</section>

{{-- ═══════════════════════════════════════════════
     MARQUEE STRIP
════════════════════════════════════════════════ --}}
<div class="marquee-strip">
    <div class="marquee-track">
        @foreach(['Specialty Coffee', 'Fresh Baked Goods', 'Premium Matcha', 'Artisan Latte', 'Cold Brew', 'Tiramisu', 'Signature Blend', 'Free Delivery'] as $item)
            <span class="marquee-item"><i class="bi bi-cup-hot-fill me-2"></i>{{ $item }}</span>
        @endforeach
        @foreach(['Specialty Coffee', 'Fresh Baked Goods', 'Premium Matcha', 'Artisan Latte', 'Cold Brew', 'Tiramisu', 'Signature Blend', 'Free Delivery'] as $item)
            <span class="marquee-item"><i class="bi bi-cup-hot-fill me-2"></i>{{ $item }}</span>
        @endforeach
    </div>
</div>

{{-- ═══════════════════════════════════════════════
     ABOUT SECTION
════════════════════════════════════════════════ --}}
<section class="about-section py-section reveal" id="about">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="about-visual-grid">
                    <div class="about-img-big">
                        <div class="about-img-placeholder big">
                            <span>☕</span>
                            <small>Barista Nikalua</small>
                        </div>
                    </div>
                    <div class="about-img-sm top-right">
                        <div class="about-img-placeholder sm">
                            <span>🌱</span>
                        </div>
                    </div>
                    <div class="about-img-sm bottom-left">
                        <div class="about-img-placeholder sm">
                            <span>🫘</span>
                        </div>
                    </div>
                    <div class="about-badge-float">
                        <div class="about-badge">
                            <span class="about-badge-num">5</span>
                            <span class="about-badge-text">Tahun<br>Berpengalaman</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <span class="section-label">Tentang Kami</span>
                <h2 class="section-title">
                    Lebih dari Sekadar<br>Secangkir Kopi
                </h2>
                <p class="section-sub mb-4">
                   Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                    Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
                    when an unknown printer took a galley of type and scrambled it to make a type specimen book.
                    It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </p>
                <p class="section-sub mb-5" style="max-width:none">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                    Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
                    when an unknown printer took a galley of type and scrambled it to make a type specimen book.
                    It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
                </p>

                <div class="about-values">
                    @foreach([
                        ['icon'=>'🌿','title'=>'100% Bahan Segar',    'desc'=>'Dipilih langsung dari petani lokal terpercaya'],
                        ['icon'=>'👨‍🍳','title'=>'Barista Berpengalaman','desc'=>'Terlatih dengan standar specialty coffee internasional'],
                        ['icon'=>'♻️','title'=>'Ramah Lingkungan',     'desc'=>'Kemasan eco-friendly dan program daur ulang aktif'],
                        ['icon'=>'🚀','title'=>'Pengiriman Cepat',      'desc'=>'Pesanan tiba segar dalam waktu yang di anjikan'],
                    ] as $v)
                    <div class="about-value-item">
                        <div class="about-value-icon">{{ $v['icon'] }}</div>
                        <div>
                            <p class="mb-0 fw-semibold" style="font-size:.9rem;color:var(--text-dark)">{{ $v['title'] }}</p>
                            <p class="mb-0" style="font-size:.8rem;color:var(--text-muted)">{{ $v['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════
     MENU HIGHLIGHT SECTION
════════════════════════════════════════════════ --}}
<section class="menu-section py-section reveal" id="menu" style="background:var(--smoke)">
    <div class="container">
        <div class="text-center mb-section-head">
            <span class="section-label">Menu Kami</span>
            <h2 class="section-title">Pilihan Menu Unggulan</h2>
            <p class="section-sub mx-auto">
                Dari kopi spesial hingga dessert premium — semua dibuat dengan bahan pilihan
                dan cinta yang tulus untuk memanjakan lidahmu.
            </p>
        </div>

        {{-- Category Filter --}}
        <div class="category-filter">
            <a href="{{ route('products.index') }}" class="cat-pill active">
                <i class="bi bi-grid-3x3-gap me-1"></i>Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category_id' => $cat->id]) }}" class="cat-pill">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>

        {{-- Products Grid --}}
        @if($products->count())
        <div class="row g-3 g-lg-4">
            @foreach($products->take(8) as $i => $product)
            <div class="col-6 col-md-4 col-xl-3">
                <div class="product-card {{ $i === 0 ? 'product-card--featured' : '' }}">
                    {{-- Image --}}
                    <a href="{{ route('products.show', $product->slug) }}" class="product-img-wrap">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="product-img" loading="lazy">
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
        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn-nikalua-ghost">
                Lihat Semua Menu <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        @else
        <div class="empty-state">
            <span>☕</span>
            <p>Menu sedang dipersiapkan. Pantau terus ya!</p>
        </div>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════════════════════
     EXPERIENCE / WHY US
════════════════════════════════════════════════ --}}
<section class="why-section py-section reveal">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="section-label">Pengalaman Nikalua</span>
                <h2 class="section-title">Mengapa Memilih Nikalua?</h2>
                <p class="section-sub mb-5">
                    Kami tidak hanya menjual kopi. Kami menghadirkan pengalaman —
                    dari aroma pertama hingga tegukan terakhir.
                </p>
                <a href="{{ route('products.index') }}" class="btn-nikalua">
                    <i class="bi bi-bag"></i>Pesan Sekarang
                </a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    @foreach([
                        ['icon'=>'bi-award-fill',        'color'=>'#D4A84B','title'=>'Kualitas Premium',      'desc'=>'Setiap produk melewati quality control ketat sebelum sampai ke tanganmu.'],
                        ['icon'=>'bi-truck',              'color'=>'#C4813A','title'=>'Pengiriman Terjamin',    'desc'=>'Pesanan dikemas rapi dan dikirim tepat waktu dalam kondisi sempurna.'],
                        ['icon'=>'bi-shield-check-fill',  'color'=>'#6B3522','title'=>'Pembayaran Aman',       'desc'=>'Transfer bank, e-wallet, dan COD — semua metode tersedia dengan aman.'],
                        ['icon'=>'bi-headset',            'color'=>'#9B5E3B','title'=>'Support 24/7',          'desc'=>'Tim kami siap membantu pertanyaan dan keluhan kapanpun kamu butuhkan.'],
                    ] as $item)
                    <div class="col-md-6">
                        <div class="why-card">
                            <div class="why-icon" style="background:{{ $item['color'] }}15;color:{{ $item['color'] }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </div>
                            <h6 class="why-title">{{ $item['title'] }}</h6>
                            <p class="why-desc">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════
     TESTIMONIALS
════════════════════════════════════════════════ --}}
<section class="testi-section py-section reveal" style="background:var(--espresso)">
    <div class="container">
        <div class="text-center mb-section-head">
            <span class="section-label" style="color:var(--gold-light)">Kata Mereka</span>
            <h2 class="section-title" style="color:#fff">Pelanggan Bicara</h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['name'=>'Rizki Pratama',   'role'=>'Coffee Enthusiast', 'text'=>'Kopi Susu Nikalua adalah yang terbaik yang pernah saya coba. Rasa karamelnya sempurna, tidak terlalu manis dan aromanya luar biasa!',     'star'=>5],
                ['name'=>'Sari Dewi',       'role'=>'Pelanggan Setia',   'text'=>'Sudah 2 tahun jadi pelanggan Nikalua. Kualitas selalu konsisten dan delivery selalu tepat waktu. Sangat recommended!',                     'star'=>5],
                ['name'=>'Ahmad Fauzi',     'role'=>'Food Blogger',      'text'=>'Tiramisu-nya incredible! Lapisan mascarpone-nya creamy dan kopi-nya kuat. Perfect dessert untuk menemani kerja dari rumah.',                'star'=>5],
                ['name'=>'Maya Sari',       'role'=>'Remote Worker',     'text'=>'Matcha Latte-nya beda banget dari cafe lain. Authentically matcha, tidak terlalu milky. Jadi langganan untuk work-from-home routine!',      'star'=>5],
            ] as $t)
            <div class="col-md-6 col-lg-3">
                <div class="testi-card">
                    <div class="testi-stars">
                        @for($s=0;$s<$t['star'];$s++)<i class="bi bi-star-fill"></i>@endfor
                    </div>
                    <p class="testi-text">"{{ $t['text'] }}"</p>
                    <div class="testi-author">
                        <div class="testi-avatar">{{ strtoupper(substr($t['name'],0,1)) }}</div>
                        <div>
                            <p class="mb-0 fw-semibold" style="font-size:.85rem;color:#fff">{{ $t['name'] }}</p>
                            <p class="mb-0" style="font-size:.75rem;color:rgba(250,240,230,.45)">{{ $t['role'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════
     CTA SECTION
════════════════════════════════════════════════ --}}
<section class="cta-section reveal">
    <div class="cta-bg"></div>
    <div class="container cta-content">
        <div class="cta-inner text-center">
            <span class="section-label" style="color:var(--gold-light)">Jangan Tunda Lagi</span>
            <h2 class="cta-title">Siap Menikmati Kopi Terbaik?</h2>
            <p class="cta-sub">
                Pesan sekarang dan rasakan pengalaman kopi premium langsung di rumahmu.
                Pengiriman gratis untuk setiap pesanan! 🚀
            </p>
            <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
                <a href="{{ route('products.index') }}" class="btn-gold">
                    <i class="bi bi-bag-heart-fill"></i>Order Now
                </a>
                @guest
                <a href="{{ route('register') }}" class="cta-outline-btn">
                    <i class="bi bi-person-plus me-1"></i>Daftar Gratis
                </a>
                @endguest
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>

/* ── Hero ─────────────────────────────────────── */
.hero-section {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: var(--espresso);
}
.hero-bg {
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 80% 60% at 70% 50%, rgba(107,53,34,.55) 0%, transparent 65%),
        radial-gradient(ellipse 50% 80% at 20% 80%, rgba(61,26,0,.7) 0%, transparent 60%),
        linear-gradient(135deg, #1C0A00 0%, #3D1A00 50%, #1C0A00 100%);
}
.hero-overlay {
    position: absolute; inset: 0;
    background: rgba(28,10,0,.25);
}
.hero-pattern {
    position: absolute; inset: 0;
    background-image: radial-gradient(circle, rgba(212,168,75,.06) 1px, transparent 1px);
    background-size: 36px 36px;
}
.hero-content { position: relative; z-index: 2; padding: 100px 0 80px; }
.hero-eyebrow {
    display: inline-flex; align-items: center; gap: 10px;
    font-size: .72rem; font-weight: 600; letter-spacing: 3px;
    text-transform: uppercase; color: var(--gold-light);
    margin-bottom: 18px;
}
.hero-eyebrow-line {
    display: inline-block; width: 24px; height: 1px;
    background: var(--gold);
}
.hero-title {
    font-family: var(--font-serif);
    font-size: clamp(2.6rem, 6vw, 4.5rem);
    font-weight: 700; color: #fff; line-height: 1.1;
    margin-bottom: 20px;
}
.hero-title em {
    font-style: italic; color: var(--gold);
}
.hero-subtitle {
    font-size: 1.05rem; color: rgba(250,240,230,.7);
    line-height: 1.8; max-width: 480px; margin-bottom: 36px;
}
.hero-actions {
    display: flex; align-items: center; gap: 24px; flex-wrap: wrap;
    margin-bottom: 48px;
}
.hero-link-btn {
    display: inline-flex; align-items: center; gap: 10px;
    color: rgba(250,240,230,.7); text-decoration: none;
    font-size: .83rem; font-weight: 500; letter-spacing: .5px;
    transition: var(--transition);
}
.hero-link-btn:hover { color: var(--gold); }
.hero-link-circle {
    width: 40px; height: 40px; border-radius: 50%;
    border: 1px solid rgba(212,168,75,.4);
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; color: var(--gold);
    transition: var(--transition);
}
.hero-link-btn:hover .hero-link-circle {
    background: var(--gold); color: var(--espresso);
}
.hero-stats {
    display: flex; align-items: center; gap: 28px; flex-wrap: wrap;
}
.hero-stat-num {
    display: block; font-family: var(--font-serif); font-size: 1.6rem;
    font-weight: 700; color: var(--gold); line-height: 1;
}
.hero-stat-label {
    display: block; font-size: .72rem; font-weight: 500;
    letter-spacing: 1px; text-transform: uppercase;
    color: rgba(250,240,230,.5);
}
.hero-stat-divider {
    width: 1px; height: 36px;
    background: rgba(212,168,75,.2);
}

/* Hero Visual */
.hero-visual {
    position: relative;
    width: 400px; height: 400px;
    display: flex; align-items: center; justify-content: center;
}
.hero-cup-wrap { position: relative; text-align: center; }
.hero-cup {
    font-size: 9rem; line-height: 1;
    filter: drop-shadow(0 20px 40px rgba(212,168,75,.3));
    animation: floatCup 4s ease-in-out infinite;
}
@keyframes floatCup {
    0%,100%{ transform:translateY(0) rotate(-3deg) }
    50%    { transform:translateY(-14px) rotate(3deg) }
}
.hero-steam {
    position: absolute; bottom: calc(100% + 4px);
    width: 4px; border-radius: 4px;
    background: linear-gradient(to top, rgba(255,255,255,.4), transparent);
    animation: steam 2.5s ease-in-out infinite;
}
.s1{ left:38%; height:40px; animation-delay:0s }
.s2{ left:50%; height:55px; animation-delay:.4s }
.s3{ left:62%; height:35px; animation-delay:.8s }
@keyframes steam{
    0%   { opacity:0; transform:scaleX(1) translateY(0) }
    50%  { opacity:.8 }
    100% { opacity:0; transform:scaleX(1.5) translateY(-28px) }
}
.hero-pill {
    position: absolute;
    background: rgba(255,255,255,.08); backdrop-filter:blur(8px);
    border: 1px solid rgba(212,168,75,.25);
    border-radius: 50px;
    padding: 8px 16px;
    font-size: .78rem; font-weight: 500;
    color: rgba(250,240,230,.85);
    white-space: nowrap;
    animation: floatPill 3.5s ease-in-out infinite;
}
.pill-1{ top: 5%;   right: -10%; animation-delay:0s }
.pill-2{ bottom: 20%; left: -15%; animation-delay:.8s }
.pill-3{ top: 45%;  right: -12%; animation-delay:1.4s }
@keyframes floatPill{
    0%,100%{ transform:translateY(0) }
    50%    { transform:translateY(-6px) }
}
.hero-scroll-hint {
    position: absolute; bottom: 28px; left: 50%;
    transform: translateX(-50%);
    display: flex; flex-direction: column; align-items: center;
}
.hero-scroll-hint span {
    width: 24px; height: 38px;
    border: 1.5px solid rgba(212,168,75,.35);
    border-radius: 12px;
    position: relative;
    display: block;
}
.hero-scroll-hint span::after {
    content:''; position: absolute;
    width: 4px; height: 8px;
    background: var(--gold);
    border-radius: 2px;
    top: 5px; left: 50%; transform: translateX(-50%);
    animation: scrollDot 2s ease-in-out infinite;
}
@keyframes scrollDot{
    0%  { opacity:1; transform:translateX(-50%) translateY(0)  }
    100%{ opacity:0; transform:translateX(-50%) translateY(14px) }
}

/* ── Marquee ─────────────────────────────────── */
.marquee-strip {
    background: linear-gradient(135deg, var(--caramel), var(--brown-rich));
    padding: 14px 0; overflow: hidden;
}
.marquee-track {
    display: flex; gap: 0;
    animation: marquee 28s linear infinite;
    width: max-content;
}
.marquee-item {
    font-size: .75rem; font-weight: 600; letter-spacing: 1.5px;
    text-transform: uppercase; color: rgba(255,255,255,.85);
    padding: 0 28px; white-space: nowrap;
    border-right: 1px solid rgba(255,255,255,.15);
}
@keyframes marquee{ from{transform:translateX(0)} to{transform:translateX(-50%)} }

/* ── Section helpers ──────────────────────────── */
.py-section { padding: 90px 0; }
.mb-section-head { margin-bottom: 52px; }

/* ── About ───────────────────────────────────── */
.about-visual-grid {
    position: relative;
    height: 460px;
}
.about-img-placeholder {
    border-radius: var(--radius-lg);
    background: linear-gradient(135deg, var(--cream-dark), var(--cream));
    border: 1px solid var(--border);
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 8px;
}
.about-img-placeholder.big { font-size: 4rem; }
.about-img-placeholder.big small {
    font-size: .72rem; font-weight: 600; letter-spacing: 1px;
    text-transform: uppercase; color: var(--text-muted);
    font-family: var(--font-sans);
}
.about-img-placeholder.sm { font-size: 2.5rem; }
.about-img-big {
    position: absolute; top: 0; left: 0;
    width: 70%; height: 80%;
}
.about-img-big .about-img-placeholder { width: 100%; height: 100%; }
.about-img-sm {
    position: absolute;
    width: 42%; height: 42%;
}
.about-img-sm .about-img-placeholder { width: 100%; height: 100%; }
.top-right  { top: 5%; right: 0; }
.bottom-left{ bottom: 0; left: 10%; }
.about-badge-float {
    position: absolute; bottom: 12%; right: -8%;
}
.about-badge {
    background: var(--brown-rich);
    color: #fff; border-radius: var(--radius-md);
    padding: 16px 20px; text-align: center;
    box-shadow: var(--shadow-md);
}
.about-badge-num {
    display: block; font-family: var(--font-serif);
    font-size: 2rem; font-weight: 700; color: var(--gold); line-height: 1;
}
.about-badge-text {
    font-size: .72rem; color: rgba(255,255,255,.7);
    letter-spacing: .5px; line-height: 1.4;
}
.about-values {
    display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
}
.about-value-item {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 14px; border-radius: var(--radius-md);
    background: var(--cream); border: 1px solid var(--border);
}
.about-value-icon {
    font-size: 1.3rem; width: 40px; height: 40px;
    border-radius: 10px; background: var(--cream-dark);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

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

/* ── Why Section ─────────────────────────────── */
.why-card {
    padding: 24px; border-radius: var(--radius-lg);
    background: var(--cream); border: 1px solid var(--border);
    transition: var(--transition); height: 100%;
}
.why-card:hover { box-shadow: var(--shadow-sm); transform: translateY(-3px); }
.why-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; margin-bottom: 14px;
}
.why-title { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; }
.why-desc  { font-size: .82rem; color: var(--text-muted); line-height: 1.6; margin: 0; }

/* ── Testimonials ────────────────────────────── */
.testi-card {
    background: rgba(255,255,255,.05); border: 1px solid rgba(212,168,75,.15);
    border-radius: var(--radius-lg); padding: 28px;
    transition: var(--transition); height: 100%;
}
.testi-card:hover { background: rgba(255,255,255,.08); }
.testi-stars { color: var(--gold); font-size: .85rem; margin-bottom: 14px; gap:2px; display:flex; }
.testi-text {
    font-family: var(--font-serif); font-style: italic;
    font-size: .92rem; color: rgba(250,240,230,.75);
    line-height: 1.7; margin-bottom: 20px;
}
.testi-author { display: flex; align-items: center; gap: 12px; }
.testi-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, var(--caramel), var(--brown-rich));
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; color: #fff; font-size: .9rem;
    flex-shrink: 0;
}

/* ── CTA ──────────────────────────────────────── */
.cta-section {
    position: relative; padding: 90px 0;
    background: linear-gradient(135deg, var(--brown-deep) 0%, var(--brown-rich) 100%);
    overflow: hidden;
}
.cta-bg {
    position: absolute; inset: 0;
    background-image: radial-gradient(circle, rgba(212,168,75,.08) 1px, transparent 1px);
    background-size: 32px 32px;
}
.cta-content { position: relative; z-index: 2; }
.cta-inner { max-width: 620px; margin: 0 auto; }
.cta-title {
    font-family: var(--font-serif);
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    color: #fff; font-weight: 700; margin: 8px 0 16px;
}
.cta-sub {
    font-size: 1rem; color: rgba(255,255,255,.7); line-height: 1.75;
}
.cta-outline-btn {
    display: inline-flex; align-items: center; gap: 6px;
    border: 1.5px solid rgba(255,255,255,.4);
    color: rgba(255,255,255,.85); border-radius: 50px;
    padding: 14px 32px; font-size: .88rem; font-weight: 600;
    letter-spacing: .5px; text-decoration: none;
    transition: var(--transition);
}
.cta-outline-btn:hover {
    background: rgba(255,255,255,.1);
    border-color: rgba(255,255,255,.7);
    color: #fff;
}

/* ── Empty state ─────────────────────────────── */
.empty-state {
    text-align: center; padding: 60px 20px;
    color: var(--text-muted);
}
.empty-state span { font-size: 5rem; opacity: .25; display: block; margin-bottom: 12px; }

/* ── Responsive ──────────────────────────────── */
@media (max-width: 991px) {
    .hero-stats     { gap: 16px; }
    .about-visual-grid { height: 320px; }
    .about-values   { grid-template-columns: 1fr; }
}
@media (max-width: 767px) {
    .hero-content   { padding: 80px 0 60px; }
    .hero-actions   { gap: 14px; }
    .hero-stats     { display: none; }
    .py-section     { padding: 60px 0; }
    .product-img-wrap { height: 150px; }
}
</style>
@endpush