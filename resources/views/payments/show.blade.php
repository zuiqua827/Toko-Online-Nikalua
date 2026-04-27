@extends('layouts.app')
@section('title', 'Detail Pembayaran - ' . $payment->order->order_number)

@php
    $statusLabel = [
        'unpaid' => 'Belum Bayar',
        'pending' => 'Menunggu Verifikasi',
        'verified' => 'Lunas',
        'failed' => 'Ditolak',
    ][$payment->status] ?? ucfirst($payment->status);

    $methodLabel = [
        'bank_transfer' => 'Transfer Bank',
        'e_wallet' => 'E-Wallet',
        'cash' => 'COD / Bayar di Tempat',
    ][$payment->method] ?? strtoupper(str_replace('_', ' ', $payment->method));

    $methodIcon = [
        'bank_transfer' => 'bank',
        'e_wallet' => 'phone',
        'cash' => 'cash-coin',
    ][$payment->method] ?? 'wallet2';

    $statusTone = [
        'unpaid' => 'muted',
        'pending' => 'warning',
        'verified' => 'success',
        'failed' => 'danger',
    ][$payment->status] ?? 'muted';

    $canUploadProof = $payment->status === 'unpaid'
        && $payment->method !== 'cash'
        && $payment->order->status !== 'cancelled';
@endphp

@section('content')
<div class="container py-5">
    <nav class="pay-detail-breadcrumb mb-4" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <i class="bi bi-chevron-right"></i>
        <a href="{{ route('orders.index') }}">Pesanan Saya</a>
        <i class="bi bi-chevron-right"></i>
        <a href="{{ route('orders.show', $payment->order_id) }}">{{ $payment->order->order_number }}</a>
        <i class="bi bi-chevron-right"></i>
        <span>Pembayaran</span>
    </nav>

    <div class="pay-detail-layout">
        <section class="pay-detail-main">
            <article class="pay-detail-card">
                <div class="pay-detail-card__header">
                    <div class="pay-detail-card__icon">
                        <i class="bi bi-{{ $methodIcon }}"></i>
                    </div>
                    <div class="pay-detail-card__heading">
                        <p>Pembayaran Pesanan</p>
                        <h1>{{ $payment->order->order_number }}</h1>
                    </div>
                    <span class="pay-detail-status pay-detail-status--{{ $statusTone }}">{{ $statusLabel }}</span>
                </div>

                <div class="pay-detail-meta">
                    <div>
                        <span>Metode</span>
                        <strong>{{ $methodLabel }}</strong>
                    </div>
                    <div>
                        <span>Nominal</span>
                        <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span>Dibuat</span>
                        <strong>{{ $payment->created_at->translatedFormat('d F Y, H:i') }} WIB</strong>
                    </div>
                    <div>
                        <span>Terakhir update</span>
                        <strong>{{ $payment->updated_at->translatedFormat('d F Y, H:i') }} WIB</strong>
                    </div>
                </div>

                @if($payment->paid_at)
                    <div class="pay-detail-note pay-detail-note--success">
                        <i class="bi bi-patch-check"></i>
                        <span>Diverifikasi pada {{ $payment->paid_at->translatedFormat('d F Y, H:i') }} WIB.</span>
                    </div>
                @endif

                @if($payment->notes)
                    <div class="pay-detail-note">
                        <i class="bi bi-chat-left-text"></i>
                        <span>{{ $payment->notes }}</span>
                    </div>
                @endif

                <div class="pay-detail-proof">
                    <div class="pay-detail-proof__head">
                        <h2>Bukti Pembayaran</h2>
                        @if($payment->proof_image)
                            <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank">Buka penuh</a>
                        @endif
                    </div>

                    @if($payment->proof_image)
                        <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="pay-detail-proof__frame">
                            <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti pembayaran {{ $payment->order->order_number }}">
                        </a>
                    @else
                        <div class="pay-detail-proof__empty">
                            <i class="bi bi-image"></i>
                            <p>Belum ada bukti pembayaran yang diunggah.</p>
                        </div>
                    @endif
                </div>
            </article>

            @if($canUploadProof)
                <article class="pay-detail-card pay-detail-card--accent">
                    <div class="pay-detail-card__subhead">
                        <h2>Upload Bukti Pembayaran</h2>
                        <p>Unggah gambar transfer yang jelas agar proses verifikasi lebih cepat.</p>
                    </div>

                    <form action="{{ route('orders.payment.proof', $payment->order_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label for="proofFile" class="pay-upload">
                            <input type="file" id="proofFile" name="proof_image" accept="image/jpeg,image/png,image/jpg" class="d-none" required onchange="previewProof(event)">
                            <div id="uploadPlaceholder" class="pay-upload__placeholder">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <strong>Pilih gambar bukti transfer</strong>
                                <span>Format JPG atau PNG, maksimal 2 MB.</span>
                            </div>
                            <img id="uploadPreview" class="pay-upload__preview d-none" src="" alt="Preview bukti pembayaran">
                        </label>

                        @error('proof_image')
                            <p class="pay-upload__error">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="btn-nikalua w-100 justify-content-center mt-3">
                            <i class="bi bi-send-fill"></i>Kirim Bukti Pembayaran
                        </button>
                    </form>
                </article>
            @elseif($payment->method === 'cash')
                <article class="pay-detail-card">
                    <div class="pay-detail-banner pay-detail-banner--info">
                        <i class="bi bi-info-circle-fill"></i>
                        <div>
                            <strong>Pembayaran dilakukan saat pesanan diterima.</strong>
                            <p class="mb-0">Metode COD tidak memerlukan upload bukti transfer.</p>
                        </div>
                    </div>
                </article>
            @elseif($payment->status === 'pending')
                <article class="pay-detail-card">
                    <div class="pay-detail-banner pay-detail-banner--warning">
                        <i class="bi bi-hourglass-split"></i>
                        <div>
                            <strong>Bukti pembayaran sedang diperiksa.</strong>
                            <p class="mb-0">Admin akan memverifikasi pembayaran secepat mungkin.</p>
                        </div>
                    </div>
                </article>
            @elseif($payment->status === 'verified')
                <article class="pay-detail-card">
                    <div class="pay-detail-banner pay-detail-banner--success">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>
                            <strong>Pembayaran sudah selesai diverifikasi.</strong>
                            <p class="mb-0">Pesanan akan diproses sesuai status order saat ini.</p>
                        </div>
                    </div>
                </article>
            @elseif($payment->status === 'failed')
                <article class="pay-detail-card">
                    <div class="pay-detail-banner pay-detail-banner--danger">
                        <i class="bi bi-x-circle-fill"></i>
                        <div>
                            <strong>Pembayaran ditolak.</strong>
                            <p class="mb-0">Periksa catatan admin dan unggah bukti baru bila diperlukan.</p>
                        </div>
                    </div>
                </article>
            @endif
        </section>

        <aside class="pay-detail-side">
            <article class="pay-detail-card">
                <div class="pay-detail-card__subhead">
                    <h2>Ringkasan</h2>
                    <p>Detail singkat nominal pembayaran pesanan ini.</p>
                </div>

                <div class="pay-detail-summary">
                    <div><span>Subtotal</span><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></div>
                    <div><span>Ongkir</span><strong>Termasuk total</strong></div>
                    <div class="pay-detail-summary__total"><span>Total Dibayar</span><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></div>
                </div>
            </article>

            <article class="pay-detail-card">
                <div class="pay-detail-card__subhead">
                    <h2>Aksi Cepat</h2>
                    <p>Akses halaman yang paling sering dibutuhkan dari sini.</p>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('orders.show', $payment->order_id) }}" class="btn-nikalua-ghost justify-content-center">
                        <i class="bi bi-arrow-left"></i>Kembali ke Detail Pesanan
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn-nikalua-ghost justify-content-center">
                        <i class="bi bi-clock-history"></i>Riwayat Pesanan
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-nikalua justify-content-center">
                        <i class="bi bi-bag-plus"></i>Pesan Lagi
                    </a>
                </div>
            </article>
        </aside>
    </div>
</div>
@endsection

@push('styles')
<style>
.pay-detail-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 0.82rem;
    color: var(--text-muted);
}

.pay-detail-breadcrumb a {
    color: inherit;
    text-decoration: none;
}

.pay-detail-breadcrumb a:hover {
    color: var(--caramel);
}

.pay-detail-breadcrumb i {
    font-size: 0.7rem;
    opacity: 0.55;
}

.pay-detail-breadcrumb span {
    color: var(--text-dark);
    font-weight: 600;
}

.pay-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 24px;
    align-items: start;
}

.pay-detail-main,
.pay-detail-side {
    display: grid;
    gap: 24px;
}

.pay-detail-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    padding: 22px;
}

.pay-detail-card--accent {
    background: linear-gradient(180deg, #fffdfa 0%, #fff7ef 100%);
}

.pay-detail-card__header {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.pay-detail-card__icon {
    width: 48px;
    height: 48px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #fdf0e0;
    color: var(--caramel);
    font-size: 1.15rem;
    flex-shrink: 0;
}

.pay-detail-card__heading {
    min-width: 0;
}

.pay-detail-card__heading p {
    margin: 0 0 4px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-muted);
}

.pay-detail-card__heading h1,
.pay-detail-card__subhead h2,
.pay-detail-proof__head h2 {
    margin: 0;
    font-family: var(--font-serif);
    font-size: 1.28rem;
    color: var(--text-dark);
}

.pay-detail-card__subhead {
    margin-bottom: 16px;
}

.pay-detail-card__subhead p {
    margin: 6px 0 0;
    color: var(--text-muted);
    font-size: 0.86rem;
    line-height: 1.6;
}

.pay-detail-status {
    margin-left: auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    white-space: nowrap;
}

.pay-detail-status--muted {
    background: #f3f4f6;
    color: #6b7280;
}

.pay-detail-status--warning {
    background: #fff7d8;
    color: #9a6700;
}

.pay-detail-status--success {
    background: #e8f8ec;
    color: #15803d;
}

.pay-detail-status--danger {
    background: #ffe8e8;
    color: #b91c1c;
}

.pay-detail-meta {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.pay-detail-meta div,
.pay-detail-summary div {
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--cream-light);
}

.pay-detail-meta span,
.pay-detail-summary span {
    display: block;
    margin-bottom: 4px;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-muted);
}

.pay-detail-meta strong,
.pay-detail-summary strong {
    color: var(--text-dark);
    line-height: 1.45;
}

.pay-detail-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 14px;
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--cream);
    color: var(--text-body);
}

.pay-detail-note i {
    color: var(--caramel);
    margin-top: 2px;
}

.pay-detail-note--success {
    background: #eef9f1;
    color: #166534;
}

.pay-detail-proof {
    margin-top: 22px;
}

.pay-detail-proof__head {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: center;
    margin-bottom: 14px;
}

.pay-detail-proof__head a {
    font-size: 0.84rem;
    font-weight: 700;
    color: var(--caramel);
    text-decoration: none;
}

.pay-detail-proof__frame,
.pay-detail-proof__empty {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 280px;
    border-radius: 24px;
    overflow: hidden;
    background: var(--cream);
    border: 1px solid var(--border);
}

.pay-detail-proof__frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.pay-detail-proof__empty {
    flex-direction: column;
    gap: 10px;
    color: var(--text-muted);
    text-align: center;
    padding: 20px;
}

.pay-detail-proof__empty i {
    font-size: 2rem;
}

.pay-upload {
    display: block;
}

.pay-upload__placeholder,
.pay-upload__preview {
    width: 100%;
    min-height: 220px;
    border-radius: 24px;
    border: 2px dashed var(--border);
    background: #fff;
}

.pay-upload__placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-align: center;
    padding: 24px;
    cursor: pointer;
    transition: var(--transition);
}

.pay-upload__placeholder:hover {
    border-color: var(--caramel);
    background: var(--cream-light);
}

.pay-upload__placeholder i {
    font-size: 2rem;
    color: var(--caramel);
}

.pay-upload__placeholder strong {
    color: var(--text-dark);
}

.pay-upload__placeholder span {
    font-size: 0.84rem;
    color: var(--text-muted);
}

.pay-upload__preview {
    object-fit: contain;
    padding: 12px;
}

.pay-upload__error {
    margin: 10px 0 0;
    color: #dc2626;
    font-size: 0.82rem;
}

.pay-detail-banner {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 18px;
    border-radius: 18px;
}

.pay-detail-banner i {
    margin-top: 2px;
    font-size: 1.1rem;
}

.pay-detail-banner strong {
    display: block;
    margin-bottom: 4px;
}

.pay-detail-banner--info {
    background: #eff6ff;
    color: #1d4ed8;
}

.pay-detail-banner--warning {
    background: #fff7d8;
    color: #9a6700;
}

.pay-detail-banner--success {
    background: #eef9f1;
    color: #166534;
}

.pay-detail-banner--danger {
    background: #fff1f2;
    color: #b91c1c;
}

.pay-detail-summary {
    display: grid;
    gap: 12px;
}

.pay-detail-summary__total strong {
    font-family: var(--font-serif);
    font-size: 1.15rem;
    color: var(--brown-rich);
}

@media (max-width: 991.98px) {
    .pay-detail-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    .pay-detail-meta {
        grid-template-columns: 1fr;
    }

    .pay-detail-proof__head {
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 575.98px) {
    .pay-detail-card {
        padding: 18px;
    }

    .pay-detail-status {
        width: 100%;
        margin-left: 0;
    }

    .pay-detail-proof__frame,
    .pay-detail-proof__empty,
    .pay-upload__placeholder,
    .pay-upload__preview {
        min-height: 210px;
        border-radius: 20px;
    }
}
</style>
@endpush

@push('scripts')
<script>
function previewProof(event) {
    const file = event.target.files[0];
    if (!file) return;

    const preview = document.getElementById('uploadPreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const reader = new FileReader();

    reader.onload = ({ target }) => {
        preview.src = target.result;
        preview.classList.remove('d-none');
        placeholder.classList.add('d-none');
    };

    reader.readAsDataURL(file);
}
</script>
@endpush
