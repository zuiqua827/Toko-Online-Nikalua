<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Nikalua Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
    :root{
        --espresso:#1C0A00;--brown-deep:#3D1A00;--brown-rich:#6B3522;
        --brown-warm:#9B5E3B;--caramel:#C4813A;--gold:#D4A84B;
        --gold-light:#E8C97A;--cream-dark:#F0E0C8;--cream:#FAF0E6;
        --cream-light:#FFFDF9;--text-dark:#1C0A00;--text-body:#4A2E1A;
        --text-muted:#8B6355;--border:rgba(107,53,34,.12);
        --font-serif:'Playfair Display',Georgia,serif;
        --font-sans:'Inter',system-ui,sans-serif;
        --font-script:'Dancing Script',cursive;
        --sidebar-w:248px;
        --shadow-sm:0 2px 8px rgba(28,10,0,.06);
        --shadow-md:0 8px 24px rgba(28,10,0,.10);
        --radius-sm:8px;--radius-md:16px;--radius-lg:20px;
        --transition:.22s cubic-bezier(.4,0,.2,1);
    }
    *,*::before,*::after{box-sizing:border-box}
    html{scroll-behavior:smooth}
    body{font-family:var(--font-sans);font-size:14px;color:var(--text-body);background:#f4ede4;line-height:1.6;-webkit-font-smoothing:antialiased;margin:0}
    h1,h2,h3,h4,h5,h6{font-family:var(--font-serif);color:var(--text-dark)}
    ::-webkit-scrollbar{width:5px;height:5px}
    ::-webkit-scrollbar-track{background:transparent}
    ::-webkit-scrollbar-thumb{background:rgba(107,53,34,.25);border-radius:4px}

    /* ── Sidebar ─── */
    .adm-sidebar{
        position:fixed;top:0;left:0;bottom:0;
        width:var(--sidebar-w);
        background:linear-gradient(180deg,var(--espresso) 0%,var(--brown-deep) 100%);
        border-right:1px solid rgba(212,168,75,.1);
        display:flex;flex-direction:column;
        z-index:200;overflow-y:auto;overflow-x:hidden;
        transition:var(--transition);
    }
    .adm-brand{
        padding:22px 22px 18px;
        border-bottom:1px solid rgba(212,168,75,.08);
        flex-shrink:0;
    }
    .adm-brand-name{
        font-family:var(--font-script);font-size:1.6rem;
        color:var(--gold);line-height:1;display:block;
    }
    .adm-brand-sub{
        font-family:var(--font-sans);font-size:.6rem;font-weight:600;
        letter-spacing:2.5px;text-transform:uppercase;
        color:rgba(212,168,75,.45);display:block;margin-top:2px;
    }

    /* Nav groups */
    .adm-nav{flex:1;padding:12px 10px;display:flex;flex-direction:column;gap:2px}
    .adm-nav-label{
        font-size:.6rem;font-weight:600;letter-spacing:2.5px;
        text-transform:uppercase;color:rgba(212,168,75,.35);
        padding:12px 12px 5px;margin-top:6px;
    }
    .adm-nav-link{
        display:flex;align-items:center;gap:10px;
        padding:9px 12px;border-radius:var(--radius-sm);
        text-decoration:none;font-size:.84rem;font-weight:500;
        color:rgba(250,240,230,.6);
        transition:var(--transition);position:relative;
    }
    .adm-nav-link i{font-size:1rem;width:20px;text-align:center;flex-shrink:0}
    .adm-nav-link:hover{background:rgba(255,255,255,.06);color:rgba(250,240,230,.9)}
    .adm-nav-link.active{
        background:rgba(212,168,75,.12);color:var(--gold);
        font-weight:600;
    }
    .adm-nav-link.active::before{
        content:'';position:absolute;left:0;top:20%;bottom:20%;
        width:3px;background:var(--gold);border-radius:0 3px 3px 0;
    }
    .adm-nav-badge{
        margin-left:auto;font-size:.65rem;font-weight:700;
        background:var(--caramel);color:#fff;
        border-radius:50px;padding:2px 7px;
    }
    .adm-sidebar-footer{
        padding:14px 16px;border-top:1px solid rgba(212,168,75,.08);
        flex-shrink:0;
    }
    .adm-user-row{display:flex;align-items:center;gap:10px}
    .adm-user-avatar{
        width:32px;height:32px;border-radius:50%;
        background:linear-gradient(135deg,var(--caramel),var(--brown-rich));
        color:#fff;font-size:.8rem;font-weight:700;
        display:flex;align-items:center;justify-content:center;flex-shrink:0;
    }
    .adm-user-name{font-size:.78rem;font-weight:600;color:rgba(250,240,230,.8);line-height:1.2}
    .adm-user-role{font-size:.68rem;color:rgba(212,168,75,.6);line-height:1}

    /* ── Main ─── */
    .adm-main{margin-left:var(--sidebar-w);min-height:100vh;display:flex;flex-direction:column}

    /* Topbar */
    .adm-topbar{
        background:#fff;border-bottom:1px solid var(--border);
        padding:0 28px;height:58px;
        display:flex;align-items:center;justify-content:space-between;
        position:sticky;top:0;z-index:100;
        box-shadow:var(--shadow-sm);
    }
    .adm-page-title{
        font-family:var(--font-serif);font-size:1.1rem;
        font-weight:700;color:var(--text-dark);margin:0;
    }
    .adm-topbar-actions{display:flex;align-items:center;gap:12px}
    .adm-topbar-btn{
        width:36px;height:36px;border-radius:50%;
        background:var(--cream);border:1px solid var(--border);
        color:var(--text-muted);display:flex;align-items:center;justify-content:center;
        font-size:.9rem;text-decoration:none;cursor:pointer;
        transition:var(--transition);
    }
    .adm-topbar-btn:hover{background:var(--cream-dark);color:var(--brown-rich)}

    /* Content */
    .adm-content{flex:1;padding:28px}

    /* Alerts */
    .adm-alert{
        border:none;border-radius:var(--radius-md);
        border-left:3px solid;font-size:.85rem;
        padding:12px 16px;display:flex;align-items:center;gap:10px;
        margin-bottom:16px;
    }
    .adm-alert-success{background:#f0fdf4;border-color:#22c55e;color:#166534}
    .adm-alert-danger {background:#fff1f2;border-color:#ef4444;color:#991b1b}

    /* Cards */
    .adm-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
    .adm-card-header{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .adm-card-title{font-family:var(--font-serif);font-size:1rem;font-weight:700;color:var(--text-dark);margin:0}
    .adm-card-body{padding:22px}

    /* Stat cards */
    .adm-stat-card{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--border);padding:20px 22px;transition:var(--transition);box-shadow:var(--shadow-sm)}
    .adm-stat-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px)}
    .adm-stat-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:14px}
    .adm-stat-val{font-family:var(--font-serif);font-size:1.6rem;font-weight:700;color:var(--text-dark);line-height:1;margin-bottom:4px}
    .adm-stat-label{font-size:.75rem;color:var(--text-muted);font-weight:500;letter-spacing:.3px}
    .adm-stat-trend{font-size:.72rem;font-weight:600;margin-top:8px;display:flex;align-items:center;gap:3px}
    .trend-up{color:#22c55e}.trend-down{color:#ef4444}

    /* Tables */
    .adm-table{width:100%;border-collapse:separate;border-spacing:0}
    .adm-table th{font-size:.7rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);padding:10px 16px;background:var(--cream);border-bottom:1px solid var(--border)}
    .adm-table td{padding:12px 16px;border-bottom:1px solid rgba(107,53,34,.06);font-size:.85rem;vertical-align:middle}
    .adm-table tbody tr:hover td{background:var(--cream-light)}
    .adm-table tbody tr:last-child td{border-bottom:none}

    /* Buttons */
    .btn-adm{font-size:.78rem;font-weight:600;letter-spacing:.5px;border-radius:50px;padding:7px 16px;border:none;cursor:pointer;transition:var(--transition);display:inline-flex;align-items:center;gap:5px;text-decoration:none}
    .btn-adm-primary{background:var(--brown-rich);color:#fff}
    .btn-adm-primary:hover{background:var(--espresso);color:#fff}
    .btn-adm-gold{background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso)}
    .btn-adm-gold:hover{box-shadow:0 4px 12px rgba(212,168,75,.4)}
    .btn-adm-ghost{background:transparent;color:var(--text-muted);border:1.5px solid var(--border)}
    .btn-adm-ghost:hover{border-color:var(--brown-rich);color:var(--brown-rich)}
    .btn-adm-danger{background:transparent;color:#ef4444;border:1.5px solid rgba(239,68,68,.25)}
    .btn-adm-danger:hover{background:#ef4444;color:#fff;border-color:#ef4444}
    .btn-adm-success{background:#22c55e;color:#fff}
    .btn-adm-success:hover{background:#16a34a;color:#fff}

    /* Status badges */
    .status-badge{font-size:.67rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:4px 10px;border-radius:50px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
    .status-badge::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor;opacity:.7}
    .status-pending   {background:#fef9c3;color:#854d0e}
    .status-confirmed {background:#dbeafe;color:#1e40af}
    .status-processing{background:#ede9fe;color:#6d28d9}
    .status-shipped   {background:#e0f2fe;color:#0369a1}
    .status-delivered {background:#dcfce7;color:#166534}
    .status-cancelled {background:#fee2e2;color:#991b1b}
    .status-unpaid    {background:#f3f4f6;color:#6b7280}
    .status-verified  {background:#dcfce7;color:#166534}
    .status-failed    {background:#fee2e2;color:#991b1b}

    /* Forms */
    .form-control,.form-select{border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:.88rem;padding:9px 13px;transition:var(--transition)}
    .form-control:focus,.form-select:focus{border-color:var(--caramel);box-shadow:0 0 0 3px rgba(196,129,58,.1);outline:none}
    .form-label{font-size:.78rem;font-weight:600;color:var(--text-dark);margin-bottom:5px}
    .invalid-feedback{font-size:.75rem}

    /* Mobile */
    @media(max-width:991px){
        .adm-sidebar{transform:translateX(-100%)}
        .adm-sidebar.open{transform:translateX(0)}
        .adm-main{margin-left:0}
    }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<aside class="adm-sidebar" id="adminSidebar">
    {{-- Brand --}}
    <div class="adm-brand">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
            <span class="adm-brand-name">☕ Nikalua</span>
            <span class="adm-brand-sub">Admin Panel</span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="adm-nav">
        <span class="adm-nav-label">Overview</span>
        <a href="{{ route('admin.dashboard') }}"
           class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>Dashboard
        </a>

        <span class="adm-nav-label">Manajemen</span>
        <a href="{{ route('admin.products.index') }}"
           class="adm-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>Produk
        </a>
        <a href="{{ route('admin.orders.index') }}"
           class="adm-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i>Pesanan
            @php $pending = \App\Models\Order::where('status','pending')->count() @endphp
            @if($pending)<span class="adm-nav-badge">{{ $pending }}</span>@endif
        </a>
        <a href="{{ route('admin.payments.index') }}"
           class="adm-nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card-2-back"></i>Pembayaran
            @php $pendingPay = \App\Models\Payment::where('status','pending')->count() @endphp
            @if($pendingPay)<span class="adm-nav-badge">{{ $pendingPay }}</span>@endif
        </a>

        <span class="adm-nav-label">Akun</span>
        <a href="{{ route('home') }}" class="adm-nav-link" target="_blank">
            <i class="bi bi-shop"></i>Lihat Toko
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="adm-nav-link w-100 text-start border-0 bg-transparent" style="color:rgba(250,240,230,.5)">
                <i class="bi bi-box-arrow-left"></i>Logout
            </button>
        </form>
    </nav>

    {{-- User footer --}}
    <div class="adm-sidebar-footer">
        <div class="adm-user-row">
            <div class="adm-user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
            <div class="overflow-hidden">
                <p class="adm-user-name text-truncate mb-0">{{ auth()->user()->name }}</p>
                <p class="adm-user-role mb-0">Administrator</p>
            </div>
        </div>
    </div>
</aside>

{{-- Main content --}}
<div class="adm-main">
    {{-- Topbar --}}
    <div class="adm-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="adm-topbar-btn d-lg-none" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="adm-page-title">@yield('page-title', 'Dashboard')</h6>
        </div>
        <div class="adm-topbar-actions">
            <a href="{{ route('home') }}" target="_blank" class="adm-topbar-btn" title="Lihat Toko">
                <i class="bi bi-shop"></i>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="adm-topbar-btn" title="Pesanan">
                <i class="bi bi-receipt"></i>
            </a>
        </div>
    </div>

    {{-- Flash --}}
    <div class="px-4 pt-3">
        @foreach(['success'=>'success','error'=>'danger'] as $type=>$cls)
            @if(session($type))
            <div class="adm-alert adm-alert-{{ $cls }} alert-dismissible fade show">
                <i class="bi bi-{{ $cls==='success'?'check-circle':'exclamation-circle' }} flex-shrink-0"></i>
                <span>{{ session($type) }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:.65rem"></button>
            </div>
            @endif
        @endforeach
    </div>

    {{-- Page content --}}
    <div class="adm-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('adminSidebar').classList.toggle('open');
});
</script>
@stack('scripts')
</body>
</html>