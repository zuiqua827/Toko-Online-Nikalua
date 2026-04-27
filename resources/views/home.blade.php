@extends('layouts.app')
@section('title', 'Nikalua Cafe - Where Every Cup Tells a Story')
@section('meta_title', 'Nikalua Cafe')
@section('meta_description', 'Landing page Nikalua Cafe dengan nuansa hangat, menu unggulan, testimoni pelanggan, dan akses cepat ke semua produk.')

@php
    $assets = [
        'beans' => asset('assets/landing/Coffe%20Seeds.png'),
        'bag' => asset('assets/landing/Photo%20Hero%20Section%201.png'),
        'cup' => asset('assets/landing/Photo%20Hero%20Section%202.png'),
        'aboutLarge' => asset('assets/landing/Group%20Photo%201.png'),
        'aboutMedium' => asset('assets/landing/Group%20Photo%202.png'),
        'aboutSmall' => asset('assets/landing/Group%20Photo%203.png'),
    ];

    $homeTestimonials = $testimonials->count()
        ? $testimonials
        : collect([
            (object) [
                'rating' => 5,
                'comment' => 'Kopi Susu Nikalua adalah yang terbaik pernah saya coba, rasa karamelnya seimbang dan aromanya nyaman.',
                'user' => (object) ['name' => 'Rizki Pratama'],
                'product' => (object) ['name' => 'Kopi Susu Nikalua'],
            ],
            (object) [
                'rating' => 5,
                'comment' => 'Suasana, rasa, dan pelayanan semuanya terasa premium. Menu non-kopinya juga enak banget.',
                'user' => (object) ['name' => 'Nadia Putri'],
                'product' => (object) ['name' => 'Brown Sugar Milk Tea'],
            ],
            (object) [
                'rating' => 5,
                'comment' => 'Dessert dan kopinya punya karakter yang kuat. Cocok untuk nongkrong maupun pesan ke rumah.',
                'user' => (object) ['name' => 'Farhan Akbar'],
                'product' => (object) ['name' => 'Tiramisu Latte'],
            ],
        ]);

    $categoryIcon = static function (?string $name): string {
        $name = \Illuminate\Support\Str::lower($name ?? '');

        return match (true) {
            \Illuminate\Support\Str::contains($name, ['kopi', 'coffee', 'espresso', 'latte']) => 'cup-hot',
            \Illuminate\Support\Str::contains($name, ['non', 'tea', 'milk', 'shake', 'jus']) => 'cup-straw',
            \Illuminate\Support\Str::contains($name, ['dessert', 'cake', 'pastry']) => 'cake2',
            \Illuminate\Support\Str::contains($name, ['snack', 'cemilan']) => 'cookie',
            \Illuminate\Support\Str::contains($name, ['makanan', 'main']) => 'egg-fried',
            default => 'grid-3x3-gap',
        };
    };
@endphp

@section('content')
<section class="landing-hero">
    <div class="container">
        <div class="landing-hero__inner">
            <div class="landing-hero__copy reveal is-visible">
                <span class="landing-hero__eyebrow"><span></span><i class="bi bi-cup-hot"></i>Nikalua Cafe</span>
                <h1>Where Every Cup Tells a Story</h1>
                <p>Cozy place, great coffee, good vibes. Semua rasa favoritmu hadir dengan nuansa hangat ala Nikalua.</p>

                <div class="landing-hero__actions">
                    <a href="{{ route('products.index') }}" class="btn-nikalua">
                        <i class="bi bi-bag-check"></i>Pesan Sekarang
                    </a>
                    <a href="#menu" class="btn-nikalua-ghost">
                        <i class="bi bi-grid-3x3-gap"></i>Lihat Menu
                    </a>
                </div>

                <div class="landing-hero__stats">
                    <div>
                        <i class="bi bi-journal-richtext"></i>
                        <strong>{{ number_format($heroStats['available_products']) }}+</strong>
                        <span>Menu aktif</span>
                    </div>
                    <div>
                        <i class="bi bi-bag-heart"></i>
                        <strong>{{ number_format($heroStats['completed_orders']) }}+</strong>
                        <span>Pesanan selesai</span>
                    </div>
                    <div>
                        <i class="bi bi-people"></i>
                        <strong>{{ number_format($heroStats['customers']) }}+</strong>
                        <span>Pelanggan setia</span>
                    </div>
                </div>
            </div>

            <div class="landing-hero__visual reveal is-visible">
                <div class="landing-hero__beans" style="background-image: url('{{ $assets['beans'] }}');"></div>
                <img src="{{ $assets['cup'] }}" alt="Secangkir kopi Nikalua" class="landing-hero__cup">
                <img src="{{ $assets['bag'] }}" alt="Kemasan kopi Nikalua" class="landing-hero__bag">
            </div>
        </div>
    </div>
    <div class="landing-fade landing-fade--hero"></div>
</section>

<section class="landing-about" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="landing-about__collage">
                    <div class="landing-about__frame landing-about__frame--lg">
                        <img src="{{ $assets['aboutLarge'] }}" alt="Interior cafe Nikalua">
                    </div>
                    <div class="landing-about__frame landing-about__frame--md">
                        <img src="{{ $assets['aboutMedium'] }}" alt="Mesin kopi Nikalua">
                    </div>
                    <div class="landing-about__frame landing-about__frame--sm">
                        <img src="{{ $assets['aboutSmall'] }}" alt="Kopi dituangkan ke cangkir">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="section-label" style="color: #ffcf9e;"><i class="bi bi-info-circle"></i>Tentang Kami</span>
                <h2 class="landing-about__title">Lebih Dari Sekedar Kopi</h2>
                <p class="landing-about__text">
                    Nikalua dibangun dari kecintaan pada rasa, aroma, dan momen santai yang hadir dari secangkir kopi yang diracik dengan serius.
                    Kami menggabungkan bahan pilihan, barista yang teliti, dan suasana hangat agar setiap kunjungan terasa akrab dan berkesan.
                </p>
                <p class="landing-about__text mb-0">
                    Dari espresso pagi hari sampai dessert favorit untuk soremu, semua kami hadirkan dengan pendekatan yang sederhana: rasa harus jujur, pengalaman harus nyaman.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="landing-menu" id="menu">
    <div class="container">
        <div class="landing-section-head text-center">
            <span class="section-label"><i class="bi bi-grid-3x3-gap"></i>Menu Kami</span>
            <h2 class="section-title">Pilihan Menu Unggulan</h2>
            <p class="section-sub mx-auto">
                Dari kopi spesial hingga dessert premium, semua dibuat dengan bahan pilihan dan rasa yang konsisten.
            </p>
        </div>

        <div class="landing-menu__tabs">
            <a href="{{ route('home') }}#menu" class="landing-menu__tab {{ !$selectedCategory ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i>Semua
            </a>
            @foreach($categories as $category)
                <a href="{{ route('home', ['category_id' => $category->id]) }}#menu" class="landing-menu__tab {{ $selectedCategory === $category->id ? 'active' : '' }}">
                    <i class="bi bi-{{ $categoryIcon($category->name) }}"></i>{{ $category->name }}
                </a>
            @endforeach
        </div>

        @if($products->count())
            <div class="landing-menu__grid">
                @foreach($products as $product)
                    <article class="landing-menu-card">
                        <a href="{{ route('products.show', $product->slug) }}" class="landing-menu-card__media">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <span><i class="bi bi-cup-hot"></i></span>
                            @endif
                        </a>
                        <div class="landing-menu-card__body">
                            <span class="landing-menu-card__category">
                                <i class="bi bi-{{ $categoryIcon($product->category->name ?? null) }}"></i>
                                <span>{{ $product->category->name ?? 'Menu' }}</span>
                            </span>
                            <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($product->description ?: 'Menu favorit dengan rasa hangat khas Nikalua.', 92) }}</p>
                            <div class="landing-menu-card__footer">
                                <strong>{{ $product->formatted_price }}</strong>
                                @auth
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="landing-menu-card__button" @if($product->stock === 0) disabled @endif>
                                            <i class="bi bi-{{ $product->stock === 0 ? 'x-lg' : 'cart-plus' }}"></i>
                                            {{ $product->stock === 0 ? 'Habis' : 'Pesan' }}
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="landing-menu-card__button">
                                        <i class="bi bi-box-arrow-in-right"></i>Pesan
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="landing-menu__more">
                <a href="{{ route('products.index') }}" class="btn-nikalua-ghost">
                    <i class="bi bi-arrow-right-circle"></i>Lihat Semua Menu
                </a>
            </div>
        @else
            <div class="landing-empty">
                <div class="landing-empty__icon"><i class="bi bi-cup-hot"></i></div>
                <h3>Menu sedang dipersiapkan</h3>
                <p>Pilih kategori lain atau buka katalog lengkap untuk melihat menu yang tersedia.</p>
            </div>
        @endif
    </div>
</section>

<section class="landing-proof">
    <div class="landing-fade landing-fade--soft"></div>
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                <span class="landing-proof__label"><i class="bi bi-stars me-2"></i>Pengalaman Nikalua</span>
                <h2>Mengapa Memilih Nikalua?</h2>
                <p>
                    Kami tidak hanya menjual kopi. Kami menghadirkan pengalaman, dari aroma pertama sampai tegukan terakhir,
                    dengan kualitas bahan yang terasa sejak pesanan datang.
                </p>
                <a href="{{ route('products.index') }}" class="btn-nikalua">
                    <i class="bi bi-bag-check"></i>Pesan Sekarang
                </a>
            </div>
            <div class="col-lg-7">
                <div class="landing-proof__grid">
                    @foreach([
                        ['icon' => 'bi-gem', 'title' => 'Kualitas Premium', 'text' => 'Setiap menu melewati quality control sebelum sampai ke tangan pelanggan.'],
                        ['icon' => 'bi-heart', 'title' => 'Racikan Penuh Rasa', 'text' => 'Profil rasa dibuat seimbang agar tetap nyaman dinikmati kapan saja.'],
                        ['icon' => 'bi-truck', 'title' => 'Pengiriman Cepat', 'text' => 'Pesanan dikirim dengan penanganan yang menjaga suhu dan kualitas.'],
                        ['icon' => 'bi-stars', 'title' => 'Suasana Hangat', 'text' => 'Desain, menu, dan pelayanan dirancang untuk memberi pengalaman yang berkesan.'],
                    ] as $feature)
                        <div class="landing-proof-card">
                            <i class="bi {{ $feature['icon'] }}"></i>
                            <h3>{{ $feature['title'] }}</h3>
                            <p>{{ $feature['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-testimonials" id="ulasan">
    <div class="container">
        <div class="landing-section-head text-center">
            <span class="section-label" style="color: #ffcf9e;"><i class="bi bi-chat-quote"></i>Kata Mereka</span>
            <h2 class="section-title" style="color: #ffffff;">Pelanggan Bicara</h2>
        </div>

        <div class="row g-4">
            @foreach($homeTestimonials as $review)
                <div class="col-md-6 col-lg-4">
                    <article class="landing-testimonial-card">
                        <div class="landing-testimonial-card__quote"><i class="bi bi-quote"></i></div>
                        <div class="landing-testimonial-card__stars">
                            @for($star = 0; $star < (int) $review->rating; $star++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                        </div>
                        <p>"{{ \Illuminate\Support\Str::limit($review->comment, 150) }}"</p>
                        <div class="landing-testimonial-card__author">
                            <span>{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                            <div>
                                <strong>{{ $review->user->name }}</strong>
                                <small>{{ $review->product?->name ?? 'Pelanggan setia' }}</small>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="landing-cta">
    <div class="container text-center">
        <span class="section-label" style="color: #ffcf9e;"><i class="bi bi-alarm"></i>Jangan Tunda Lagi</span>
        <h2>Siap Menikmati Kopi Terbaik?</h2>
        <p>Pesan sekarang dan rasakan pengalaman kopi premium langsung di rumahmu. Pengiriman gratis untuk setiap pesanan.</p>
        <div class="landing-cta__actions">
            <a href="{{ route('products.index') }}" class="btn-nikalua">
                <i class="bi bi-bag-check"></i>Order Now
            </a>
            @guest
                <a href="{{ route('register') }}" class="btn-nikalua-ghost">
                    <i class="bi bi-person-plus"></i>Daftar Gratis
                </a>
            @endguest
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.landing-hero {
    position: relative;
    padding: 34px 0 90px;
    background: linear-gradient(180deg, #ffffff 0%, #fffdf9 72%, transparent 100%);
}
.landing-hero__inner {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(420px, 520px);
    align-items: center;
    gap: 46px;
    min-height: 620px;
}
.landing-hero__copy {
    max-width: 560px;
}
.landing-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
    font-family: var(--font-display);
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--coffee-900);
}
.landing-hero__eyebrow span {
    width: 44px;
    height: 2px;
    background: var(--coffee-900);
    border-radius: 999px;
}
.landing-hero h1 {
    margin-bottom: 18px;
    font-size: clamp(3rem, 6vw, 4.55rem);
    font-weight: 800;
    line-height: 1.05;
}
.landing-hero p {
    max-width: 500px;
    margin-bottom: 28px;
    font-size: 1.18rem;
    line-height: 1.8;
    color: var(--stone-600);
}
.landing-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 38px;
}
.landing-hero__stats {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
}
.landing-hero__stats div {
    min-width: 138px;
    padding: 14px 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, 0.88);
    border: 1px solid var(--line);
    box-shadow: var(--shadow-sm);
}
.landing-hero__stats i {
    display: inline-flex;
    margin-bottom: 8px;
    font-size: 1rem;
    color: var(--orange-500);
}
.landing-hero__stats strong {
    display: block;
    margin-bottom: 4px;
    font-family: var(--font-display);
    font-size: 1.38rem;
}
.landing-hero__stats span {
    font-size: 0.84rem;
    font-weight: 600;
    color: var(--stone-600);
}
.landing-hero__visual {
    position: relative;
    min-height: 640px;
}
.landing-hero__beans {
    position: absolute;
    top: 0;
    right: 28px;
    width: 72%;
    height: 100%;
    border-radius: 0;
    background-position: center;
    background-size: cover;
    box-shadow: var(--shadow-md);
}
.landing-hero__cup {
    position: absolute;
    left: -10px;
    bottom: 120px;
    width: 74%;
    filter: drop-shadow(0 22px 26px rgba(64, 35, 22, 0.22));
}
.landing-hero__bag {
    position: absolute;
    right: -4px;
    top: 118px;
    width: 42%;
    transform: rotate(8deg);
    filter: drop-shadow(0 22px 26px rgba(64, 35, 22, 0.22));
}
.landing-fade {
    height: 120px;
    margin-top: -22px;
}
.landing-fade--hero {
    background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(112, 76, 57, 0.14) 52%, rgba(75, 45, 31, 0.24) 100%);
}
.landing-fade--soft {
    background: linear-gradient(180deg, rgba(75, 45, 31, 0) 0%, rgba(75, 45, 31, 0.18) 100%);
    margin-bottom: 14px;
}

.landing-about {
    padding: 94px 0;
    background: var(--coffee-900);
    color: rgba(255, 247, 240, 0.86);
}
.landing-about__collage {
    position: relative;
    min-height: 560px;
}
.landing-about__frame {
    position: absolute;
    overflow: hidden;
    border-radius: 0;
    box-shadow: 0 26px 50px rgba(0, 0, 0, 0.22);
}
.landing-about__frame::after {
    content: '';
    position: absolute;
    inset: 10px;
    border: 1px solid rgba(255, 248, 240, 0.56);
    pointer-events: none;
}
.landing-about__frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.landing-about__frame--lg {
    left: 0;
    top: 0;
    width: 68%;
    height: 78%;
}
.landing-about__frame--md {
    right: 6%;
    top: 34%;
    width: 38%;
    height: 48%;
}
.landing-about__frame--sm {
    left: 16%;
    bottom: 0;
    width: 28%;
    height: 32%;
}
.landing-about__title {
    margin-bottom: 20px;
    font-size: clamp(2rem, 4vw, 3.5rem);
    color: #fff;
}
.landing-about__text {
    margin-bottom: 18px;
    font-size: 1.04rem;
    line-height: 1.95;
    color: rgba(255, 247, 240, 0.8);
}

.landing-menu {
    padding: 94px 0 110px;
    background: #ffffff;
}
.landing-section-head {
    margin-bottom: 34px;
}
.landing-menu__tabs {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 38px;
}
.landing-menu__tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 999px;
    border: 1px solid rgba(255, 122, 0, 0.34);
    background: #fff;
    text-decoration: none;
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--coffee-900);
    transition: var(--transition);
}
.landing-menu__tab:hover,
.landing-menu__tab.active {
    background: var(--orange-500);
    color: #fff;
    border-color: var(--orange-500);
    box-shadow: 0 16px 30px rgba(255, 122, 0, 0.18);
}
.landing-menu__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 28px;
}
.landing-menu-card {
    overflow: hidden;
    border-radius: 26px;
    background: #ffffff;
    border: 1px solid rgba(64, 35, 22, 0.18);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}
.landing-menu-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-md);
}
.landing-menu-card__media {
    display: grid;
    place-items: center;
    min-height: 240px;
    padding: 26px;
    background: linear-gradient(180deg, #55311f 0%, #4a2d1f 100%);
    text-decoration: none;
}
.landing-menu-card__media img {
    width: 146px;
    height: 146px;
    border-radius: 50%;
    object-fit: cover;
    background: rgba(255, 255, 255, 0.14);
    padding: 10px;
    box-shadow: 0 18px 24px rgba(0, 0, 0, 0.18);
}
.landing-menu-card__media span {
    width: 132px;
    height: 132px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 3.2rem;
    background: rgba(255, 255, 255, 0.1);
}
.landing-menu-card__body {
    padding: 18px 18px 20px;
}
.landing-menu-card__category {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 40px;
    margin-bottom: 14px;
    padding: 8px 18px;
    border-radius: 999px;
    background: var(--coffee-900);
    color: #fff;
    font-size: 0.84rem;
    font-weight: 700;
}
.landing-menu-card h3 {
    margin-bottom: 12px;
    font-size: 1.28rem;
    font-weight: 700;
}
.landing-menu-card h3 a {
    text-decoration: none;
}
.landing-menu-card p {
    min-height: 72px;
    margin-bottom: 20px;
    color: var(--stone-600);
    line-height: 1.7;
}
.landing-menu-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}
.landing-menu-card__footer strong {
    font-family: var(--font-display);
    font-size: 1.1rem;
    font-weight: 800;
}
.landing-menu-card__button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-width: 76px;
    min-height: 42px;
    padding: 10px 18px;
    border: none;
    border-radius: 14px;
    background: var(--coffee-900);
    color: #fff;
    text-decoration: none;
    font-size: 0.86rem;
    font-weight: 800;
    transition: var(--transition);
}
.landing-menu-card__button:hover {
    background: var(--orange-500);
    color: #fff;
}
.landing-menu-card__button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.landing-menu__more {
    margin-top: 36px;
    text-align: center;
}
.landing-empty {
    text-align: center;
    padding: 58px 20px;
    border-radius: 26px;
    background: var(--cream-100);
}
.landing-empty__icon {
    margin-bottom: 12px;
    font-size: 3rem;
    color: var(--orange-500);
}

.landing-proof {
    position: relative;
    padding: 0 0 110px;
    background: linear-gradient(180deg, #ffffff 0%, #fdf8f1 58%, #ffffff 100%);
}
.landing-proof__label {
    display: inline-block;
    margin-bottom: 8px;
    font-size: 1.1rem;
    color: var(--orange-500);
}
.landing-proof h2 {
    margin-bottom: 18px;
    font-size: clamp(2rem, 4vw, 3.55rem);
    line-height: 1.1;
}
.landing-proof p {
    max-width: 480px;
    margin-bottom: 28px;
    font-size: 1.08rem;
    line-height: 1.85;
    color: var(--stone-600);
}
.landing-proof__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}
.landing-proof-card {
    min-height: 188px;
    padding: 28px 24px;
    border-radius: 24px;
    background: linear-gradient(180deg, rgba(191, 179, 171, 0.92) 0%, rgba(168, 155, 146, 0.92) 100%);
    color: #ffffff;
    box-shadow: var(--shadow-sm);
}
.landing-proof-card i {
    font-size: 1.4rem;
}
.landing-proof-card h3 {
    margin: 18px 0 12px;
    font-size: 1.28rem;
    color: #ffffff;
}
.landing-proof-card p {
    margin: 0;
    font-size: 0.95rem;
    line-height: 1.75;
    color: rgba(255, 255, 255, 0.86);
}

.landing-testimonials {
    padding: 96px 0 74px;
    background: #4b2d1f;
}
.landing-testimonial-card {
    height: 100%;
    padding: 30px;
    border-radius: 26px;
    background: rgba(45, 24, 15, 0.26);
    border: 1px solid rgba(255, 208, 163, 0.08);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
}
.landing-testimonial-card__quote {
    margin-bottom: 14px;
    font-size: 1.5rem;
    color: rgba(255, 207, 158, 0.42);
}
.landing-testimonial-card__stars {
    display: flex;
    gap: 8px;
    margin-bottom: 18px;
    color: #d7a15b;
}
.landing-testimonial-card p {
    min-height: 132px;
    margin-bottom: 26px;
    font-size: 1rem;
    line-height: 1.75;
    color: rgba(255, 247, 240, 0.82);
}
.landing-testimonial-card__author {
    display: flex;
    align-items: center;
    gap: 14px;
}
.landing-testimonial-card__author span {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: #c88743;
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
}
.landing-testimonial-card__author strong,
.landing-testimonial-card__author small {
    display: block;
    color: #ffffff;
}
.landing-testimonial-card__author small {
    margin-top: 3px;
    color: rgba(255, 247, 240, 0.62);
}

.landing-cta {
    padding: 60px 0 92px;
    background: #4b2d1f;
    text-align: center;
}
.landing-cta h2 {
    max-width: 720px;
    margin: 0 auto 16px;
    font-size: clamp(2.2rem, 4.6vw, 4rem);
    color: #fff;
}
.landing-cta p {
    max-width: 720px;
    margin: 0 auto;
    font-size: 1.08rem;
    line-height: 1.85;
    color: rgba(255, 247, 240, 0.82);
}
.landing-cta__actions {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 30px;
}
.landing-cta .btn-nikalua-ghost {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(255, 255, 255, 0.18);
    color: #fff !important;
}

@media (max-width: 1199.98px) {
    .landing-menu__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 991.98px) {
    .landing-hero__inner {
        grid-template-columns: 1fr;
        min-height: auto;
    }
    .landing-hero__copy {
        max-width: none;
    }
    .landing-hero__visual {
        min-height: 560px;
    }
    .landing-about__collage {
        min-height: 420px;
    }
    .landing-proof__grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    .landing-hero {
        padding-top: 12px;
    }
    .landing-hero__stats {
        flex-direction: column;
    }
    .landing-hero__visual {
        min-height: 460px;
    }
    .landing-hero__beans {
        right: 0;
        width: 76%;
    }
    .landing-hero__cup {
        left: -6px;
        bottom: 92px;
        width: 74%;
    }
    .landing-hero__bag {
        top: 82px;
        width: 38%;
    }
    .landing-about,
    .landing-menu,
    .landing-testimonials {
        padding-top: 72px;
    }
    .landing-about__collage {
        min-height: 360px;
    }
    .landing-menu__grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 575.98px) {
    .landing-about__frame--lg {
        width: 72%;
        height: 74%;
    }
    .landing-about__frame--md {
        width: 42%;
        height: 42%;
        right: 0;
    }
    .landing-about__frame--sm {
        width: 34%;
        height: 28%;
        left: 12%;
    }
    .landing-menu-card__footer {
        flex-wrap: wrap;
        align-items: flex-start;
    }
    .landing-proof h2,
    .landing-cta h2 {
        line-height: 1.15;
    }
}
</style>
@endpush
