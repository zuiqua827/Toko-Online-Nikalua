@extends('layouts.app')
@section('title', 'Detail Pembayaran — ' . $payment->order->order_number)

@section('content')
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav class="mb-4">
        <div class="nk-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('orders.index') }}">Pesanan Saya</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('orders.show', $payment->order_id) }}">{{ $payment->order->order_number }}</a>
            <i class="bi bi-chevron-right"></i>
            <span>Pembayaran</span>
        </div>
    </nav>

    <div class="row g-4">

        {{-- LEFT --}}
        <div class="col-lg-8">

            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-credit-card" style="color:var(--caramel)"></i>
                    </div>
                    <h5 class="od-card-title">Detail Pembayaran</h5>
                    <span class="ms-auto status-badge status-{{ $payment->status }}">
                        @php $pl=['unpaid'=>'Belum Bayar','pending'=>'Menunggu Verifikasi','verified'=>'Lunas','failed'=>'Ditolak'] @endphp
                        {{ $pl[$payment->status] ?? $payment->status }}
                    </span>
                </div>
                <div class="od-card-body">

                    <div class="od-pay-meta mb-0">
                        <div class="od-pay-meta-item">
                            <span class="od-pay-meta-label">Nomor Order</span>
                            <span class="od-pay-meta-val">{{ $payment->order->order_number }}</span>
                        </div>
                        <div class="od-pay-meta-item">
                            <span class="od-pay-meta-label">Metode</span>
                            <span class="od-pay-meta-val">
                                @php $ml=['bank_transfer'=>'🏦 Transfer Bank','e_wallet'=>'📱 E-Wallet','cash'=>'💵 COD'] @endphp
                                {{ $ml[$payment->method] ?? $payment->method }}
                            </span>
                        </div>
                        <div class="od-pay-meta-item">
                            <span class="od-pay-meta-label">Nominal</span>
                            <span class="od-pay-meta-val">Rp {{ number_format($payment->amount, 0,',','.') }}</span>
                        </div>
                        <div class="od-pay-meta-item">
                            <span class="od-pay-meta-label">Tanggal</span>
                            <span class="od-pay-meta-val">{{ $payment->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        </div>

                    @if($payment->paid_at)
                    <div class="mt-3 pt-3" style="border-top:1px solid var(--border)">
                        <div class="d-flex justify-content-between">
                            <span style="font-size:.82rem;color:var(--text-muted)">Diverifikasi pada</span>
                            <span style="font-size:.82rem;font-weight:600">{{ $payment->paid_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        </div>
                    @endif

                    @if($payment->notes)
                    <div class="od-notes mt-3">
                        <p class="od-notes-label"><i class="bi bi-chat-text me-1"></i>Catatan Admin</p>
                        <p class="od-notes-text">{{ $payment->notes }}</p>
                    </div>
                    @endif
                </div>

            {{-- Upload proof if unpaid and not cash --}}
            @if($payment->status === 'unpaid' && $payment->method !== 'cash' && $payment->order->status !== 'cancelled')
            <div class="od-card od-card--gold">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:rgba(212,168,75,.15)">
                        <i class="bi bi-upload" style="color:var(--gold)"></i>
                    </div>
                    <h5 class="od-card-title">Upload Bukti Pembayaran</h5>
                </div>
                <div class="od-card-body">
                    <form action="{{ route('orders.payment.proof', $payment->order_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="od-upload-area" onclick="document.getElementById('proofFile').click()">
                            <input type="file" id="proofFile" name="proof_image"
                                   accept="image/jpeg,image/png,image/jpg"
                                   class="d-none" required
                                   onchange="previewProof(event)">
                            <div id="uploadPlaceholder" class="od-upload-placeholder">
                                <i class="bi bi-cloud-upload od-upload-ico"></i>
                                <p class="od-upload-text">Klik untuk pilih gambar bukti transfer</p>
                                <p class="od-upload-hint">JPG, PNG — Maks. 2MB</p>
                            </div>
                            <img id="uploadPreview" class="od-upload-preview d-none" src="" alt="">
                        </div>
                        @error('proof_image')
                            <p class="od-field-error">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="btn-nikalua w-100 justify-content-center mt-3">
                            <i class="bi bi-send-fill"></i>Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- RIGHT --}}
        <div class="col-lg-4">
            <div class="od-card mb-4">
                <div class="od-card-header">
                    <div class="od-card-icon-wrap" style="background:#fdf0e0">
                        <i class="bi bi-receipt" style="color:var(--caramel)"></i>
                    </div>
                    <h5 class="od-card-title">Ringkasan</h5>
                </div>
                <div class="od-card-body">
                    <div class="od-sum-line"><span>Subtotal</span><span>Rp {{ number_format($payment->amount,0,',','.') }}</span></div>
                    <div class="od-sum-line"><span>Pengiriman</span><span style="color:#22c55e;font-weight:600">Gratis</span></div>
                    <div class="od-sum-total">
                        <span>Total Dibayar</span>
                        <span>Rp {{ number_format($payment->amount,0,',','.') }}</span>
                    </div>
            </div>

            <div class="d-flex flex-column gap-2">
                <a href="{{ route('orders.show', $payment->order_id) }}" class="btn-nikalua-ghost justify-content-center">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Detail Pesanan
                </a>
            </div>
    </div>
@endsection

@push('scripts')
<script>
function previewProof(e) {
    const file    = e.target.files[0];
    if (!file) return;
    const preview = document.getElementById('uploadPreview');
    const holder  = document.getElementById('uploadPlaceholder');
    const reader  = new FileReader();
    reader.onload = ev => {
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
        holder.classList.add('d-none');
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
