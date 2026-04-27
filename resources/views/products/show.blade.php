@extends('layouts.app')
@section('title', $product->name)
@section('meta_title', $product->name)
@section('meta_description', Str::limit($product->description ?? 'Beli ' . $product->name . ' di Nikalua Cafe. ' . $product->formatted_price, 160))
@section('meta_image', $product->image ? asset('storage/' . $product->image) : asset('images/default.png'))
@section('meta_type', 'product')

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
@endphp

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Menu</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-light d-flex align-items-center justify-content-center"
                 style="min-height:380px;">
                <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                     class="img-fluid w-100 h-100 rounded-4"
                     style="object-fit:cover; max-height:380px;"
                     alt="{{ $product->name }}"
                     loading="eager"
                     fetchpriority="high">
            </div>
        </div>

        <div class="col-md-7">
            <span class="badge rounded-pill mb-3 px-3 py-2 d-inline-flex align-items-center gap-2"
                  style="background:#fdf0e0; color:var(--nikalua-brown);">
                <i class="bi bi-{{ $categoryIcon($product->category->name ?? null) }}"></i>
                <span>{{ $product->category->name ?? '-' }}</span>
            </span>
            <h2 class="fw-bold mb-2">{{ $product->name }}</h2>

            <div class="mb-3">
                <span class="fs-3 fw-bold" style="color:var(--nikalua-brown);">{{ $product->formatted_price }}</span>
            </div>

            @if($product->description)
                <p class="text-muted lh-lg mb-4">{{ $product->description }}</p>
            @endif

            <div class="d-flex gap-3 mb-4 text-muted small flex-wrap">
                <span>
                    <i class="bi bi-box-seam me-1"></i>
                    Stok: <strong>{{ $product->stock }}</strong>
                </span>
                <span>
                    <i class="bi bi-check-circle me-1 {{ $product->is_available ? 'text-success' : 'text-danger' }}"></i>
                    {{ $product->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                </span>
            </div>

            @auth
                @if($product->is_available && $product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="d-flex gap-3 align-items-end flex-wrap">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div>
                            <label class="form-label fw-semibold small mb-1">Jumlah</label>
                            <div class="input-group" style="width:136px;">
                                <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)" aria-label="Kurangi jumlah">
                                    <i class="bi bi-dash-lg"></i>
                                </button>
                                <input type="number" id="qty" name="quantity" value="1" min="1"
                                       max="{{ $product->stock }}" class="form-control text-center">
                                <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)" aria-label="Tambah jumlah">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-nikalua px-5 py-2 rounded-pill fw-semibold">
                            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning rounded-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>Produk ini sedang tidak tersedia.
                    </div>
                @endif
            @else
                <div class="alert alert-info rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-info-circle fs-5"></i>
                    <span>
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login</a>
                        untuk menambahkan ke keranjang.
                    </span>
                </div>
            @endauth
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                <h4 class="fw-bold mb-0" style="font-family:var(--font-serif);">
                    <i class="bi bi-star-fill me-2" style="color:var(--gold);"></i>Ulasan Pelanggan
                </h4>
                @if($product->review_count > 0)
                    <span class="nk-badge">{{ $product->review_count }} ulasan</span>
                    <span class="fw-bold" style="color:var(--caramel);">{{ $product->average_rating }} / 5</span>
                @endif
            </div>

            @auth
                @if(!$userReview)
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background:var(--cream-light);">
                        <div class="card-body p-4">
                            <h6 class="fw-semibold mb-3">
                                <i class="bi bi-pencil-square me-2" style="color:var(--caramel);"></i>Tulis Ulasan
                            </h6>
                            <form action="{{ route('products.reviews.store', $product->slug) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Rating</label>
                                    <div class="d-flex gap-2 flex-wrap">
                                        @for($r=1; $r<=5; $r++)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="rating" id="r{{ $r }}" value="{{ $r }}" required>
                                                <label class="form-check-label" for="r{{ $r }}">{{ $r }} <i class="bi bi-star-fill text-warning"></i></label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Komentar</label>
                                    <textarea name="comment" rows="3" class="form-control" placeholder="Bagaimana pengalamanmu dengan produk ini?" maxlength="500"></textarea>
                                </div>
                                <button type="submit" class="btn-nikalua btn-sm">
                                    <i class="bi bi-send-fill"></i>Kirim Ulasan
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info rounded-4 mb-4">
                        <i class="bi bi-check-circle me-2"></i>Anda sudah memberikan ulasan untuk produk ini.
                    </div>
                @endif
            @else
                <div class="alert alert-light border rounded-4 mb-4">
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login</a> untuk memberikan ulasan.
                </div>
            @endauth

            @if($reviews->count())
                <div class="d-flex flex-column gap-3">
                    @foreach($reviews as $review)
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="nk-avatar" style="width:32px;height:32px;font-size:.8rem;">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold" style="font-size:.85rem;">{{ $review->user->name }}</p>
                                        <p class="mb-0" style="font-size:.7rem;color:var(--text-muted);">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="ms-auto text-warning" style="font-size:.85rem;">
                                        @for($s = 0; $s < $review->rating; $s++)
                                            <i class="bi bi-star-fill"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mb-0" style="font-size:.9rem;color:var(--text-body);">{{ $review->comment }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $reviews->links('vendor.pagination.nikalua') }}
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-chat-square-text display-6 d-block mb-2 opacity-25"></i>
                    <p class="mb-0">Belum ada ulasan. Jadilah yang pertama!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function changeQty(delta) {
    const input = document.getElementById('qty');
    const max = parseInt(input.max);
    let val = parseInt(input.value) + delta;
    input.value = Math.min(Math.max(1, val), max);
}
</script>
@endpush
