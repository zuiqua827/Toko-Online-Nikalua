@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('meta_title', '403 - Akses Ditolak')
@section('meta_description', 'Anda tidak memiliki izin untuk mengakses halaman ini.')
@section('meta_robots', 'noindex, follow')

@section('content')
<div class="container py-5 text-center" style="min-height:70vh;display:flex;align-items:center;justify-content:center;">
    <div>
        <div style="font-size:6rem;line-height:1;color:var(--caramel);opacity:.3;">403</div>
        <h2 class="fw-bold mb-3" style="font-family:var(--font-serif);">Akses Ditolak</h2>
        <p class="text-muted mb-4 mx-auto" style="max-width:420px;">
            Anda tidak memiliki izin untuk mengakses halaman ini. Silakan login dengan akun yang sesuai.
        </p>
        <a href="{{ route('home') }}" class="btn-nikalua">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
        </a>
    </div>
</div>
@endsection

