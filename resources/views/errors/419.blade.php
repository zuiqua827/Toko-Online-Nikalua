@extends('layouts.app')
@section('title', 'Sesi Berakhir')
@section('meta_title', '419 - Sesi Berakhir')
@section('meta_description', 'Sesi Anda telah berakhir. Silakan refresh halaman dan coba lagi.')
@section('meta_robots', 'noindex, follow')

@section('content')
<div class="container py-5 text-center" style="min-height:70vh;display:flex;align-items:center;justify-content:center;">
    <div>
        <div style="font-size:6rem;line-height:1;color:var(--caramel);opacity:.3;">419</div>
        <h2 class="fw-bold mb-3" style="font-family:var(--font-serif);">Sesi Berakhir</h2>
        <p class="text-muted mb-4 mx-auto" style="max-width:420px;">
            Halaman telah kedaluwarsa karena tidak aktif terlalu lama. Silakan refresh dan coba lagi.
        </p>
        <a href="{{ url()->previous() }}" class="btn-nikalua" onclick="event.preventDefault(); window.location.reload();">
            <i class="bi bi-arrow-clockwise me-2"></i>Refresh Halaman
        </a>
    </div>
</div>
@endsection

