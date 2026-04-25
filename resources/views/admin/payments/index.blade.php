@extends('layouts.admin')
@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1">Verifikasi Pembayaran</h2>
            <p class="text-muted mb-0" style="font-size:.88rem">Kelola bukti pembayaran dari pelanggan</p>
        </div>
    </div>

    @if($payments->isEmpty())
    <div class="text-center py-5">
        <div style="font-size:4rem;opacity:.15">💸</div>
        <h5 class="fw-bold text-dark mt-3">Tidak Ada Pembayaran Menunggu</h5>
        <p class="text-muted" style="font-size:.9rem">Semua pembayaran sudah diverifikasi.</p>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Tanggal Upload</th>
                    <th>Bukti</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td>
                        <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="fw-semibold text-decoration-none">
                            {{ $payment->order->order_number }}
                        </a>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:.8rem">
                                {{ strtoupper(substr($payment->order->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="mb-0 fw-medium" style="font-size:.85rem">{{ $payment->order->user->name }}</p>
                                <p class="mb-0 text-muted" style="font-size:.75rem">{{ $payment->order->user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        @php $ml=['bank_transfer'=>'🏦 Transfer','e_wallet'=>'📱 E-Wallet','cash'=>'💵 COD'] @endphp
                        <span class="badge bg-light text-dark border">{{ $ml[$payment->method] ?? $payment->method }}</span>
                    </td>
                    <td class="fw-semibold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td class="text-muted" style="font-size:.85rem">{{ $payment->updated_at->format('d M Y, H:i') }}</td>
                    <td>
                        @if($payment->proof_image)
                        <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-image"></i> Lihat
                        </a>
                        @else
                        <span class="text-muted" style="font-size:.8rem">—</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Verifikasi pembayaran ini?')">
                                    <i class="bi bi-check-lg"></i> Verifikasi
                                </button>
                            </form>
                            <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="notes" value="Bukti pembayaran tidak valid.">
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak pembayaran ini?')">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $payments->links('vendor.pagination.nikalua') }}
    </div>
    @endif
</div>
@endsection

