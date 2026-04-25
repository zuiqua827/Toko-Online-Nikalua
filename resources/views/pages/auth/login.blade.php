@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="auth-page">
    <div class="auth-bg">
        <div class="auth-bg-pattern"></div>
    </div>

    <div class="container auth-container">
        <div class="row g-0 auth-card-row">

            {{-- Left: Illustration --}}
            <div class="col-lg-5 d-none d-lg-flex auth-visual">
                <div class="auth-visual-inner">
                    <div class="auth-visual-cup">☕</div>
                    <h3 class="auth-visual-title">Selamat Datang<br>Kembali</h3>
                    <p class="auth-visual-sub">
                        Kopi favoritmu sudah menunggu.<br>
                        Masuk dan nikmati hari yang menyenangkan.
                    </p>
                    <div class="auth-visual-dots">
                        @foreach(range(1,5) as $d)
                        <span class="auth-dot {{ $d<=4 ? 'active' : '' }}"></span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right: Form --}}
            <div class="col-lg-7 auth-form-col">
                <div class="auth-form-wrap">
                    <div class="mb-4">
                        <a href="{{ route('home') }}" class="auth-brand">☕ Nikalua</a>
                    </div>
                    <h4 class="auth-title">Masuk ke Akun</h4>
                    <p class="auth-sub">Belum punya akun?
                        <a href="{{ route('register') }}" class="auth-link">Daftar gratis</a>
                    </p>

                    <form action="{{ route('login') }}" method="POST" class="mt-4">
                        @csrf

                        <div class="auth-field">
                            <label class="form-label">Alamat Email</label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-envelope auth-input-icon"></i>
                                <input type="email" name="email"
                                       class="auth-input @error('email') is-invalid @enderror"
                                       placeholder="nama@email.com"
                                       value="{{ old('email') }}" required autofocus>
                            </div>
                            @error('email')
                                <p class="auth-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label class="form-label">Password</label>
                            <div class="auth-input-wrap">
                                <i class="bi bi-lock auth-input-icon"></i>
                                <input type="password" id="authPassword" name="password"
                                       class="auth-input @error('password') is-invalid @enderror"
                                       placeholder="Masukkan password" required>
                                <button type="button" class="auth-eye-btn" onclick="togglePassword()">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="auth-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <label class="auth-check-wrap">
                                <input type="checkbox" name="remember" class="auth-check">
                                <span class="auth-check-label">Ingat saya</span>
                            </label>
                        </div>

                        <button type="submit" class="btn-nikalua auth-submit-btn">
                            <i class="bi bi-box-arrow-in-right"></i>Masuk Sekarang
                        </button>
                    </form>

                    <div class="auth-divider"><span>atau masuk sebagai demo</span></div>

                    <div class="auth-demo">
                        <div class="auth-demo-item">
                            <div class="auth-demo-icon">👤</div>
                            <div>
                                <p class="mb-0 fw-semibold" style="font-size:.82rem">User</p>
                                <p class="mb-0" style="font-size:.75rem;color:var(--text-muted)">user@nikalua.com / User@1234</p>
                            </div>
                        </div>
                        <div class="auth-demo-item">
                            <div class="auth-demo-icon">🛡️</div>
                            <div>
                                <p class="mb-0 fw-semibold" style="font-size:.82rem">Admin</p>
                                <p class="mb-0" style="font-size:.75rem;color:var(--text-muted)">admin@nikalua.com / Admin@1234</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.auth-page {
    min-height: calc(100vh - 64px);
    display: flex; align-items: center;
    position: relative; padding: 40px 0;
}
.auth-bg {
    position: fixed; inset: 0; z-index: -1;
    background: linear-gradient(135deg, var(--cream) 0%, var(--cream-light) 100%);
}
.auth-bg-pattern {
    position: absolute; inset: 0;
    background-image: radial-gradient(circle, rgba(107,53,34,.06) 1px, transparent 1px);
    background-size: 28px 28px;
}
.auth-container { position: relative; z-index: 2; }
.auth-card-row {
    background: #fff; border-radius: var(--radius-xl);
    overflow: hidden; box-shadow: var(--shadow-lg);
    border: 1px solid var(--border);
    min-height: 580px;
}

/* Visual side */
.auth-visual {
    background: linear-gradient(145deg, var(--espresso) 0%, var(--brown-rich) 100%);
    flex-direction: column; align-items: center; justify-content: center;
    padding: 48px 40px; text-align: center; position: relative; overflow: hidden;
}
.auth-visual::before {
    content:''; position:absolute; inset:0;
    background-image: radial-gradient(circle, rgba(212,168,75,.07) 1px, transparent 1px);
    background-size: 24px 24px;
}
.auth-visual-inner { position: relative; z-index: 2; }
.auth-visual-cup {
    font-size: 5rem; line-height: 1; margin-bottom: 24px;
    filter: drop-shadow(0 10px 24px rgba(212,168,75,.3));
    animation: floatCup 4s ease-in-out infinite;
}
@keyframes floatCup{ 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
.auth-visual-title {
    font-family: var(--font-serif); font-size: 1.7rem;
    font-weight: 700; color: #fff; margin-bottom: 12px;
}
.auth-visual-sub { font-size: .88rem; color: rgba(250,240,230,.6); line-height: 1.7; margin-bottom: 32px; }
.auth-visual-dots { display: flex; gap: 6px; justify-content: center; }
.auth-dot { width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,.2); }
.auth-dot.active { background: var(--gold); width: 18px; border-radius: 3px; }

/* Form side */
.auth-form-col { padding: 0; }
.auth-form-wrap { padding: 48px 40px; height: 100%; }
.auth-brand {
    font-family: var(--font-script); font-size: 1.5rem;
    color: var(--brown-rich); text-decoration: none;
}
.auth-title {
    font-family: var(--font-serif); font-size: 1.6rem;
    font-weight: 700; color: var(--text-dark); margin-bottom: 6px;
}
.auth-sub { font-size: .88rem; color: var(--text-muted); }
.auth-link { color: var(--caramel); text-decoration: none; font-weight: 600; }
.auth-link:hover { text-decoration: underline; }

/* Fields */
.auth-field { margin-bottom: 20px; }
.auth-input-wrap {
    position: relative;
    display: flex; align-items: center;
}
.auth-input-icon {
    position: absolute; left: 14px;
    color: var(--text-muted); font-size: .9rem; pointer-events: none;
}
.auth-input {
    width: 100%; padding: 11px 42px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: .9rem; color: var(--text-dark);
    background: var(--cream-light);
    transition: var(--transition);
}
.auth-input:focus {
    outline: none; border-color: var(--caramel);
    box-shadow: 0 0 0 3px rgba(196,129,58,.1);
    background: #fff;
}
.auth-input.is-invalid { border-color: #ef4444; }
.auth-eye-btn {
    position: absolute; right: 12px;
    background: none; border: none; cursor: pointer;
    color: var(--text-muted); font-size: .9rem; padding: 4px;
    transition: var(--transition);
}
.auth-eye-btn:hover { color: var(--caramel); }
.auth-error { font-size: .78rem; color: #ef4444; margin: 5px 0 0; }

/* Remember */
.auth-check-wrap { display: flex; align-items: center; gap: 8px; cursor: pointer; }
.auth-check { width: 16px; height: 16px; accent-color: var(--caramel); cursor: pointer; }
.auth-check-label { font-size: .83rem; color: var(--text-muted); }

/* Submit */
.auth-submit-btn { width: 100%; justify-content: center; padding: 13px 24px; font-size: .88rem; }

/* Divider */
.auth-divider {
    display: flex; align-items: center; gap: 12px;
    margin: 20px 0; font-size: .75rem; color: var(--text-muted); letter-spacing: .3px;
}
.auth-divider::before,.auth-divider::after {
    content:''; flex:1; height:1px; background: var(--border);
}

/* Demo */
.auth-demo { display: flex; flex-direction: column; gap: 8px; }
.auth-demo-item {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 14px; border-radius: var(--radius-sm);
    background: var(--cream); border: 1px solid var(--border);
}
.auth-demo-icon { font-size: 1.3rem; flex-shrink: 0; }

@media (max-width: 576px) { .auth-form-wrap { padding: 32px 24px; } }
</style>
@endpush

@push('scripts')
<script>
function togglePassword() {
    const input   = document.getElementById('authPassword');
    const icon    = document.getElementById('eyeIcon');
    const isPass  = input.type === 'password';
    input.type    = isPass ? 'text' : 'password';
    icon.className= isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
}
</script>
@endpush