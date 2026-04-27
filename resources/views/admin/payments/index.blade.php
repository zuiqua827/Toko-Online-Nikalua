@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('page-kicker', 'Payment Queue')
@section('page-title', 'Payment Verification')
@section('page-subtitle', 'Periksa bukti transfer pelanggan, lalu verifikasi atau tolak tanpa mengubah alur pembayaran yang sudah aktif.')

@php
    $paymentIcon = static function (?string $method): string {
        return match ($method) {
            'bank_transfer' => 'bank',
            'e_wallet' => 'phone',
            'cash' => 'cash-coin',
            default => 'wallet2',
        };
    };
@endphp

@section('page-toolbar')
    <a href="{{ route('admin.orders.index') }}" class="btn-adm btn-adm-ghost">
        <i class="bi bi-receipt-cutoff"></i>Lihat pesanan
    </a>
@endsection

@section('content')
@if($payments->count())
    <div class="d-flex flex-column gap-4">
        @foreach($payments as $payment)
            <article class="payment-card">
                <div class="payment-card__proof">
                    @if($payment->proof_image)
                        <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank">
                            <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti pembayaran {{ $payment->order->order_number }}">
                        </a>
                    @else
                        <div class="payment-card__proof-empty">
                            <i class="bi bi-image"></i>
                            <span>Tanpa bukti</span>
                        </div>
                    @endif
                </div>

                <div class="payment-card__body">
                    <div class="payment-card__header">
                        <div>
                            <span class="payment-card__eyebrow">{{ $payment->order->order_number }}</span>
                            <h2>{{ $payment->order->user->name }}</h2>
                            <p>{{ $payment->order->user->email }}</p>
                        </div>
                        <span class="status-badge status-pending">Pending</span>
                    </div>

                    <div class="payment-card__meta">
                        <div>
                            <span>Metode</span>
                            <strong><i class="bi bi-{{ $paymentIcon($payment->method) }} me-2"></i>{{ strtoupper(str_replace('_', ' ', $payment->method)) }}</strong>
                        </div>
                        <div>
                            <span>Nominal</span>
                            <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                        </div>
                        <div>
                            <span>Upload</span>
                            <strong>{{ $payment->updated_at->format('d M Y H:i') }}</strong>
                        </div>
                    </div>

                    <div class="payment-card__actions">
                        <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="btn-adm btn-adm-ghost">
                            <i class="bi bi-eye"></i>Buka Order
                        </a>

                        <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-adm btn-adm-success">
                                <i class="bi bi-patch-check"></i>Verifikasi
                            </button>
                        </form>

                        <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST" class="payment-card__reject">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="notes" class="form-control" placeholder="Alasan penolakan" value="Bukti pembayaran tidak valid.">
                            <button type="submit" class="btn-adm btn-adm-danger">
                                <i class="bi bi-x-circle"></i>Tolak
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $payments->links('vendor.pagination.nikalua') }}
    </div>
@else
    <div class="adm-card">
        <div class="adm-card-body text-center py-5">
            <i class="bi bi-wallet2 fs-1 text-secondary"></i>
            <h2 class="mt-3 mb-2">Tidak ada pembayaran menunggu</h2>
            <p class="text-secondary mb-0">Semua pembayaran sudah diproses atau belum ada bukti baru yang masuk.</p>
        </div>
    </div>
@endif
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Queue Summary</h2>
        </div>
        <div class="adm-panel__body">
            <div class="payment-side-summary">
                <div><span>Total pending</span><strong>{{ $payments->total() }}</strong></div>
                <div><span>Transfer bank</span><strong>{{ $payments->getCollection()->where('method', 'bank_transfer')->count() }}</strong></div>
                <div><span>E-wallet</span><strong>{{ $payments->getCollection()->where('method', 'e_wallet')->count() }}</strong></div>
                <div><span>COD</span><strong>{{ $payments->getCollection()->where('method', 'cash')->count() }}</strong></div>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Workflow</h2>
        </div>
        <div class="adm-panel__body">
            <div class="payment-workflow">
                <div><i class="bi bi-1-circle"></i><span>Buka bukti pembayaran.</span></div>
                <div><i class="bi bi-2-circle"></i><span>Cek nominal dan order terkait.</span></div>
                <div><i class="bi bi-3-circle"></i><span>Verifikasi atau tolak dengan catatan.</span></div>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Quick Access</h2>
        </div>
        <div class="adm-panel__body d-grid gap-2">
            <a href="{{ route('admin.orders.index') }}" class="btn-adm btn-adm-ghost">
                <i class="bi bi-receipt-cutoff"></i>Daftar Pesanan
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn-adm btn-adm-primary">
                <i class="bi bi-house-door"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection

@push('styles')
<style>
.payment-card {
    display: grid;
    grid-template-columns: 240px minmax(0, 1fr);
    gap: 24px;
    padding: 24px;
    border-radius: 26px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
    border: 1px solid rgba(255, 255, 255, 0.96);
    box-shadow: var(--adm-shadow-sm);
}

.payment-card__proof a,
.payment-card__proof-empty {
    display: flex;
    width: 100%;
    min-height: 250px;
    border-radius: 26px;
    overflow: hidden;
    background: linear-gradient(180deg, #eef3fb 0%, #e2ebfa 100%);
    align-items: center;
    justify-content: center;
}

.payment-card__proof img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.payment-card__proof-empty {
    flex-direction: column;
    gap: 12px;
    color: var(--adm-accent-deep);
}

.payment-card__proof-empty i {
    font-size: 2.2rem;
}

.payment-card__header {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
    align-items: flex-start;
    flex-wrap: wrap;
}

.payment-card__eyebrow {
    display: inline-block;
    margin-bottom: 8px;
    font-size: 0.76rem;
    font-weight: 800;
    color: var(--adm-accent);
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.payment-card__header h2 {
    margin-bottom: 6px;
    font-size: 1.42rem;
}

.payment-card__header p {
    margin: 0;
    color: var(--adm-muted);
}

.payment-card__meta {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

.payment-card__meta div {
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.payment-card__meta span {
    display: block;
    margin-bottom: 4px;
    font-size: 0.76rem;
    font-weight: 800;
    color: var(--adm-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.payment-card__meta strong {
    display: inline-flex;
    align-items: center;
    font-family: var(--adm-font-heading);
}

.payment-card__actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: flex-start;
}

.payment-card__reject {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    flex: 1;
}

.payment-card__reject .form-control {
    min-width: 220px;
    flex: 1;
}

.payment-side-summary {
    display: grid;
    gap: 12px;
}

.payment-side-summary div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 15px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.payment-side-summary span {
    color: var(--adm-muted);
}

.payment-side-summary strong {
    font-family: var(--adm-font-heading);
}

.payment-workflow {
    display: grid;
    gap: 14px;
}

.payment-workflow div {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.payment-workflow i {
    color: var(--adm-accent);
}

@media (max-width: 991.98px) {
    .payment-card {
        grid-template-columns: 1fr;
    }

    .payment-card__meta {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767.98px) {
    .payment-card {
        padding: 18px;
        gap: 18px;
    }

    .payment-card__proof a,
    .payment-card__proof-empty {
        min-height: 210px;
        border-radius: 20px;
    }

    .payment-card__actions,
    .payment-card__reject {
        width: 100%;
        flex-direction: column;
    }

    .payment-card__actions > .btn-adm,
    .payment-card__actions > form,
    .payment-card__reject .btn-adm,
    .payment-card__reject .form-control {
        width: 100%;
    }
}

@media (max-width: 575.98px) {
    .payment-card__meta {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush
