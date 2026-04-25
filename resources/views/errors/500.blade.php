@extends('layouts.app')
@section('title', 'Terjadi Kesalahan')
@section('meta_title', '500 - Terjadi Kesalahan')
@section('meta_description', 'Terjadi kesalahan pada server. Tim kami sedang memperbaikinya.')
@section('meta_robots', 'noindex, follow')

@section('content')
<div class="container py-5 text-center" style="min-height:70vh;display:flex;align-items:center;justify-content:center;">
    <div>
        <div style="font-size:6rem;line-height:1;color:var(--caramel);opacity:.3;">500</div>
        <h2 class="fw-bold mb-3" style="font-family:var(--font-serif);">Terjadi Kesalahan</h2>
        <p class="text-muted mb-4 mx-auto" style="max-width:420px;">
            Maaf, terjadi kesalahan pada server kami. Tim Nikalua sedang memperbaikinya. Silakan coba lagi nanti.
        </p>
        <a href="{{ route('home') }}" class="btn-nikalua">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
        </a>
    </div>
</div>
@endsection

