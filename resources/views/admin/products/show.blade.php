@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page-kicker', 'Product Details')
@section('page-title', $product->name)
@section('page-subtitle', 'Ringkasan produk, performa penjualan, dan histori order untuk item yang sedang Anda buka.')

@section('page-toolbar')
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-adm btn-adm-primary">
            <i class="bi bi-pencil-square"></i>Edit Produk
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">
            <i class="bi bi-arrow-left"></i>Kembali
        </a>
    </div>
@endsection

@section('content')
<div class="adm-card mb-4">
    <div class="adm-card-body">
        <div class="prod-show">
            <div class="prod-show__media">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <i class="bi bi-cup-hot"></i>
                @endif
            </div>

            <div class="prod-show__body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="status-badge {{ $product->is_available ? 'status-delivered' : 'status-cancelled' }}">
                        {{ $product->is_available ? 'Published' : 'Hidden' }}
                    </span>
                    @if($product->is_best_seller)
                        <span class="status-badge status-processing">Best Seller</span>
                    @endif
                    @if($product->is_new)
                        <span class="status-badge status-confirmed">New</span>
                    @endif
                    @if($product->trashed())
                        <span class="status-badge status-cancelled">Archived</span>
                    @endif
                </div>

                <div class="prod-show__headline">
                    <div>
                        <span class="prod-show__category">{{ $product->category->name ?? 'Tanpa kategori' }}</span>
                        <h2>{{ $product->name }}</h2>
                    </div>
                    <strong>{{ $product->formatted_price }}</strong>
                </div>

                <p>{{ $product->description ?: 'Produk ini belum memiliki deskripsi tambahan.' }}</p>

                <div class="prod-show__meta">
                    <div>
                        <span>Stock</span>
                        <strong>{{ $product->stock }}</strong>
                    </div>
                    <div>
                        <span>Total Sold</span>
                        <strong>{{ number_format($totalSold) }}</strong>
                    </div>
                    <div>
                        <span>Total Revenue</span>
                        <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="adm-card">
    <div class="adm-card-header">
        <h2 class="adm-card-title">Riwayat Order Produk</h2>
    </div>
    <div class="adm-card-body p-0">
        @if($product->orderItems->count())
            <div class="table-responsive">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Pelanggan</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($product->orderItems->sortByDesc('created_at')->take(8) as $item)
                            <tr>
                                <td>{{ $item->order?->order_number ?? '-' }}</td>
                                <td>{{ $item->order?->user?->name ?? 'Pelanggan' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->order)
                                        <span class="status-badge status-{{ $item->order->status }}">{{ $item->order->status_label }}</span>
                                    @else
                                        <span class="text-secondary">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inboxes fs-1 text-secondary"></i>
                <h3 class="mt-3 mb-2">Belum ada transaksi</h3>
                <p class="text-secondary mb-0">Produk ini belum pernah muncul pada order pelanggan.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Ringkasan</h2>
        </div>
        <div class="adm-panel__body">
            <div class="prod-summary">
                <div><span>Slug</span><strong>{{ $product->slug }}</strong></div>
                <div><span>Kategori</span><strong>{{ $product->category->name ?? '-' }}</strong></div>
                <div><span>Dibuat</span><strong>{{ $product->created_at->format('d M Y') }}</strong></div>
                <div><span>Terakhir diubah</span><strong>{{ $product->updated_at->format('d M Y') }}</strong></div>
                @if($product->trashed())
                    <div><span>Archived</span><strong>{{ $product->deleted_at?->format('d M Y H:i') }}</strong></div>
                @endif
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Actions</h2>
        </div>
        <div class="adm-panel__body d-grid gap-2">
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-adm btn-adm-primary">
                <i class="bi bi-pencil-square"></i>Edit Produk
            </a>

            @if(!$product->trashed())
                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn-adm btn-adm-ghost">
                    <i class="bi bi-shop"></i>Lihat di Store
                </a>
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Arsipkan produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-adm btn-adm-danger w-100">
                        <i class="bi bi-trash"></i>Arsipkan Produk
                    </button>
                </form>
            @else
                <form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-adm btn-adm-success w-100">
                        <i class="bi bi-arrow-counterclockwise"></i>Restore Produk
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Catatan Admin</h2>
        </div>
        <div class="adm-panel__body">
            <p class="text-secondary mb-0">Gunakan halaman ini untuk memeriksa performa produk sebelum mengubah harga, stok, atau status tampil di storefront.</p>
        </div>
    </div>
@endsection

@push('styles')
<style>
.prod-show {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 28px;
    align-items: start;
}

.prod-show__media {
    min-height: 320px;
    border-radius: 28px;
    background: linear-gradient(180deg, #edf4ff 0%, #dfe9ff 100%);
    color: var(--adm-accent-deep);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    font-size: 3.4rem;
}

.prod-show__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.prod-show__headline {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    align-items: flex-start;
    margin-bottom: 16px;
}

.prod-show__headline h2 {
    margin: 8px 0 0;
    font-size: clamp(2rem, 4vw, 3rem);
}

.prod-show__headline strong {
    font-family: var(--adm-font-heading);
    font-size: 1.6rem;
    white-space: nowrap;
}

.prod-show__category {
    display: inline-flex;
    align-items: center;
    padding: 7px 14px;
    border-radius: 999px;
    background: var(--adm-accent-soft);
    color: var(--adm-accent);
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.prod-show__body p {
    color: var(--adm-muted);
    line-height: 1.9;
}

.prod-show__meta {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-top: 22px;
}

.prod-show__meta div {
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.prod-show__meta span {
    display: block;
    margin-bottom: 6px;
    font-size: 0.76rem;
    font-weight: 800;
    color: var(--adm-muted);
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.prod-show__meta strong {
    font-family: var(--adm-font-heading);
}

.prod-summary {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.prod-summary div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 15px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.prod-summary span {
    color: var(--adm-muted);
}

.prod-summary strong {
    font-family: var(--adm-font-heading);
}

@media (max-width: 767.98px) {
    .prod-show {
        grid-template-columns: 1fr;
    }

    .prod-show__headline {
        flex-direction: column;
    }

    .prod-show__meta {
        grid-template-columns: 1fr;
    }

    .prod-show__headline strong {
        white-space: normal;
    }
}

@media (max-width: 575.98px) {
    .prod-show {
        gap: 18px;
    }

    .prod-show__media {
        min-height: 240px;
        border-radius: 22px;
    }
}
</style>
@endpush
