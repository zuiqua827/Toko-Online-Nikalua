@extends('layouts.app')
@section('title', 'Terlalu Banyak Permintaan')
@section('meta_title', '429 - Terlalu Banyak Permintaan')
@section('meta_description', 'Anda telah melakukan terlalu banyak permintaan. Silakan tunggu sebentar.')
@section('meta_robots', 'noindex, follow')

@section('content')
<div class="container py-5 text-center" style="min-height:70vh;display:flex;align-items:center;justify-content:center;">
    <div>
        <div style="font-size:6rem;line-height:1;color:var(--caramel);opacity:.3;">429</div>
        <h2 class="fw-bold mb-3" style="font-family:var(--font-serif);">Terlalu Banyak Permintaan</h2>
        <p class="text-muted mb-4 mx-auto" style="max-width:420px;">
            Anda telah melakukan terlalu banyak permintaan dalam waktu singkat. Silakan tunggu beberapa saat dan coba lagi.
        </p>
        <a href="{{ route('home') }}" class="btn-nikalua">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
        </a>
    </div>
</div>
@endsection

