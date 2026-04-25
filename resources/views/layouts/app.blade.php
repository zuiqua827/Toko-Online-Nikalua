<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta
        :title="View::hasSection('meta_title') ? trim(View::getSection('meta_title')) : null"
        :description="View::hasSection('meta_description') ? trim(View::getSection('meta_description')) : 'Nikalua Cafe — Tempat di mana setiap cangkir kopi bercerita. Kopi pilihan, makanan lezat, dan suasana nyaman. Pesan sekarang dan dapatkan pengiriman ke rumahmu.'"
        :image="View::hasSection('meta_image') ? trim(View::getSection('meta_image')) : null"
        :type="View::hasSection('meta_type') ? trim(View::getSection('meta_type')) : 'website'"
    />
    <title>@yield('title', 'Nikalua Cafe') — Where Every Sip Tells a Story</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
    :root {
        --espresso:   #1C0A00;
        --brown-deep: #3D1A00;
        --brown-rich: #6B3522;
        --brown-warm: #9B5E3B;
        --caramel:    #C4813A;
        --gold:       #D4A84B;
        --gold-light: #E8C97A;
        --cream-dark: #F0E0C8;
        --cream:      #FAF0E6;
        --cream-light:#FFFDF9;
        --smoke:      #F5F0EB;
        --text-dark:  #1C0A00;
        --text-body:  #4A2E1A;
        --text-muted: #8B6355;
        --border:     rgba(107,53,34,0.12);
        --font-serif:  'Playfair Display', Georgia, serif;
        --font-sans:   'Inter', system-ui, sans-serif;
        --font-script: 'Dancing Script', cursive;
        --shadow-sm: 0 2px 8px rgba(28,10,0,0.06);
        --shadow-md: 0 8px 24px rgba(28,10,0,0.10);
        --shadow-lg: 0 20px 48px rgba(28,10,0,0.14);
        --radius-sm: 8px; --radius-md: 16px; --radius-lg: 24px;
        --transition: 0.25s cubic-bezier(0.4,0,0.2,1);
    }
    *,*::before,*::after{box-sizing:border-box}
    html{scroll-behavior:smooth}
    body{font-family:var(--font-sans);font-size:15px;color:var(--text-body);background:var(--cream-light);line-height:1.65;-webkit-font-smoothing:antialiased}
    h1,h2,h3,h4,h5{font-family:var(--font-serif);color:var(--text-dark)}
    ::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:var(--cream)}::-webkit-scrollbar-thumb{background:var(--brown-warm);border-radius:4px}

    /* Navbar */
    .nk-navbar{background:rgba(28,10,0,.97);backdrop-filter:blur(12px);border-bottom:1px solid rgba(212,168,75,.15);position:sticky;top:0;z-index:1030;transition:var(--transition)}
    .nk-navbar .container{min-height:64px}
    .nk-brand{font-family:var(--font-script);font-size:1.75rem;color:var(--gold)!important;text-decoration:none;display:flex;align-items:center;gap:8px;line-height:1}
    .nk-brand small{font-family:var(--font-sans);font-size:.58rem;letter-spacing:3px;text-transform:uppercase;color:rgba(240,224,200,.6);font-weight:400;display:block;margin-top:2px}
    .nk-nav-link{font-size:.8rem;font-weight:500;letter-spacing:.8px;text-transform:uppercase;color:rgba(250,240,230,.7)!important;text-decoration:none;padding:8px 12px!important;border-radius:6px;transition:var(--transition);position:relative}
    .nk-nav-link::after{content:'';position:absolute;bottom:4px;left:12px;right:12px;height:1px;background:var(--gold);transform:scaleX(0);transition:var(--transition);transform-origin:center}
    .nk-nav-link:hover,.nk-nav-link.active{color:var(--gold)!important}
    .nk-nav-link:hover::after,.nk-nav-link.active::after{transform:scaleX(1)}
    .nk-cart-btn{position:relative;width:40px;height:40px;border-radius:50%;background:rgba(212,168,75,.1);color:var(--gold);border:1px solid rgba(212,168,75,.25);display:flex;align-items:center;justify-content:center;text-decoration:none;transition:var(--transition);font-size:1rem}
    .nk-cart-btn:hover{background:var(--gold);color:var(--espresso)}
    .nk-cart-badge{position:absolute;top:-4px;right:-4px;width:18px;height:18px;background:var(--caramel);color:#fff;border-radius:50%;font-size:.65rem;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid var(--espresso)}
    .nk-user-btn{font-size:.8rem;font-weight:600;letter-spacing:.8px;text-transform:uppercase;border:1px solid rgba(212,168,75,.4);color:var(--gold);border-radius:50px;padding:7px 18px;cursor:pointer;background:transparent;transition:var(--transition);display:flex;align-items:center;gap:8px}
    .nk-user-btn:hover{background:rgba(212,168,75,.1)}
    .nk-avatar{width:24px;height:24px;border-radius:50%;background:var(--caramel);color:#fff;font-size:.7rem;font-weight:700;display:inline-flex;align-items:center;justify-content:center}
    .dropdown-menu{background:var(--espresso);border:1px solid rgba(212,168,75,.2);border-radius:var(--radius-md);padding:8px;box-shadow:var(--shadow-lg);min-width:200px}
    .dropdown-item{color:rgba(250,240,230,.75);font-size:.85rem;border-radius:8px;padding:8px 14px;transition:var(--transition)}
    .dropdown-item:hover{background:rgba(212,168,75,.15);color:var(--gold)}
    .dropdown-divider{border-color:rgba(212,168,75,.12)}

    /* Scroll-reveal animations */
    .reveal { opacity: 0; transform: translateY(24px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.is-visible { opacity: 1; transform: translateY(0); }
    .reveal-delay-1 { transition-delay: .1s; }
    .reveal-delay-2 { transition-delay: .2s; }
    .reveal-delay-3 { transition-delay: .3s; }
    .reveal-delay-4 { transition-delay: .4s; }

    /* Buttons */
    .btn-nikalua{font-size:.8rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;background:linear-gradient(135deg,var(--caramel),var(--brown-rich));color:#fff!important;border:none;border-radius:50px;padding:10px 26px;cursor:pointer;transition:var(--transition);box-shadow:0 4px 14px rgba(107,53,34,.3);text-decoration:none;display:inline-flex;align-items:center;gap:6px}
    .btn-nikalua:hover{background:linear-gradient(135deg,var(--brown-rich),var(--espresso));box-shadow:0 6px 20px rgba(107,53,34,.4);transform:translateY(-1px);color:#fff!important}
    .btn-nikalua:disabled{opacity:.5;transform:none}
    .btn-nikalua-ghost{font-size:.8rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;background:transparent;color:var(--brown-rich)!important;border:1.5px solid var(--brown-rich);border-radius:50px;padding:9px 24px;transition:var(--transition);text-decoration:none;display:inline-flex;align-items:center;gap:6px}
    .btn-nikalua-ghost:hover{background:var(--brown-rich);color:#fff!important}
    .btn-gold{background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso)!important;font-weight:700;border:none;border-radius:50px;padding:14px 38px;font-size:.9rem;letter-spacing:1.2px;text-transform:uppercase;transition:var(--transition);box-shadow:0 6px 24px rgba(212,168,75,.4);text-decoration:none;display:inline-flex;align-items:center;gap:8px}
    .btn-gold:hover{box-shadow:0 10px 32px rgba(212,168,75,.55);transform:translateY(-2px)}

    /* Cards */
    .nk-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden;transition:var(--transition)}
    .nk-card:hover{box-shadow:var(--shadow-md);transform:translateY(-4px)}

    /* Section */
    .section-label{font-family:var(--font-sans);font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--caramel);display:inline-block;margin-bottom:10px}
    .section-title{font-family:var(--font-serif);font-size:clamp(1.8rem,4vw,2.6rem);font-weight:700;color:var(--text-dark);line-height:1.2;margin-bottom:14px}
    .section-sub{font-size:.95rem;color:var(--text-muted);line-height:1.75;max-width:520px}
    .nk-badge{font-size:.67rem;font-weight:600;letter-spacing:.6px;text-transform:uppercase;padding:4px 10px;border-radius:50px;background:var(--cream-dark);color:var(--brown-rich);border:1px solid rgba(107,53,34,.12)}

    /* Forms */
    .form-control,.form-select{border:1.5px solid var(--border);border-radius:var(--radius-sm);background:var(--cream-light);color:var(--text-dark);font-size:.9rem;padding:10px 14px;transition:var(--transition)}
    .form-control:focus,.form-select:focus{border-color:var(--caramel);box-shadow:0 0 0 3px rgba(196,129,58,.12);background:#fff;outline:none}
    .form-control.is-invalid{border-color:#ef4444}
    .form-label{font-size:.8rem;font-weight:600;color:var(--text-dark);letter-spacing:.3px;margin-bottom:6px}

    /* Footer */
    .nk-footer{background:var(--espresso);color:rgba(250,240,230,.65);padding:64px 0 32px;margin-top:80px}
    .nk-footer-brand{font-family:var(--font-script);font-size:2rem;color:var(--gold);line-height:1}
    .nk-footer-link{color:rgba(250,240,230,.5);text-decoration:none;font-size:.83rem;transition:var(--transition);display:block;padding:3px 0}
    .nk-footer-link:hover{color:var(--gold)}
    .nk-footer-hr{border-color:rgba(212,168,75,.1);margin:32px 0 24px}
    .nk-social{width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.05);color:rgba(250,240,230,.55);border:1px solid rgba(255,255,255,.08);display:inline-flex;align-items:center;justify-content:center;font-size:.85rem;text-decoration:none;transition:var(--transition)}
    .nk-social:hover{background:var(--gold);color:var(--espresso);border-color:var(--gold)}

    /* Alert */
    .nk-toast{border-radius:var(--radius-md);border:none;font-size:.87rem;padding:12px 18px;border-left:3px solid;display:flex;align-items:center;gap:10px}
    .nk-toast-success{background:#f0fdf4;border-color:#22c55e;color:#166534}
    .nk-toast-danger{background:#fff1f2;border-color:#ef4444;color:#991b1b}
    .nk-toast-info{background:#eff6ff;border-color:#3b82f6;color:#1e40af}

    @media(max-width:991px){.nk-navbar .container{min-height:56px;flex-wrap:wrap}}
    @media(max-width:576px){.nk-brand{font-size:1.45rem}}
    </style>
    @stack('styles')
</head>
<body>

<nav class="nk-navbar">
    <div class="container d-flex align-items-center gap-2 gap-md-3 py-2">

        <a href="{{ route('home') }}" class="nk-brand me-2">
            <span>☕</span>
            <span>Nikalua<small>Specialty Cafe</small></span>
        </a>

        <button class="ms-auto d-lg-none border-0 bg-transparent p-1" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMain">
            <i class="bi bi-list fs-4 text-white"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center py-3 py-lg-0 gap-0">
                <a href="{{ route('home') }}"            class="nk-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('products.index') }}"  class="nk-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Menu</a>
                <a href="{{ route('home') }}#about"      class="nk-nav-link">About</a>
                <a href="{{ route('home') }}#contact"    class="nk-nav-link">Contact</a>
            </div>

            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center ms-auto gap-2 pb-3 pb-lg-0">
                @auth
                    <a href="{{ route('cart.index') }}" class="nk-cart-btn">
                        <i class="bi bi-bag"></i>
                        @php $cartCount = count(session('cart',[])) @endphp
                        @if($cartCount)<span class="nk-cart-badge">{{ $cartCount }}</span>@endif
                    </a>
                    <div class="dropdown">
                        <button class="nk-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="nk-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                            <span class="d-none d-sm-inline" style="max-width:90px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <div class="px-3 py-2" style="border-bottom:1px solid rgba(212,168,75,.12)">
                                    <p class="mb-0 fw-semibold" style="color:#fff;font-size:.82rem">{{ auth()->user()->name }}</p>
                                    <p class="mb-0" style="font-size:.7rem;color:rgba(250,240,230,.45)">{{ auth()->user()->email }}</p>
                                </div>
                            </li>
                            <li><a class="dropdown-item mt-1" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-bag me-2"></i>Pesanan Saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('cart.index') }}"><i class="bi bi-cart3 me-2"></i>Keranjang</a></li>
                            @if(auth()->user()->isAdmin())
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}" style="color:var(--gold-light)"><i class="bi bi-shield-check me-2"></i>Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger border-0 w-100 text-start bg-transparent"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}"    class="nk-nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-nikalua">Mulai Pesan</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="container" style="margin-top:16px;position:relative;z-index:10;">
    @foreach(['success'=>'success','error'=>'danger','info'=>'info'] as $type=>$cls)
        @if(session($type))
        <div class="nk-toast nk-toast-{{ $cls }} alert alert-dismissible fade show mb-2">
            <i class="bi bi-{{ $cls==='success'?'check-circle':($cls==='danger'?'x-circle':'info-circle') }} flex-shrink-0"></i>
            <span>{{ session($type) }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:.7rem"></button>
        </div>
        @endif
    @endforeach
</div>

<main>@yield('content')</main>

<footer class="nk-footer" id="contact">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <div class="nk-footer-brand mb-3">☕ Nikalua</div>
                <p style="font-size:.86rem;line-height:1.75;color:rgba(250,240,230,.55);max-width:280px">
                    Tempat di mana setiap cangkir kopi bercerita. Bahan terbaik, suasana nyaman, rasa tak terlupakan.
                </p>
                <div class="d-flex gap-2 mt-4">
                    <a href="#" class="nk-social"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="nk-social"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="nk-social"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="nk-social"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <p style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-bottom:14px">Menu</p>
                <a href="{{ route('products.index') }}" class="nk-footer-link">Semua Menu</a>
                <a href="{{ route('products.index') }}" class="nk-footer-link">Kopi Spesial</a>
                <a href="{{ route('products.index') }}" class="nk-footer-link">Non-Coffee</a>
                <a href="{{ route('products.index') }}" class="nk-footer-link">Dessert & Cake</a>
            </div>
            <div class="col-6 col-lg-2">
                <p style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-bottom:14px">Akun</p>
                @auth
                <a href="{{ route('orders.index') }}" class="nk-footer-link">Pesanan Saya</a>
                <a href="{{ route('cart.index') }}"   class="nk-footer-link">Keranjang</a>
                @else
                <a href="{{ route('register') }}"     class="nk-footer-link">Daftar</a>
                <a href="{{ route('login') }}"        class="nk-footer-link">Login</a>
                @endauth
            </div>
            <div class="col-lg-4">
                <p style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-bottom:14px">Temukan Kami</p>
                <div class="d-flex flex-column gap-2" style="font-size:.84rem">
                    <div class="d-flex gap-2"><i class="bi bi-geo-alt-fill mt-1 flex-shrink-0" style="color:var(--caramel)"></i><span>Lorem Ipsum</span></div>
                    <div class="d-flex gap-2 align-items-center"><i class="bi bi-telephone-fill" style="color:var(--caramel)"></i><span>+62 81x xxx xxx</span></div>
                    <div class="d-flex gap-2 align-items-center"><i class="bi bi-clock-fill" style="color:var(--caramel)"></i><span>09.00 – 22.00 WIB (Setiap Hari)</span></div>
                    <div class="d-flex gap-2 align-items-center"><i class="bi bi-envelope-fill" style="color:var(--caramel)"></i><span>hello@xxx.com</span></div>
                </div>
            </div>
        </div>
        <hr class="nk-footer-hr">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0" style="font-size:.76rem;color:rgba(250,240,230,.3)">&copy; {{ date('Y') }} Nikalua Cafe. All rights reserved.</p>
            <p class="mb-0" style="font-size:.76rem;color:rgba(250,240,230,.3)">Made with ☕ &amp; ❤️ in Jakarta</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Scroll-triggered animations --}}
<script>
(function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
})();
</script>

@stack('scripts')
</body>
</html>
