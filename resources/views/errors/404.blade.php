@extends('layouts.app')
@section('title', 'Halaman Tidak Ditemukan')
@section('meta_title', '404 - Halaman Tidak Ditemukan')
@section('meta_description', 'Halaman yang Anda cari tidak ditemukan. Kembali ke beranda Nikalua Cafe.')
@section('meta_robots', 'noindex, follow')

@section('content')
<div class="container py-5 text-center" style="min-height:70vh;display:flex;align-items:center;justify-content:center;">
    <div>
        <div style="font-size:6rem;line-height:1;color:var(--caramel);opacity:.3;">404</div>
        <h2 class="fw-bold mb-3" style="font-family:var(--font-serif);">Halaman Tidak Ditemukan</h2>
        <p class="text-muted mb-4 mx-auto" style="max-width:420px;">
            Sepertinya halaman yang Anda cari telah dipindahkan, dihapus, atau tidak pernah ada.
        </p>
        <a href="{{ route('home') }}" class="btn-nikalua">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
        </a>
    </div>
</div>
@endsection

