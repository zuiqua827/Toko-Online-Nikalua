<div class="pc">
  <a href="{{ route('products.show', $product->slug) }}" class="pc__img-wrap text-decoration-none">
    @if($product->image)
      <img src="{{ asset('storage/' . $product->image) }}"
           alt="{{ $product->name }}"
           class="pc__img"
           loading="lazy">
    @else
      <div class="pc__img-ph"><i class="bi bi-cup-hot"></i></div>
    @endif

    <div class="pc__overlay">
      <span class="pc__overlay-btn"><i class="bi bi-eye"></i>Lihat Detail</span>
    </div>

    <div class="pc__badges">
      @if($product->is_best_seller)
        <span class="pc__badge pc__badge--bs"><i class="bi bi-stars"></i>Best Seller</span>
      @endif
      @if($product->is_new)
        <span class="pc__badge pc__badge--new"><i class="bi bi-patch-plus"></i>New</span>
      @endif
      @if($product->stock === 0)
        <span class="pc__badge pc__badge--out"><i class="bi bi-x-circle"></i>Habis</span>
      @elseif($product->stock <= 5)
        <span class="pc__badge pc__badge--low"><i class="bi bi-exclamation-circle"></i>Terbatas</span>
      @endif
    </div>
  </a>

  <div class="pc__body">
    <span class="pc__cat">{{ $product->category->name ?? '-' }}</span>
    <h3 class="pc__name">
      <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
    </h3>
    @if($product->description)
      <p class="pc__desc">{{ $product->description }}</p>
    @endif
    <div class="pc__footer">
      <span class="pc__price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
      @auth
        <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <input type="hidden" name="quantity" value="1">
          <button class="pc__add" title="{{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}"
                  @if($product->stock === 0) disabled @endif>
            @if($product->stock > 0)
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            @else
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            @endif
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="pc__add" title="Login untuk pesan">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
      @endauth
    </div>
  </div>
</div>
