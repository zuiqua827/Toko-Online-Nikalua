@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page-kicker', 'Menu Catalog')
@section('page-title', 'Menu Management')
@section('page-subtitle', 'Atur seluruh katalog Nikalua, filter per kategori, dan kelola status publish tanpa mengubah alur data produk yang sudah ada.')

@php
    $categoryIcon = static function (?string $name): string {
        $name = \Illuminate\Support\Str::lower($name ?? '');

        return match (true) {
            \Illuminate\Support\Str::contains($name, ['kopi', 'coffee', 'espresso', 'latte']) => 'cup-hot',
            \Illuminate\Support\Str::contains($name, ['non', 'tea', 'milk', 'shake', 'jus']) => 'cup-straw',
            \Illuminate\Support\Str::contains($name, ['dessert', 'cake', 'pastry']) => 'cake2',
            \Illuminate\Support\Str::contains($name, ['snack', 'cemilan']) => 'cookie',
            \Illuminate\Support\Str::contains($name, ['makanan', 'main']) => 'egg-fried',
            default => 'grid-3x3-gap',
        };
    };

    $tags = [
        '' => ['label' => 'Semua status', 'icon' => 'sliders2'],
        'best-seller' => ['label' => 'Best Seller', 'icon' => 'stars'],
        'new' => ['label' => 'New Menu', 'icon' => 'lightning-charge'],
        'unavailable' => ['label' => 'Unavailable', 'icon' => 'eye-slash'],
        'low-stock' => ['label' => 'Low Stock', 'icon' => 'exclamation-diamond'],
    ];
@endphp

@section('page-toolbar')
    <form action="{{ route('admin.products.index') }}" method="GET" class="adm-search">
        @if(request('category_id'))
            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
        @endif
        @if(request('tag'))
            <input type="hidden" name="tag" value="{{ request('tag') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name">
        <i class="bi bi-search"></i>
    </form>
@endsection

@section('content')
<div class="adm-card mb-4">
    <div class="adm-card-body">
        <div class="d-flex flex-column gap-3">
            <div class="adm-chip-row">
                <a href="{{ route('admin.products.index') }}" class="adm-chip {{ !request('category_id') ? 'active' : '' }}">
                    <i class="bi bi-grid-3x3-gap"></i>Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('admin.products.index', array_filter(['category_id' => $category->id, 'search' => request('search'), 'tag' => request('tag')])) }}" class="adm-chip {{ (int) request('category_id') === $category->id ? 'active' : '' }}">
                        <i class="bi bi-{{ $categoryIcon($category->name) }}"></i>{{ $category->name }}
                    </a>
                @endforeach
            </div>

            <div class="adm-chip-row">
                @foreach($tags as $tag => $tagData)
                    <a href="{{ route('admin.products.index', array_filter(['tag' => $tag ?: null, 'category_id' => request('category_id'), 'search' => request('search')])) }}" class="adm-chip {{ request('tag', '') === $tag ? 'active' : '' }}">
                        <i class="bi bi-{{ $tagData['icon'] }}"></i>{{ $tagData['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

@if($products->count())
    <div class="prod-grid">
        @foreach($products as $product)
            <article class="prod-card">
                <div class="prod-card__media">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <i class="bi bi-cup-hot"></i>
                    @endif
                </div>

                <div class="prod-card__body">
                    <div class="prod-card__top">
                        <div class="prod-card__heading">
                            <span class="prod-card__category">
                                <i class="bi bi-{{ $categoryIcon($product->category->name ?? null) }}"></i>
                                <span>{{ $product->category->name ?? 'Tanpa kategori' }}</span>
                            </span>
                            <h2 title="{{ $product->name }}">{{ $product->name }}</h2>
                        </div>

                        <div class="prod-card__badges">
                            @if($product->trashed())
                                <span class="status-badge status-cancelled">Archived</span>
                            @else
                                <span class="status-badge {{ $product->stock > 0 ? ($product->stock <= 5 ? 'status-pending' : 'status-delivered') : 'status-cancelled' }}">
                                    {{ $product->stock > 0 ? ($product->stock <= 5 ? 'Low Stock' : 'Ready') : 'Out' }}
                                </span>
                            @endif
                            @if($product->is_best_seller)
                                <span class="status-badge status-processing">Best Seller</span>
                            @endif
                            @if($product->is_new)
                                <span class="status-badge status-confirmed">New</span>
                            @endif
                        </div>
                    </div>

                    <p>{{ \Illuminate\Support\Str::limit($product->description ?: 'Produk ini belum memiliki deskripsi. Tambahkan copy singkat agar kartu menu lebih informatif.', 100) }}</p>

                    <div class="prod-card__meta">
                        <div>
                            <span>Harga</span>
                            <strong>{{ $product->formatted_price }}</strong>
                        </div>
                        <div>
                            <span>Stok</span>
                            <strong>{{ $product->stock }}</strong>
                        </div>
                        <div>
                            <span>Visibility</span>
                            <strong>{{ $product->is_available ? 'Published' : 'Hidden' }}</strong>
                        </div>
                    </div>

                    @if($product->trashed())
                        <div class="prod-card__archived">
                            Produk ini berada di arsip sejak {{ $product->deleted_at?->format('d M Y H:i') }}.
                        </div>
                    @endif

                    <div class="prod-card__actions">
                        <a href="{{ route('admin.products.show', $product->id) }}" class="btn-adm btn-adm-primary">
                            <i class="bi bi-eye"></i>Detail
                        </a>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-adm btn-adm-ghost">
                            <i class="bi bi-pencil-square"></i>Edit
                        </a>

                        @if($product->trashed())
                            <form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-adm btn-adm-success">
                                    <i class="bi bi-arrow-counterclockwise"></i>Restore
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Arsipkan produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-adm btn-adm-danger">
                                    <i class="bi bi-archive"></i>Arsipkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $products->links('vendor.pagination.nikalua') }}
    </div>
@else
    <div class="adm-card">
        <div class="adm-card-body text-center py-5">
            <i class="bi bi-box-seam fs-1 text-secondary"></i>
            <h2 class="mt-3 mb-2">Produk tidak ditemukan</h2>
            <p class="text-secondary mb-4">Ubah kata kunci atau reset filter untuk melihat seluruh katalog.</p>
            <a href="{{ route('admin.products.index') }}" class="btn-adm btn-adm-primary">
                <i class="bi bi-arrow-clockwise"></i>Reset Filter
            </a>
        </div>
    </div>
@endif
@endsection

@section('admin-sidebar')
    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Catalog Summary</h2>
        </div>
        <div class="adm-panel__body">
            <div class="prod-summary">
                <div><span>Total produk</span><strong>{{ $stats['total'] }}</strong></div>
                <div><span>Tersedia</span><strong>{{ $stats['available'] }}</strong></div>
                <div><span>Best seller</span><strong>{{ $stats['best_seller'] }}</strong></div>
                <div><span>New menu</span><strong>{{ $stats['new_menu'] }}</strong></div>
                <div><span>Low stock</span><strong>{{ $stats['low_stock'] }}</strong></div>
                <div><span>Stok habis</span><strong>{{ $stats['out_of_stock'] }}</strong></div>
            </div>
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Kategori Aktif</h2>
        </div>
        <div class="adm-panel__body d-flex flex-column gap-2">
            @foreach($categories as $category)
                <a href="{{ route('admin.products.index', ['category_id' => $category->id]) }}" class="prod-side-link">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-{{ $categoryIcon($category->name) }}"></i>
                        <span>{{ $category->name }}</span>
                    </span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            @endforeach
        </div>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__header">
            <h2 class="adm-panel__title">Quick Actions</h2>
        </div>
        <div class="adm-panel__body d-grid gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn-adm btn-adm-primary">
                <i class="bi bi-plus-circle"></i>Tambah Produk
            </a>
            <a href="{{ route('home') }}" target="_blank" class="btn-adm btn-adm-ghost">
                <i class="bi bi-shop"></i>Lihat Landing Page
            </a>
        </div>
    </div>
@endsection

@push('styles')
<style>
.prod-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 330px), 1fr));
    gap: 16px;
}

.prod-card {
    display: grid;
    grid-template-columns: 104px minmax(0, 1fr);
    gap: 16px;
    padding: 18px;
    border-radius: 24px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
    border: 1px solid rgba(255, 255, 255, 0.96);
    box-shadow: var(--adm-shadow-sm);
}

.prod-card__media {
    min-height: 124px;
    border-radius: 22px;
    background: linear-gradient(180deg, #eef3fb 0%, #e2ebfa 100%);
    color: var(--adm-accent-deep);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    font-size: 2rem;
}

.prod-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.prod-card__body {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.prod-card__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.prod-card__heading {
    min-width: 0;
}

.prod-card__category {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    background: var(--adm-accent-soft);
    color: var(--adm-accent);
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.prod-card__body h2 {
    margin: 10px 0 0;
    font-size: 1.06rem;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    overflow: hidden;
}

.prod-card__badges {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 8px;
}

.prod-card__body p {
    margin: 0;
    color: var(--adm-muted);
    line-height: 1.65;
    font-size: 0.88rem;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
}

.prod-card__meta {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}

.prod-card__meta div {
    padding: 12px;
    border-radius: 16px;
    background: var(--adm-surface-soft);
}

.prod-card__meta span {
    display: block;
    margin-bottom: 4px;
    font-size: 0.68rem;
    font-weight: 800;
    color: var(--adm-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.prod-card__meta strong {
    font-family: var(--adm-font-heading);
    font-size: 0.92rem;
    line-height: 1.35;
}

.prod-card__archived {
    padding: 11px 13px;
    border-radius: 16px;
    background: #fff2f4;
    border: 1px solid rgba(214, 69, 95, 0.12);
    color: var(--adm-danger);
    font-size: 0.82rem;
}

.prod-card__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: auto;
}

.prod-card__actions form {
    display: flex;
}

.prod-card .btn-adm {
    min-height: 40px;
    padding: 9px 14px;
    font-size: 0.82rem;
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

.prod-side-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--adm-surface-soft);
    text-decoration: none;
    font-weight: 800;
    color: var(--adm-text);
    transition: var(--adm-transition);
}

.prod-side-link:hover {
    color: var(--adm-accent);
    background: var(--adm-accent-pale);
}

@media (max-width: 767.98px) {
    .prod-card {
        grid-template-columns: 1fr;
    }

    .prod-card__media {
        min-height: 200px;
    }

    .prod-card__top {
        flex-direction: column;
    }

    .prod-card__badges {
        justify-content: flex-start;
    }

    .prod-card__meta {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 575.98px) {
    .prod-grid,
    .prod-card__meta {
        grid-template-columns: 1fr;
    }

    .prod-card__actions,
    .prod-card__actions form {
        width: 100%;
    }

    .prod-card .btn-adm {
        width: 100%;
    }
}
</style>
@endpush
