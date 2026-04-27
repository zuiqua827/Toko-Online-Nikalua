@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page-kicker', 'Product Form')
@section('page-title', 'Tambah Produk Baru')
@section('page-subtitle', 'Masukkan data produk baru tanpa mengubah alur upload, stok, dan publikasi yang sudah berjalan.')

@section('page-toolbar')
    <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">
        <i class="bi bi-arrow-left"></i>Kembali ke katalog
    </a>
@endsection

@section('content')
<div class="adm-card">
    <div class="adm-card-header">
        <h2 class="adm-card-title">Form Produk Baru</h2>
    </div>
    <div class="adm-card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="prod-form-grid">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Kopi Susu Nikalua" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label">Harga</label>
                    <input type="number" name="price" id="price" value="{{ old('price') }}" min="0" class="form-control @error('price') is-invalid @enderror" placeholder="25000" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" min="0" class="form-control @error('stock') is-invalid @enderror" placeholder="0" required>
                    @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Deskripsi singkat produk...">{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="image" class="form-label">Gambar Produk</label>
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <div class="form-text mt-2">Format JPEG, PNG, JPG, atau WebP. Maksimal 2MB.</div>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="prod-toggle-box mt-4">
                <p class="prod-toggle-box__title">Pengaturan Produk</p>
                <div class="prod-toggle-list">
                    <label>
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                        <span>Tersedia di storefront</span>
                    </label>
                    <label>
                        <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }}>
                        <span>Tandai sebagai best seller</span>
                    </label>
                    <label>
                        <input type="checkbox" name="is_new" value="1" {{ old('is_new') ? 'checked' : '' }}>
                        <span>Tandai sebagai menu baru</span>
                    </label>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn-adm btn-adm-primary">
                    <i class="bi bi-plus-circle"></i>Simpan Produk
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">
                    <i class="bi bi-x-circle"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Preview Moodboard</h2>
        </div>
        <div class="adm-panel__body">
            <div class="prod-preview">
                <img src="{{ asset('assets/landing/Photo%20Hero%20Section%201.png') }}" alt="Preview produk">
            </div>
            <p class="text-secondary mt-3 mb-0">Gunakan nama yang jelas, deskripsi ringkas, dan kategori yang tepat agar produk langsung siap tampil di storefront.</p>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Checklist</h2>
        </div>
        <div class="adm-panel__body">
            <div class="prod-side-checklist">
                <div><i class="bi bi-check2-circle"></i><span>Pilih kategori yang sesuai.</span></div>
                <div><i class="bi bi-check2-circle"></i><span>Isi harga dan stok sebelum publish.</span></div>
                <div><i class="bi bi-check2-circle"></i><span>Unggah gambar yang jelas agar kartu menu tampil menarik.</span></div>
                <div><i class="bi bi-check2-circle"></i><span>Aktifkan label best seller atau new hanya bila diperlukan.</span></div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.prod-form-grid {
    display: block;
}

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
    min-height: 250px;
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
