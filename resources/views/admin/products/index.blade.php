@extends('layouts.admin')

@section('title', 'Daftar Produk')
@section('page-title', 'Manajemen Produk')

@section('content')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:rgba(107,53,34,.08);color:var(--brown-rich)">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="adm-stat-val">{{ $stats['total'] ?? 0 }}</div>
            <div class="adm-stat-label">Total Produk</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:#dcfce7;color:#166534">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="adm-stat-val">{{ $stats['available'] ?? 0 }}</div>
            <div class="adm-stat-label">Tersedia</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:#fef9c3;color:#854d0e">
                <i class="bi bi-fire"></i>
            </div>
            <div class="adm-stat-val">{{ $stats['best_seller'] ?? 0 }}</div>
            <div class="adm-stat-label">Best Seller</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:#dbeafe;color:#1e40af">
                <i class="bi bi-stars"></i>
            </div>
            <div class="adm-stat-val">{{ $stats['new_menu'] ?? 0 }}</div>
            <div class="adm-stat-label">Menu Baru</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:#fff1f2;color:#991b1b">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="adm-stat-val">{{ $stats['low_stock'] ?? 0 }}</div>
            <div class="adm-stat-label">Stok Rendah</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="adm-stat-card">
            <div class="adm-stat-icon" style="background:#f3f4f6;color:#6b7280">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="adm-stat-val">{{ $stats['out_of_stock'] ?? 0 }}</div>
            <div class="adm-stat-label">Habis</div>
        </div>
    </div>
</div>

{{-- Toolbar --}}
<div class="adm-card mb-4">
    <div class="adm-card-body d-flex flex-wrap align-items-center gap-2 justify-content-between">
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:10px;top:50%;transform:translateY(-50%);font-size:.8rem;color:var(--text-muted)"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" style="padding-left:30px;font-size:.85rem"
                       placeholder="Cari produk...">
            </div>
            <select name="category_id" class="form-select" style="font-size:.85rem;min-width:150px" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <select name="tag" class="form-select" style="font-size:.85rem;min-width:150px" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="best-seller" {{ request('tag') === 'best-seller' ? 'selected' : '' }}>Best Seller</option>
                <option value="new"         {{ request('tag') === 'new' ? 'selected' : '' }}>Menu Baru</option>
                <option value="unavailable" {{ request('tag') === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                <option value="low-stock"   {{ request('tag') === 'low-stock' ? 'selected' : '' }}>Stok Rendah</option>
            </select>
            <button type="submit" class="btn-adm btn-adm-primary" style="font-size:.78rem">
                <i class="bi bi-funnel"></i>Filter
            </button>
            @if(request('search') || request('category_id') || request('tag'))
                <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost" style="font-size:.78rem">
                    <i class="bi bi-x-lg"></i>Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.products.create') }}" class="btn-adm btn-adm-gold">
            <i class="bi bi-plus-lg"></i>Tambah Produk
        </a>
    </div>
</div>

{{-- Product Table --}}
<div class="adm-card">
    <div class="adm-card-header">
        <h5 class="adm-card-title">Daftar Produk</h5>
        <span class="text-muted" style="font-size:.78rem">
            {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }}
        </span>
    </div>
    <div class="table-responsive">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th style="width:140px;text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}" alt="{{ $product->name }}"
                             style="width:44px;height:44px;object-fit:cover;border-radius:8px">
                    </td>
                    <td>
                        <p class="mb-0 fw-semibold" style="font-size:.85rem;color:var(--text-dark)">
                            {{ $product->name }}
                        </p>
                        @if($product->trashed())
                            <span class="status-badge status-cancelled" style="font-size:.6rem;margin-top:4px">Dihapus</span>
                        @endif
                    </td>
                    <td>
                        <span class="nk-badge">{{ $product->category->name ?? '-' }}</span>
                    </td>
                    <td>
                        <span class="fw-semibold" style="font-size:.85rem;color:var(--brown-rich)">
                            {{ $product->formatted_price }}
                        </span>
                    </td>
                    <td>
                        <span class="fw-semibold" style="font-size:.85rem">
                            {{ $product->stock }}
                        </span>
                        @if($product->low_stock && $product->stock > 0)
                            <span class="d-block" style="font-size:.68rem;color:#ef4444">Rendah</span>
                        @endif
                    </td>
                    <td>
                        @if($product->trashed())
                            <span class="status-badge status-cancelled">Dihapus</span>
                        @elseif(!$product->is_available || $product->stock === 0)
                            <span class="status-badge status-unpaid">Tidak Tersedia</span>
                        @else
                            <span class="status-badge status-delivered">Tersedia</span>
                        @endif
                    </td>
                    <td style="text-align:right">
                        <div class="d-flex justify-content-end gap-1">
                            @if($product->trashed())
                                <form action="{{ route('admin.products.restore', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-adm btn-adm-success" style="padding:5px 10px;font-size:.7rem"
                                            onclick="return confirm('Pulihkan produk ini?')">
                                        <i class="bi bi-arrow-counterclockwise"></i>Pulihkan
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="btn-adm btn-adm-ghost" style="padding:5px 10px;font-size:.7rem"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-adm btn-adm-danger" style="padding:5px 10px;font-size:.7rem"
                                            onclick="return confirm('Yakin hapus produk ini?')"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted" style="font-size:.85rem">
                        <i class="bi bi-inbox fs-3 d-block mb-2 opacity-25"></i>
                        Tidak ada produk ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-end">
    {{ $products->withQueryString()->links('vendor.pagination.nikalua') }}
</div>

@endsection

