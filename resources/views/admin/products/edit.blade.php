@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="adm-card">
            <div class="adm-card-header">
                <h5 class="adm-card-title">Form Edit Produk</h5>
                <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">
                    <i class="bi bi-arrow-left"></i>Kembali
                </a>
            </div>
            <div class="adm-card-body">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="" disabled>Pilih kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}" placeholder="Contoh: Kopi Susu Nikalua" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga & Stok --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $product->price) }}" placeholder="25000" min="0" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="stock"
                                   class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', $product->stock) }}" placeholder="0" min="0" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Deskripsi singkat produk...">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Gambar --}}
                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar Produk</label>
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                     style="width:120px;height:120px;object-fit:cover;border-radius:8px;border:1px solid var(--border)">
                            </div>
                        @endif
                        <input type="file" name="image" id="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg,image/webp">
                        <div class="form-text" style="font-size:.72rem;color:var(--text-muted)">
                            Biarkan kosong jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, WebP. Maksimal 2MB.
                        </div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Toggles --}}
                    <div class="mb-4">
                        <label class="form-label d-block">Pengaturan</label>
                        <div class="d-flex flex-wrap gap-3">
                            <label class="d-flex align-items-center gap-2" style="font-size:.85rem;cursor:pointer">
                                <input type="checkbox" name="is_available" value="1" class="form-check-input m-0"
                                       {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                                Tersedia
                            </label>
                            <label class="d-flex align-items-center gap-2" style="font-size:.85rem;cursor:pointer">
                                <input type="checkbox" name="is_best_seller" value="1" class="form-check-input m-0"
                                       {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}>
                                Best Seller
                            </label>
                            <label class="d-flex align-items-center gap-2" style="font-size:.85rem;cursor:pointer">
                                <input type="checkbox" name="is_new" value="1" class="form-check-input m-0"
                                       {{ old('is_new', $product->is_new) ? 'checked' : '' }}>
                                Menu Baru
                            </label>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-adm btn-adm-primary">
                            <i class="bi bi-check-lg"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-ghost">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tips sidebar --}}
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="adm-card">
            <div class="adm-card-header">
                <h5 class="adm-card-title" style="font-size:.9rem"><i class="bi bi-lightbulb me-2" style="color:var(--gold)"></i>Tips</h5>
            </div>
            <div class="adm-card-body">
                <ul class="mb-0 ps-3" style="font-size:.82rem;color:var(--text-muted);line-height:1.8">
                    <li>Gambar baru akan menggantikan gambar lama secara otomatis.</li>
                    <li>Pastikan harga dan stok selalu diperbarui.</li>
                    <li>Tandai <strong>Best Seller</strong> untuk produk populer.</li>
                    <li>Tandai <strong>Menu Baru</strong> untuk produk terbaru.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

