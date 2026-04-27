@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-kicker', 'Product Form')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Perbarui informasi produk tanpa mengubah alur stok, gambar, dan publikasi yang sudah berjalan.')

@section('page-toolbar')
    <a href="{{ route('admin.products.show', $product->id) }}" class="btn-adm btn-adm-ghost">
        <i class="bi bi-eye"></i>Lihat Detail
    </a>
@endsection

@section('content')
<div class="adm-card">
    <div class="adm-card-header">
        <h2 class="adm-card-title">Form Edit Produk</h2>
    </div>
    <div class="adm-card-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="" disabled>Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label">Harga</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" min="0" class="form-control @error('price') is-invalid @enderror" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-control @error('stock') is-invalid @enderror" required>
                    @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="image" class="form-label">Gambar Produk</label>
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <div class="form-text mt-2">Biarkan kosong bila tidak ingin mengganti gambar. Format JPEG, PNG, JPG, atau WebP. Maksimal 2MB.</div>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="prod-toggle-box mt-4">
                <p class="prod-toggle-box__title">Pengaturan Produk</p>
                <div class="prod-toggle-list">
                    <label>
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                        <span>Tersedia di storefront</span>
                    </label>
                    <label>
                        <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}>
                        <span>Tandai sebagai best seller</span>
                    </label>
                    <label>
                        <input type="checkbox" name="is_new" value="1" {{ old('is_new', $product->is_new) ? 'checked' : '' }}>
                        <span>Tandai sebagai menu baru</span>
                    </label>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn-adm btn-adm-primary">
                    <i class="bi bi-pencil-square"></i>Simpan Perubahan
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">
                    <i class="bi bi-arrow-left"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Current Preview</h2>
        </div>
        <div class="adm-panel__body">
            <div class="prod-preview">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <img src="{{ asset('assets/landing/Photo%20Hero%20Section%202.png') }}" alt="{{ $product->name }}">
                @endif
            </div>
            <div class="prod-side-meta mt-3">
                <div>
                    <span>Slug</span>
                    <strong>{{ $product->slug }}</strong>
                </div>
                <div>
                    <span>Status</span>
                    <strong>{{ $product->is_available ? 'Published' : 'Hidden' }}</strong>
                </div>
                <div>
                    <span>Terakhir diubah</span>
                    <strong>{{ $product->updated_at->format('d M Y') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Reminder</h2>
        </div>
        <div class="adm-panel__body">
            <div class="prod-side-checklist">
                <div><i class="bi bi-check2-circle"></i><span>Pastikan stok sesuai dengan kondisi terbaru.</span></div>
                <div><i class="bi bi-check2-circle"></i><span>Periksa kembali kategori dan label best seller/new.</span></div>
                <div><i class="bi bi-check2-circle"></i><span>Gunakan gambar baru hanya bila memang ingin mengganti visual storefront.</span></div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.prod-toggle-box {
    padding: 18px;
    border-radius: 22px;
    background: var(--adm-surface-soft);
    border: 1px solid var(--adm-border);
}

.prod-toggle-box__title {
    margin-bottom: 14px;
    font-family: var(--adm-font-heading);
    font-size: 1rem;
    font-weight: 700;
}

.prod-toggle-list {
    display: grid;
    gap: 12px;
}

.prod-toggle-list label {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    border-radius: 16px;
    background: #ffffff;
    border: 1px solid var(--adm-border);
    font-weight: 700;
}

.prod-toggle-list input {
    width: 18px;
    height: 18px;
    accent-color: var(--adm-accent);
}

.prod-preview {
    min-height: 260px;
    border-radius: 26px;
    background: linear-gradient(180deg, #edf4ff 0%, #dfe9ff 100%);
    display: grid;
    place-items: center;
    padding: 22px;
}

.prod-preview img {
    max-width: 220px;
    width: 100%;
    object-fit: contain;
}

.prod-side-meta {
    display: grid;
    gap: 10px;
}

.prod-side-meta div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 16px;
    background: var(--adm-surface-soft);
}

.prod-side-meta span {
    color: var(--adm-muted);
}

.prod-side-meta strong {
    font-family: var(--adm-font-heading);
}

.prod-side-checklist {
    display: grid;
    gap: 14px;
}

.prod-side-checklist div {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
}

.prod-side-checklist i {
    color: var(--adm-accent);
}

@media (max-width: 575.98px) {
    .prod-preview {
        min-height: 220px;
        padding: 18px;
        border-radius: 22px;
    }

    .prod-preview img {
        max-width: 180px;
    }

    .prod-toggle-list label,
    .btn-adm {
        width: 100%;
    }
}
</style>
@endpush
