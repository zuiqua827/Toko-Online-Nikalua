<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta
        :title="View::hasSection('meta_title') ? trim(View::getSection('meta_title')) : null"
        :description="View::hasSection('meta_description') ? trim(View::getSection('meta_description')) : 'Nikalua Cafe - tempat di mana setiap cangkir kopi bercerita.'"
        :image="View::hasSection('meta_image') ? trim(View::getSection('meta_image')) : null"
        :type="View::hasSection('meta_type') ? trim(View::getSection('meta_type')) : 'website'"
    />
    <title>@yield('title', 'Nikalua Cafe')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Allura&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
    :root {
        --coffee-950: #2d180f;
        --coffee-900: #402316;
        --coffee-800: #573120;
        --coffee-700: #6b432c;
        --coffee-300: #dbc8bc;
        --coffee-200: #eadfd5;
        --coffee-100: #f3ece5;
        --cream-100: #f7f3ee;
        --cream-50: #fffdfa;
        --orange-500: #ff7a00;
        --orange-400: #ff9741;
        --orange-100: #ffefdf;
        --stone-600: #8f7565;
        --stone-500: #a68d7e;
        --line: rgba(64, 35, 22, 0.12);
        --line-strong: rgba(64, 35, 22, 0.2);
        --shadow-sm: 0 12px 30px rgba(64, 35, 22, 0.06);
        --shadow-md: 0 20px 45px rgba(64, 35, 22, 0.1);
        --radius-sm: 14px;
        --radius-md: 22px;
        --radius-lg: 34px;
        --transition: 0.24s cubic-bezier(0.4, 0, 0.2, 1);
        --font-display: 'Poppins', sans-serif;
        --font-body: 'Plus Jakarta Sans', sans-serif;
        --font-script: 'Allura', cursive;

        /* Backward-compatible aliases for existing storefront pages */
        --espresso: var(--coffee-950);
        --brown-deep: var(--coffee-900);
        --brown-rich: var(--coffee-800);
        --brown-warm: var(--coffee-700);
        --caramel: var(--orange-500);
        --gold: #d6a15d;
        --gold-light: #f0c694;
        --cream-dark: var(--coffee-200);
        --cream: var(--cream-100);
        --cream-light: var(--cream-50);
        --smoke: #f3ede7;
        --text-dark: var(--coffee-900);
        --text-body: #5d4639;
        --text-muted: var(--stone-600);
        --border: var(--line);
        --font-serif: var(--font-display);
        --font-sans: var(--font-body);

        /* Legacy aliases used by older storefront partials */
        --nikalua-dark: var(--coffee-950);
        --nikalua-brown: var(--coffee-900);
        --nikalua-gold: var(--gold);
    }

    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
        margin: 0;
        font-family: var(--font-body);
        color: var(--coffee-900);
        background:
            radial-gradient(circle at top, rgba(255, 122, 0, 0.08), transparent 24%),
            linear-gradient(180deg, #ffffff 0%, #fffaf5 30%, var(--cream-100) 100%);
        -webkit-font-smoothing: antialiased;
    }
    h1, h2, h3, h4, h5, h6 {
        font-family: var(--font-display);
        color: var(--coffee-900);
        letter-spacing: -0.03em;
    }
    a { color: inherit; }
    main { overflow: hidden; }
    ::selection { background: rgba(255, 122, 0, 0.18); }
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-thumb { background: rgba(64, 35, 22, 0.22); border-radius: 999px; }
    ::-webkit-scrollbar-track { background: transparent; }

    .nk-navbar {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: rgba(255, 252, 247, 0.9);
        backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(64, 35, 22, 0.08);
    }
    .nk-navbar .container {
        min-height: 84px;
        gap: 16px;
    }
    .nk-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        font-family: var(--font-display);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--coffee-900);
    }
    .nk-brand-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--orange-100);
        color: var(--orange-500);
        font-size: 1.1rem;
        box-shadow: inset 0 0 0 1px rgba(255, 122, 0, 0.18);
    }
    .nk-brand small {
        display: block;
        margin-top: 2px;
        font-family: var(--font-body);
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 0.18em;
        color: var(--stone-500);
        text-transform: uppercase;
    }
    .nk-nav-link {
        position: relative;
        padding: 10px 12px !important;
        border-radius: 999px;
        font-size: 0.92rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--stone-600) !important;
        transition: var(--transition);
    }
    .nk-nav-link:hover,
    .nk-nav-link.active {
        color: var(--coffee-900) !important;
        background: rgba(64, 35, 22, 0.05);
    }
    .nk-nav-link--utility {
        border-bottom: 2px solid rgba(64, 35, 22, 0.16);
        border-radius: 0;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .nk-nav-link--utility:hover {
        background: transparent;
        border-color: var(--orange-500);
        color: var(--coffee-900) !important;
    }
    .nk-cart-btn,
    .nk-top-icon {
        width: 44px;
        height: 44px;
        border-radius: 16px;
        border: 1px solid var(--line);
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: var(--coffee-900);
        position: relative;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
    }
    .nk-cart-btn:hover,
    .nk-top-icon:hover {
        transform: translateY(-2px);
        border-color: rgba(255, 122, 0, 0.32);
        color: var(--orange-500);
    }
    .nk-cart-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: var(--orange-500);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
    }
    .nk-user-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 6px 8px 6px 6px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: #fff;
        box-shadow: var(--shadow-sm);
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--coffee-900);
    }
    .nk-user-btn:hover {
        background: var(--cream-50);
    }
    .nk-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--orange-500), var(--coffee-700));
        color: #fff;
        font-size: 0.78rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .dropdown-menu {
        padding: 10px;
        border-radius: 22px;
        border: 1px solid var(--line);
        background: #ffffff;
        box-shadow: var(--shadow-md);
        min-width: 220px;
    }
    .dropdown-item {
        border-radius: 14px;
        font-size: 0.88rem;
        font-weight: 600;
        padding: 10px 14px;
        color: var(--coffee-900);
    }
    .dropdown-item:hover {
        background: var(--cream-100);
        color: var(--orange-500);
    }
    .dropdown-divider {
        border-color: var(--line);
    }

    .btn-nikalua,
    .btn-gold {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 24px;
        border: none;
        border-radius: 999px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 700;
        color: #fff !important;
        background: linear-gradient(135deg, var(--orange-500), var(--orange-400));
        box-shadow: 0 16px 32px rgba(255, 122, 0, 0.2);
        transition: var(--transition);
    }
    .btn-nikalua:hover,
    .btn-gold:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 20px 34px rgba(255, 122, 0, 0.26);
    }
    .btn-nikalua-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 24px;
        border-radius: 999px;
        border: 1px solid rgba(64, 35, 22, 0.18);
        background: #fff;
        color: var(--coffee-900) !important;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 700;
        transition: var(--transition);
    }
    .btn-nikalua-ghost:hover {
        color: var(--orange-500) !important;
        border-color: rgba(255, 122, 0, 0.28);
        transform: translateY(-2px);
    }

    .section-label {
        display: inline-block;
        margin-bottom: 10px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--orange-500);
    }
    .section-title {
        margin-bottom: 14px;
        font-size: clamp(2rem, 5vw, 3.45rem);
        font-weight: 800;
        line-height: 1.08;
    }
    .section-sub {
        margin: 0;
        max-width: 680px;
        font-size: 1rem;
        line-height: 1.8;
        color: var(--stone-600);
    }
    .nk-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: var(--orange-100);
        color: var(--coffee-900);
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        border: 1px solid rgba(255, 122, 0, 0.18);
    }

    .form-control,
    .form-select {
        border-radius: 16px;
        border: 1px solid var(--line);
        padding: 12px 16px;
        background: #fff;
        color: var(--coffee-900);
        box-shadow: none;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: rgba(255, 122, 0, 0.4);
        box-shadow: 0 0 0 4px rgba(255, 122, 0, 0.08);
    }
    .form-label {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--coffee-900);
        margin-bottom: 8px;
    }

    .nk-toast {
        border: 1px solid transparent;
        border-radius: 20px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: var(--shadow-sm);
    }
    .nk-toast-success {
        background: #f1fbf2;
        border-color: rgba(34, 197, 94, 0.18);
        color: #166534;
    }
    .nk-toast-danger {
        background: #fff5f5;
        border-color: rgba(239, 68, 68, 0.18);
        color: #991b1b;
    }
    .nk-toast-info {
        background: #eff6ff;
        border-color: rgba(59, 130, 246, 0.18);
        color: #1d4ed8;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .status-pending { background: #fff5d8; color: #9a6700; }
    .status-confirmed { background: #e4efff; color: #1d4ed8; }
    .status-processing { background: #efe8ff; color: #6d28d9; }
    .status-shipped { background: #e2f5fb; color: #0f766e; }
    .status-delivered,
    .status-verified { background: #e7f9ec; color: #15803d; }
    .status-cancelled,
    .status-failed { background: #ffe8e8; color: #b91c1c; }
    .status-unpaid { background: #ece9e6; color: #6b7280; }

    .nk-footer {
        position: relative;
        margin-top: 0;
        padding: 96px 0 44px;
        background: linear-gradient(180deg, #5a331f 0%, #4b2d1f 100%);
        color: rgba(255, 245, 236, 0.78);
        overflow: hidden;
    }
    .nk-footer::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 16% 12%, rgba(255, 122, 0, 0.12), transparent 18%),
            radial-gradient(circle at 88% 8%, rgba(255, 255, 255, 0.06), transparent 16%);
        pointer-events: none;
    }
    .nk-footer > .container {
        position: relative;
        z-index: 1;
    }
    .nk-footer-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
    }
    .nk-footer-brand-mark {
        font-family: var(--font-script);
        font-size: 2.8rem;
        color: #ffd6a8;
        line-height: 1;
    }
    .nk-footer-brand-name {
        font-family: var(--font-script);
        font-size: 3rem;
        line-height: 0.9;
        color: #ffcca2;
    }
    .nk-footer-title {
        margin-bottom: 18px;
        font-family: var(--font-display);
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
    }
    .nk-footer-link {
        display: block;
        margin-bottom: 10px;
        font-size: 0.94rem;
        text-decoration: none;
        color: rgba(255, 245, 236, 0.82);
        transition: var(--transition);
    }
    .nk-footer-link:hover {
        color: #ffcca2;
    }
    .nk-footer-hr {
        margin: 34px 0 24px;
        border-color: rgba(255, 255, 255, 0.1);
    }
    .nk-social {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: rgba(255, 204, 162, 0.18);
        color: #fff;
        border: 1px solid rgba(255, 204, 162, 0.18);
        transition: var(--transition);
    }
    .nk-social:hover {
        transform: translateY(-2px);
        color: var(--coffee-900);
        background: #ffcca2;
    }

    @media (max-width: 991.98px) {
        .nk-navbar .container {
            min-height: 74px;
        }
        .nk-nav-link--utility {
            border-bottom: none;
        }
    }

    @media (max-width: 767.98px) {
        .nk-brand {
            font-size: 1rem;
        }
        .nk-brand-icon {
            width: 38px;
            height: 38px;
        }
        .nk-footer {
            padding-top: 78px;
        }
    }
    </style>
    @stack('styles')
</head>
<body class="{{ request()->routeIs('home') ? 'page-home' : '' }}">

<nav class="nk-navbar">
    <div class="container d-flex align-items-center">
        <a href="{{ route('home') }}" class="nk-brand me-lg-4">
            <span class="nk-brand-icon"><i class="bi bi-cup-hot"></i></span>
            <span>
                Nikalua Coffee Shop
                <small>Where Every Cup Tells A Story</small>
            </span>
        </a>

        <button class="ms-auto d-lg-none border-0 bg-transparent p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Buka menu">
            <i class="bi bi-list fs-2" style="color: var(--coffee-900);"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-1 gap-lg-2 mx-lg-auto pt-3 pt-lg-0">
                <a href="{{ route('home') }}" class="nk-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('home') }}#tentang" class="nk-nav-link">Tentang</a>
                <a href="{{ route('home') }}#menu" class="nk-nav-link">Menu</a>
                <a href="{{ route('products.index') }}" class="nk-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Belanja</a>
                <a href="{{ route('home') }}#ulasan" class="nk-nav-link">Ulasan</a>
            </div>

            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-2 gap-lg-3 ms-lg-auto pb-3 pb-lg-0">
                <a href="{{ route('products.index') }}" class="nk-nav-link nk-nav-link--utility">Lihat Menu Lainnya <i class="bi bi-arrow-right"></i></a>

                @auth
                    <a href="{{ route('cart.index') }}" class="nk-cart-btn" title="Keranjang">
                        <i class="bi bi-bag"></i>
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount)
                            <span class="nk-cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <div class="dropdown">
                        <button class="nk-user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="nk-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="d-none d-sm-inline" style="max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ auth()->user()->name }}
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <div class="px-3 py-2">
                                    <p class="mb-0 fw-bold">{{ auth()->user()->name }}</p>
                                    <p class="mb-0 small text-secondary">{{ auth()->user()->email }}</p>
                                </div>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-box-seam me-2"></i>Pesanan Saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('cart.index') }}"><i class="bi bi-cart3 me-2"></i>Keranjang</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid me-2"></i>Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger border-0 bg-transparent text-start w-100">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nk-nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-nikalua">Mulai Pesan</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="container py-3">
    @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $type => $cls)
        @if(session($type))
            <div class="nk-toast nk-toast-{{ $cls }} alert alert-dismissible fade show mb-2">
                <i class="bi bi-{{ $cls === 'success' ? 'check-circle' : ($cls === 'danger' ? 'x-circle' : 'info-circle') }}"></i>
                <span>{{ session($type) }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
    @endforeach
</div>

<main>@yield('content')</main>

<footer class="nk-footer" id="contact">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="nk-footer-brand">
                    <span class="nk-footer-brand-mark"><i class="bi bi-cup-hot"></i></span>
                    <span class="nk-footer-brand-name">Nikalua</span>
                </div>
                <p style="max-width: 320px; margin-bottom: 22px; line-height: 1.8;">
                    Tempat di mana setiap cangkir kopi bercerita. Bahan terbaik, suasana nyaman, rasa tak terlupakan.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="nk-social" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="nk-social" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="nk-social" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="nk-social" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <p class="nk-footer-title">Menu</p>
                <a href="{{ route('products.index') }}" class="nk-footer-link">Semua Menu</a>
                <a href="{{ route('products.index', ['tag' => 'best-seller']) }}" class="nk-footer-link">Kopi Spesial</a>
                <a href="{{ route('products.index') }}" class="nk-footer-link">Non-kopi</a>
                <a href="{{ route('products.index') }}" class="nk-footer-link">Dessert & Cake</a>
            </div>

            <div class="col-6 col-lg-2">
                <p class="nk-footer-title">Akun</p>
                @auth
                    <a href="{{ route('orders.index') }}" class="nk-footer-link">Pesanan Saya</a>
                    <a href="{{ route('cart.index') }}" class="nk-footer-link">Keranjang</a>
                    <a href="{{ route('dashboard') }}" class="nk-footer-link">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nk-footer-link">Login</a>
                    <a href="{{ route('register') }}" class="nk-footer-link">Daftar</a>
                    <a href="{{ route('products.index') }}" class="nk-footer-link">Mulai Belanja</a>
                @endauth
            </div>

            <div class="col-lg-4">
                <p class="nk-footer-title">Temukan Kami</p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex gap-3 align-items-start">
                        <i class="bi bi-geo-alt-fill mt-1"></i>
                        <span>Lorem Ipsum</span>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="bi bi-telephone-fill"></i>
                        <span>+62 81x xxx xxx</span>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="bi bi-clock-fill"></i>
                        <span>09.00 - 22.00 WIB (setiap hari)</span>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="bi bi-envelope-fill"></i>
                        <span>example@gmail.com</span>
                    </div>
                </div>
            </div>
        </div>

        <hr class="nk-footer-hr">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0 small">&copy; {{ date('Y') }} Nikalua Cafe. All rights reserved.</p>
            <p class="mb-0 small">Made for warm cups, cozy stories, and better coffee.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
