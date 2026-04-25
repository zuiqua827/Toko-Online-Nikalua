@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="auth-page">
    <div class="auth-bg"><div class="auth-bg-pattern"></div></div>

    <div class="container auth-container">
        <div class="row g-0 auth-card-row">

            {{-- Left visual --}}
            <div class="col-lg-5 d-none d-lg-flex auth-visual">
                <div class="auth-visual-inner">
                    <div style="font-size:4.5rem;margin-bottom:20px;filter:drop-shadow(0 10px 24px rgba(212,168,75,.3))">🎉</div>
                    <h3 class="auth-visual-title">Gabung Bersama<br>Ribuan Pecinta Kopi</h3>
                    <p class="auth-visual-sub">
                        Daftar sekarang dan nikmati pengalaman berbelanja kopi premium dengan mudah, cepat, dan menyenangkan.
                    </p>
                    <div class="auth-perks">
                        @foreach(['Akses menu eksklusif','Notifikasi promo spesial','Riwayat pesanan lengkap','Pengiriman gratis!'] as $perk)
                        <div class="auth-perk-item">
                            <div class="auth-perk-check"><i class="bi bi-check-lg"></i></div>
                            <span>{{ $perk }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right form --}}
            <div class="col-lg-7">
                <div class="auth-form-wrap">
                    <div class="mb-4">
                        <a href="{{ route('home') }}" class="auth-brand">☕ Nikalua</a>
                    </div>
                    <h4 class="auth-title">Buat Akun Baru</h4>
                    <p class="auth-sub">Sudah punya akun?
                        <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
                    </p>

                    <form action="{{ route('register') }}" method="POST" class="mt-4">
                        @csrf

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="auth-field">
                                    <label class="form-label">Nama Lengkap</label>
                                    <div class="auth-input-wrap">
                                        <i class="bi bi-person auth-input-icon"></i>
                                        <input type="text" name="name"
                                               class="auth-input @error('name') is-invalid @enderror"
                                               placeholder="John Doe"
                                               value="{{ old('name') }}" required autofocus>
                                    </div>
                                    @error('name')<p class="auth-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="auth-field">
                                    <label class="form-label">Alamat Email</label>
                                    <div class="auth-input-wrap">
                                        <i class="bi bi-envelope auth-input-icon"></i>
                                        <input type="email" name="email"
                                               class="auth-input @error('email') is-invalid @enderror"
                                               placeholder="nama@email.com"
                                               value="{{ old('email') }}" required>
                                    </div>
                                    @error('email')<p class="auth-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="auth-field">
                                    <label class="form-label">Password</label>
                                    <div class="auth-input-wrap">
                                        <i class="bi bi-lock auth-input-icon"></i>
                                        <input type="password" id="pw1" name="password"
                                               class="auth-input @error('password') is-invalid @enderror"
                                               placeholder="Min. 8 karakter" required>
                                        <button type="button" class="auth-eye-btn" onclick="togglePw('pw1','eye1')">
                                            <i class="bi bi-eye" id="eye1"></i>
                                        </button>
                                    </div>
                                    @error('password')<p class="auth-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="auth-field">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <div class="auth-input-wrap">
                                        <i class="bi bi-lock-fill auth-input-icon"></i>
                                        <input type="password" id="pw2" name="password_confirmation"
                                               class="auth-input" placeholder="Ulangi password" required>
                                        <button type="button" class="auth-eye-btn" onclick="togglePw('pw2','eye2')">
                                            <i class="bi bi-eye" id="eye2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="auth-field mb-0">
                                    <label class="form-label">No. Telepon <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                                    <div class="auth-input-wrap">
                                        <i class="bi bi-telephone auth-input-icon"></i>
                                        <input type="text" name="phone"
                                               class="auth-input @error('phone') is-invalid @enderror"
                                               placeholder="08xxxxxxxxxx"
                                               value="{{ old('phone') }}">
                                    </div>
                                    @error('phone')<p class="auth-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="auth-field mb-0">
                                    <label class="form-label">Alamat <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
                                    <div class="auth-input-wrap">
                                        <i class="bi bi-geo-alt auth-input-icon" style="top:14px;"></i>
                                        <textarea name="address" rows="1"
                                                  class="auth-input @error('address') is-invalid @enderror"
                                                  placeholder="Alamat lengkap" style="padding-left:38px;resize:none">{{ old('address') }}</textarea>
                                    </div>
                                    @error('address')<p class="auth-error">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="auth-check-wrap mb-4 d-flex align-items-start gap-2">
                                <input type="checkbox" required class="auth-check mt-1">
                                <span style="font-size:.82rem;color:var(--text-muted)">
                                    Saya menyetujui <a href="#" class="auth-link">Syarat &amp; Ketentuan</a>
                                    dan <a href="#" class="auth-link">Kebijakan Privasi</a> Nikalua.
                                </span>
                            </label>
                            <button type="submit" class="btn-nikalua auth-submit-btn">
                                <i class="bi bi-person-plus"></i>Buat Akun Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.auth-page{min-height:calc(100vh - 64px);display:flex;align-items:center;position:relative;padding:40px 0}
.auth-bg{position:fixed;inset:0;z-index:-1;background:linear-gradient(135deg,var(--cream) 0%,var(--cream-light) 100%)}
.auth-bg-pattern{position:absolute;inset:0;background-image:radial-gradient(circle,rgba(107,53,34,.06) 1px,transparent 1px);background-size:28px 28px}
.auth-container{position:relative;z-index:2}
.auth-card-row{background:#fff;border-radius:var(--radius-xl);overflow:hidden;box-shadow:var(--shadow-lg);border:1px solid var(--border)}
.auth-visual{background:linear-gradient(145deg,var(--espresso) 0%,var(--brown-rich) 100%);flex-direction:column;align-items:center;justify-content:center;padding:48px 36px;text-align:center;position:relative;overflow:hidden}
.auth-visual::before{content:'';position:absolute;inset:0;background-image:radial-gradient(circle,rgba(212,168,75,.07) 1px,transparent 1px);background-size:24px 24px}
.auth-visual-inner{position:relative;z-index:2}
.auth-visual-title{font-family:var(--font-serif);font-size:1.6rem;font-weight:700;color:#fff;margin-bottom:10px}
.auth-visual-sub{font-size:.85rem;color:rgba(250,240,230,.6);line-height:1.7;margin-bottom:28px}
.auth-perks{display:flex;flex-direction:column;gap:10px;text-align:left}
.auth-perk-item{display:flex;align-items:center;gap:10px;font-size:.83rem;color:rgba(250,240,230,.75)}
.auth-perk-check{width:20px;height:20px;border-radius:50%;background:rgba(212,168,75,.25);display:flex;align-items:center;justify-content:center;font-size:.7rem;color:var(--gold);flex-shrink:0}
.auth-brand{font-family:var(--font-script);font-size:1.5rem;color:var(--brown-rich);text-decoration:none}
.auth-form-wrap{padding:44px 40px}
.auth-title{font-family:var(--font-serif);font-size:1.55rem;font-weight:700;color:var(--text-dark);margin-bottom:6px}
.auth-sub{font-size:.88rem;color:var(--text-muted)}
.auth-link{color:var(--caramel);text-decoration:none;font-weight:600}
.auth-link:hover{text-decoration:underline}
.auth-field{margin-bottom:16px}
.auth-input-wrap{position:relative;display:flex;align-items:center}
.auth-input-icon{position:absolute;left:14px;color:var(--text-muted);font-size:.9rem;pointer-events:none}
.auth-input{width:100%;padding:11px 42px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:.88rem;color:var(--text-dark);background:var(--cream-light);transition:var(--transition)}
.auth-input:focus{outline:none;border-color:var(--caramel);box-shadow:0 0 0 3px rgba(196,129,58,.1);background:#fff}
.auth-input.is-invalid{border-color:#ef4444}
.auth-eye-btn{position:absolute;right:12px;background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:.9rem;padding:4px;transition:var(--transition)}
.auth-eye-btn:hover{color:var(--caramel)}
.auth-error{font-size:.78rem;color:#ef4444;margin:5px 0 0}
.auth-check-wrap{cursor:pointer}
.auth-check{accent-color:var(--caramel)}
.auth-submit-btn{width:100%;justify-content:center;padding:13px 24px;font-size:.88rem}
@media(max-width:576px){.auth-form-wrap{padding:32px 20px}}
</style>
@endpush

@push('scripts')
<script>
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
}
</script>
@endpush