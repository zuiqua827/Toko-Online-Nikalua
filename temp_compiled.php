<?php 
<?php $__env->startSection('title', 'Nikalua Cafe — Where Every Sip Tells a Story'); ?>

<?php $__env->startSection('content'); ?>


<section class="hero">
  <div class="hero__bg"></div>
  <div class="hero__noise"></div>

  <div class="container hero__wrap">
    <div class="row align-items-center">

      <div class="col-lg-6">
        <p class="hero__eyebrow"><span class="hero__line"></span>Specialty Coffee Jakarta<span class="hero__line"></span></p>
        <h1 class="hero__heading">
          Rasa yang<br><em>Menghangatkan</em><br>Harimu
        </h1>
        <p class="hero__sub">
          Setiap cangkir kami adalah cerita — diseduh dengan cinta dari biji Nusantara
          pilihan untuk menemanimu di setiap momen.
        </p>
        <div class="hero__cta">
          <a href="<?php echo e(route('products.index')); ?>" class="btn-hero-primary">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            Pesan Sekarang
          </a>
          <a href="#menu" class="btn-hero-ghost">Lihat Menu →</a>
        </div>
        <div class="hero__stats">
          <div class="hero__stat">
            <span class="hero__stat-n"><?php echo e(\App\Models\Product::where('is_available',true)->count()); ?>+</span>
            <span class="hero__stat-l">Menu Pilihan</span>
          </div>
          <div class="hero__divider"></div>
          <div class="hero__stat">
            <span class="hero__stat-n"><?php echo e(\App\Models\Order::where('status','delivered')->count()); ?>+</span>
            <span class="hero__stat-l">Pesanan Selesai</span>
          </div>
          <div class="hero__divider"></div>
          <div class="hero__stat">
            <span class="hero__stat-n"><?php echo e(\App\Models\User::where('role','user')->count()); ?>+</span>
            <span class="hero__stat-l">Pelanggan Setia</span>
          </div>
        </div>
      </div>

      <div class="col-lg-6 d-none d-lg-flex justify-content-center">
        <div class="hero__visual">
          <div class="hero__cup">☕</div>
          <div class="hero__steam hero__steam--1"></div>
          <div class="hero__steam hero__steam--2"></div>
          <div class="hero__steam hero__steam--3"></div>
          <div class="hero__float hero__float--tl">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            Premium Blend
          </div>
          <div class="hero__float hero__float--br">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            Free Delivery
          </div>
          <div class="hero__float hero__float--ml">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
            Made with Love
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="hero__scroll">
    <div class="hero__scroll-dot"></div>
  </div>
</section>


<div class="marquee-strip">
  <div class="marquee-track">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Specialty Coffee','Fresh Matcha','Cold Brew','Artisan Latte','Tiramisu','Premium Blend','Free Delivery','Biji Nusantara']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
      <span class="marquee-item">
        <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
        <?php echo e($t); ?>

      </span>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Specialty Coffee','Fresh Matcha','Cold Brew','Artisan Latte','Tiramisu','Premium Blend','Free Delivery','Biji Nusantara']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
      <span class="marquee-item">
        <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
        <?php echo e($t); ?>

      </span>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
  </div>
</div>


<section class="section-gap" id="categories">
  <div class="container">
    <div class="section-head text-center">
      <p class="section-label">Kategori</p>
      <h2 class="section-title">Temukan Favoritmu</h2>
    </div>
    <div class="cat-grid">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
      <?php
        $icons = ['kopi'=>'☕','non-kopi'=>'🧋','makanan-berat'=>'🍱','camilan'=>'🥐','dessert'=>'🍰'];
        $icon  = $icons[$cat->slug] ?? '🍽️';
      ?>
      <a href="<?php echo e(route('products.index', ['category_id' => $cat->id])); ?>" class="cat-card">
        <div class="cat-card__icon"><?php echo e($icon); ?></div>
        <p class="cat-card__name"><?php echo e($cat->name); ?></p>
        <p class="cat-card__count"><?php echo e($cat->products_count); ?> menu</p>
      </a>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
  </div>
</section>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bestSellers->count()): ?>
<section class="section-gap section-alt" id="best-seller">
  <div class="container">
    <div class="section-head d-flex align-items-end justify-content-between flex-wrap gap-3">
      <div>
        <p class="section-label">Terlaris</p>
        <h2 class="section-title mb-0">Best Seller ⭐</h2>
      </div>
      <a href="<?php echo e(route('products.index', ['tag' => 'best-seller'])); ?>" class="btn-link-more">
        Lihat Semua <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
    <div class="products-grid">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bestSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($newMenus->count()): ?>
<section class="section-gap" id="new-menu">
  <div class="container">
    <div class="section-head d-flex align-items-end justify-content-between flex-wrap gap-3">
      <div>
        <p class="section-label">Baru Hadir</p>
        <h2 class="section-title mb-0">New Menu 🆕</h2>
      </div>
      <a href="<?php echo e(route('products.index', ['tag' => 'new'])); ?>" class="btn-link-more">
        Lihat Semua <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
    <div class="products-grid">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $newMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<section class="section-gap <?php echo e(($bestSellers->count() || $newMenus->count()) ? 'section-alt' : ''); ?>" id="menu">
  <div class="container">
    <div class="section-head text-center">
      <p class="section-label">Menu Lengkap</p>
      <h2 class="section-title">Pilihan untuk Harimu</h2>
      <p class="section-sub">Dari espresso klasik hingga dessert premium — semua tersedia untukmu.</p>
    </div>

    
    <div class="menu-tabs">
      <a href="<?php echo e(route('home')); ?>" class="menu-tab <?php echo e(!request('category_id') ? 'active' : ''); ?>">Semua</a>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
      <a href="<?php echo e(route('home')); ?>?category_id=<?php echo e($cat->id); ?>" class="menu-tab <?php echo e(request('category_id') == $cat->id ? 'active' : ''); ?>">
        <?php echo e($cat->name); ?>

      </a>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured->count()): ?>
    <div class="products-grid">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
    <div class="text-center mt-5">
      <a href="<?php echo e(route('products.index')); ?>" class="btn-nikalua">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        Lihat Semua Menu
      </a>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <span>☕</span>
      <p>Menu sedang dipersiapkan. Pantau terus!</p>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </div>
</section>


<section class="section-gap about-section" id="about">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <div class="about-visual">
          <div class="about-img about-img--main">
            <div class="about-placeholder">☕<small>Barista Nikalua</small></div>
          </div>
          <div class="about-img about-img--sm about-img--tr">
            <div class="about-placeholder">🌿</div>
          </div>
          <div class="about-img about-img--sm about-img--bl">
            <div class="about-placeholder">🫘</div>
          </div>
          <div class="about-badge">
            <span class="about-badge__n">5</span>
            <span class="about-badge__l">Tahun<br>Berpengalaman</span>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <p class="section-label">Tentang Kami</p>
        <h2 class="section-title">Lebih dari Sekadar<br>Secangkir Kopi</h2>
        <p class="about-desc">
          Nikalua lahir dari satu impian sederhana — menciptakan tempat di mana setiap orang bisa
          menemukan ketenangan di tengah kesibukan kota. Kami percaya kopi yang baik dimulai dari
          biji yang tepat, tangan yang terampil, dan hati yang penuh cinta.
        </p>
        <div class="about-values">
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['🌿','100% Bahan Segar','Dipilih langsung dari petani lokal terpercaya'],
            ['👨‍🍳','Barista Profesional','Terlatih standar specialty coffee internasional'],
            ['♻️','Ramah Lingkungan','Kemasan eco-friendly, program daur ulang aktif'],
            ['🚀','Pengiriman Cepat','Pesanan tiba segar dalam waktu dijanjikan'],
          ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$title,$desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
          <div class="about-value">
            <div class="about-value__icon"><?php echo e($icon); ?></div>
            <div>
              <p class="about-value__title"><?php echo e($title); ?></p>
              <p class="about-value__desc"><?php echo e($desc); ?></p>
            </div>
          </div>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="section-gap testi-section">
  <div class="container">
    <div class="section-head text-center">
      <p class="section-label" style="color:var(--gold-light)">Ulasan Pelanggan</p>
      <h2 class="section-title" style="color:#fff">Kata Mereka Tentang Kami</h2>
    </div>
    <div class="row g-4">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
        ['Rizki P.','Coffee Lover','Kopi Susu Nikalua terbaik! Aroma karamelnya bikin nagih, pasti order lagi.',5],
        ['Sari D.','Pelanggan Setia','Sudah 2 tahun jadi pelanggan. Kualitas selalu konsisten dan delivery tepat waktu.',5],
        ['Ahmad F.','Food Blogger','Tiramisu-nya incredible! Lapisan mascarpone creamy dan kopi-nya kuat banget.',5],
        ['Maya S.','WFH Warrior','Matcha Latte beda dari cafe lain — authentically matcha. Jadi ritual kerja harian.',5],
      ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name,$role,$text,$star]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
      <div class="col-md-6 col-lg-3">
        <div class="testi-card">
          <div class="testi-stars">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($s=0;$s<$star;$s++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>★<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
          </div>
          <p class="testi-text">"<?php echo e($text); ?>"</p>
          <div class="testi-author">
            <div class="testi-avatar"><?php echo e(strtoupper(substr($name,0,1))); ?></div>
            <div>
              <p class="testi-name"><?php echo e($name); ?></p>
              <p class="testi-role"><?php echo e($role); ?></p>
            </div>
          </div>
        </div>
      </div>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
  </div>
</section>


<section class="cta-section">
  <div class="cta-bg"></div>
  <div class="container text-center cta-content">
    <p class="section-label" style="color:var(--gold-light)">Jangan Tunda Lagi</p>
    <h2 class="cta-title">Siap Nikmati Kopi Terbaik?</h2>
    <p class="cta-sub">Pesan sekarang dan rasakan pengalaman premium langsung di rumahmu. Pengiriman gratis! 🚀</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
      <a href="<?php echo e(route('products.index')); ?>" class="btn-gold-lg">
        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
        Order Now
      </a>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
      <a href="<?php echo e(route('register')); ?>" class="btn-outline-light-lg">Daftar Gratis</a>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* ────────────────────────────────────────────────────────────
   HERO
──────────────────────────────────────────────────────────── */
.hero{position:relative;min-height:100vh;display:flex;align-items:center;overflow:hidden;background:var(--espresso)}
.hero__bg{position:absolute;inset:0;background:radial-gradient(ellipse 80% 70% at 65% 50%,rgba(107,53,34,.6) 0%,transparent 65%),radial-gradient(ellipse 50% 80% at 15% 85%,rgba(61,26,0,.7) 0%,transparent 55%),linear-gradient(150deg,#1C0A00 0%,#3D1A00 60%,#1C0A00 100%)}
.hero__noise{position:absolute;inset:0;background-image:radial-gradient(circle,rgba(212,168,75,.055) 1px,transparent 1px);background-size:32px 32px;opacity:.7}
.hero__wrap{position:relative;z-index:2;padding:110px 0 80px}
.hero__eyebrow{display:inline-flex;align-items:center;gap:10px;font-size:.7rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--gold-light);margin-bottom:20px}
.hero__line{display:inline-block;width:22px;height:1px;background:var(--gold)}
.hero__heading{font-family:var(--font-serif);font-size:clamp(2.8rem,6vw,4.8rem);font-weight:700;color:#fff;line-height:1.08;margin-bottom:20px}
.hero__heading em{font-style:italic;color:var(--gold)}
.hero__sub{font-size:1.05rem;color:rgba(250,240,230,.68);line-height:1.8;max-width:480px;margin-bottom:36px}
.hero__cta{display:flex;align-items:center;gap:20px;flex-wrap:wrap;margin-bottom:52px}
.btn-hero-primary{display:inline-flex;align-items:center;gap:9px;background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso);font-weight:700;font-size:.88rem;letter-spacing:1px;text-transform:uppercase;border:none;border-radius:50px;padding:15px 34px;text-decoration:none;transition:.25s ease;box-shadow:0 6px 24px rgba(212,168,75,.4)}
.btn-hero-primary:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(212,168,75,.55);color:var(--espresso)}
.btn-hero-ghost{font-size:.88rem;font-weight:600;color:rgba(250,240,230,.7);text-decoration:none;transition:.25s ease;letter-spacing:.3px}
.btn-hero-ghost:hover{color:var(--gold)}
.hero__stats{display:flex;align-items:center;gap:28px;flex-wrap:wrap}
.hero__stat-n{display:block;font-family:var(--font-serif);font-size:1.7rem;font-weight:700;color:var(--gold);line-height:1}
.hero__stat-l{display:block;font-size:.7rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:rgba(250,240,230,.45);margin-top:2px}
.hero__divider{width:1px;height:36px;background:rgba(212,168,75,.2)}

/* Hero visual */
.hero__visual{position:relative;width:420px;height:420px;display:flex;align-items:center;justify-content:center}
.hero__cup{font-size:10rem;line-height:1;filter:drop-shadow(0 24px 48px rgba(212,168,75,.3));animation:floatCup 4s ease-in-out infinite}
@keyframes floatCup{0%,100%{transform:translateY(0) rotate(-3deg)}50%{transform:translateY(-16px) rotate(3deg)}}
.hero__steam{position:absolute;bottom:calc(100% - 60px);width:3px;border-radius:3px;background:linear-gradient(to top,rgba(255,255,255,.35),transparent);animation:steam 2.8s ease-in-out infinite}
.hero__steam--1{left:38%;height:44px;animation-delay:0s}
.hero__steam--2{left:50%;height:60px;animation-delay:.45s}
.hero__steam--3{left:62%;height:36px;animation-delay:.9s}
@keyframes steam{0%{opacity:0;transform:scaleX(1) translateY(0)}50%{opacity:.75}100%{opacity:0;transform:scaleX(1.6) translateY(-32px)}}
.hero__float{position:absolute;background:rgba(255,255,255,.07);backdrop-filter:blur(8px);border:1px solid rgba(212,168,75,.22);border-radius:50px;padding:9px 18px;font-size:.75rem;font-weight:600;color:rgba(250,240,230,.85);display:flex;align-items:center;gap:7px;animation:floatPill 3.5s ease-in-out infinite;white-space:nowrap}
.hero__float--tl{top:6%;right:-8%;animation-delay:0s}
.hero__float--br{bottom:16%;left:-12%;animation-delay:.9s}
.hero__float--ml{top:48%;right:-14%;animation-delay:1.6s}
@keyframes floatPill{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
.hero__scroll{position:absolute;bottom:28px;left:50%;transform:translateX(-50%);width:24px;height:40px;border:1.5px solid rgba(212,168,75,.3);border-radius:12px;display:flex;justify-content:center;padding-top:6px}
.hero__scroll-dot{width:4px;height:8px;background:var(--gold);border-radius:2px;animation:scrollAnim 2s ease-in-out infinite}
@keyframes scrollAnim{0%{opacity:1;transform:translateY(0)}100%{opacity:0;transform:translateY(14px)}}

/* ────────────────────────────────────────────────────────────
   MARQUEE
──────────────────────────────────────────────────────────── */
.marquee-strip{background:linear-gradient(135deg,var(--caramel),var(--brown-rich));padding:13px 0;overflow:hidden}
.marquee-track{display:flex;animation:marquee 30s linear infinite;width:max-content}
.marquee-item{font-size:.72rem;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:rgba(255,255,255,.82);padding:0 28px;white-space:nowrap;display:flex;align-items:center;gap:8px;border-right:1px solid rgba(255,255,255,.15)}
.marquee-item svg{opacity:.5}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* ────────────────────────────────────────────────────────────
   SECTION HELPERS
──────────────────────────────────────────────────────────── */
.section-gap{padding:88px 0}
.section-alt{background:var(--smoke)}
.section-head{margin-bottom:48px}
.section-label{font-size:.68rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--caramel);margin-bottom:8px;display:block}
.section-title{font-family:var(--font-serif);font-size:clamp(1.8rem,4vw,2.6rem);font-weight:700;color:var(--text-dark);line-height:1.2;margin-bottom:12px}
.section-sub{font-size:.97rem;color:var(--text-muted);line-height:1.75;max-width:520px;margin:0 auto}
.btn-link-more{display:inline-flex;align-items:center;gap:6px;font-size:.84rem;font-weight:600;color:var(--brown-rich);text-decoration:none;transition:.22s ease;padding-bottom:2px;border-bottom:1.5px solid rgba(107,53,34,.2)}
.btn-link-more:hover{color:var(--caramel);border-color:var(--caramel)}

/* ────────────────────────────────────────────────────────────
   CATEGORY GRID
──────────────────────────────────────────────────────────── */
.cat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:16px}
.cat-card{display:flex;flex-direction:column;align-items:center;padding:28px 16px;background:#fff;border:1.5px solid var(--border);border-radius:20px;text-decoration:none;transition:.25s ease;box-shadow:0 2px 8px rgba(28,10,0,.05)}
.cat-card:hover{transform:translateY(-5px);box-shadow:0 12px 28px rgba(28,10,0,.10);border-color:var(--caramel)}
.cat-card__icon{font-size:2.4rem;margin-bottom:10px;filter:drop-shadow(0 4px 8px rgba(0,0,0,.1))}
.cat-card__name{font-family:var(--font-serif);font-size:.9rem;font-weight:700;color:var(--text-dark);margin:0 0 3px;text-align:center}
.cat-card__count{font-size:.72rem;color:var(--text-muted);margin:0}

/* ────────────────────────────────────────────────────────────
   MENU TABS
──────────────────────────────────────────────────────────── */
.menu-tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:36px;background:#fff;padding:6px;border-radius:16px;border:1px solid var(--border);box-shadow:0 2px 8px rgba(28,10,0,.05);width:fit-content}
.menu-tab{font-size:.78rem;font-weight:600;letter-spacing:.3px;padding:8px 18px;border-radius:10px;text-decoration:none;color:var(--text-muted);transition:.22s ease;white-space:nowrap}
.menu-tab:hover{background:var(--cream);color:var(--text-dark)}
.menu-tab.active{background:var(--brown-rich);color:#fff}

/* ────────────────────────────────────────────────────────────
   PRODUCTS GRID (shared with index)
──────────────────────────────────────────────────────────── */
.products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px}

/* ────────────────────────────────────────────────────────────
   PRODUCT CARD  (used via <?php echo $__env->make(, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>)
──────────────────────────────────────────────────────────── */
.pc{background:#fff;border-radius:20px;border:1px solid var(--border);overflow:hidden;transition:.25s ease;display:flex;flex-direction:column;box-shadow:0 2px 8px rgba(28,10,0,.05)}
.pc:hover{transform:translateY(-6px);box-shadow:0 14px 36px rgba(28,10,0,.11)}
.pc__img-wrap{position:relative;height:190px;overflow:hidden;background:var(--smoke);flex-shrink:0}
.pc__img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
.pc:hover .pc__img{transform:scale(1.06)}
.pc__img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:4rem;background:linear-gradient(135deg,var(--cream-dark),var(--cream))}
.pc__overlay{position:absolute;inset:0;background:rgba(28,10,0,.42);display:flex;align-items:center;justify-content:center;opacity:0;transition:.25s ease}
.pc:hover .pc__overlay{opacity:1}
.pc__overlay-btn{background:rgba(255,255,255,.95);color:var(--brown-rich);font-size:.76rem;font-weight:700;padding:8px 20px;border-radius:50px;transform:translateY(8px);transition:.22s ease;text-decoration:none;letter-spacing:.3px}
.pc:hover .pc__overlay-btn{transform:translateY(0)}
.pc__badges{position:absolute;top:10px;left:10px;display:flex;flex-direction:column;gap:5px}
.pc__badge{font-size:.6rem;font-weight:800;letter-spacing:.8px;text-transform:uppercase;padding:4px 9px;border-radius:50px;line-height:1}
.pc__badge--bs{background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso)}
.pc__badge--new{background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff}
.pc__badge--low{background:rgba(239,68,68,.9);color:#fff}
.pc__badge--out{background:#374151;color:#fff}
.pc__body{padding:16px;display:flex;flex-direction:column;flex:1}
.pc__cat{font-size:.65rem;font-weight:700;letter-spacing:.8px;text-transform:uppercase;padding:3px 10px;border-radius:50px;background:var(--cream-dark);color:var(--brown-rich);border:1px solid rgba(107,53,34,.12);display:inline-block;margin-bottom:8px;width:fit-content}
.pc__name{font-family:var(--font-serif);font-size:.98rem;font-weight:700;color:var(--text-dark);margin:0 0 6px;line-height:1.3;flex:1}
.pc__name a{color:inherit;text-decoration:none}
.pc__name a:hover{color:var(--caramel)}
.pc__desc{font-size:.75rem;color:var(--text-muted);line-height:1.5;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.pc__footer{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:auto}
.pc__price{font-family:var(--font-serif);font-size:1.08rem;font-weight:700;color:var(--brown-rich)}
.pc__add{width:36px;height:36px;border-radius:50%;background:var(--brown-rich);color:#fff;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.9rem;transition:.22s ease;text-decoration:none;flex-shrink:0}
.pc__add:hover{background:var(--espresso);color:#fff;transform:scale(1.1)}
.pc__add:disabled{background:#d1d5db;cursor:not-allowed;transform:none}

/* ────────────────────────────────────────────────────────────
   ABOUT
──────────────────────────────────────────────────────────── */
.about-section{background:var(--cream-light)}
.about-visual{position:relative;height:440px}
.about-placeholder{border-radius:20px;background:linear-gradient(135deg,var(--cream-dark),var(--cream));border:1px solid var(--border);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;height:100%}
.about-placeholder{font-size:3.5rem}
.about-placeholder small{font-size:.7rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted)}
.about-img{position:absolute;overflow:hidden;border-radius:20px}
.about-img--main{top:0;left:0;width:68%;height:78%}
.about-img--sm{width:40%;height:40%}
.about-img--tr{top:4%;right:0}
.about-img--bl{bottom:0;left:8%}
.about-badge{position:absolute;bottom:10%;right:-6%;background:var(--brown-rich);color:#fff;border-radius:16px;padding:16px 20px;text-align:center;box-shadow:0 10px 28px rgba(28,10,0,.2)}
.about-badge__n{display:block;font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--gold);line-height:1}
.about-badge__l{font-size:.7rem;color:rgba(255,255,255,.65);line-height:1.4}
.about-desc{font-size:.97rem;color:var(--text-muted);line-height:1.8;margin-bottom:28px;max-width:none}
.about-values{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.about-value{display:flex;align-items:flex-start;gap:12px;padding:14px;border-radius:14px;background:#fff;border:1px solid var(--border)}
.about-value__icon{width:40px;height:40px;border-radius:10px;background:var(--cream-dark);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.about-value__title{font-size:.87rem;font-weight:700;color:var(--text-dark);margin:0 0 2px}
.about-value__desc{font-size:.75rem;color:var(--text-muted);margin:0;line-height:1.5}

/* ────────────────────────────────────────────────────────────
   TESTIMONIALS
──────────────────────────────────────────────────────────── */
.testi-section{background:var(--espresso);padding:88px 0}
.testi-card{background:rgba(255,255,255,.055);border:1px solid rgba(212,168,75,.15);border-radius:20px;padding:28px;height:100%;display:flex;flex-direction:column;transition:.22s ease}
.testi-card:hover{background:rgba(255,255,255,.09)}
.testi-stars{color:var(--gold);font-size:.9rem;letter-spacing:1px;margin-bottom:14px}
.testi-text{font-family:var(--font-serif);font-style:italic;font-size:.92rem;color:rgba(250,240,230,.72);line-height:1.75;flex:1;margin-bottom:20px}
.testi-author{display:flex;align-items:center;gap:12px}
.testi-avatar{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--caramel),var(--brown-rich));color:#fff;font-weight:700;font-size:.9rem;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.testi-name{font-size:.85rem;font-weight:700;color:#fff;margin:0}
.testi-role{font-size:.72rem;color:rgba(250,240,230,.42);margin:0}

/* ────────────────────────────────────────────────────────────
   CTA
──────────────────────────────────────────────────────────── */
.cta-section{position:relative;padding:88px 0;background:linear-gradient(135deg,var(--brown-deep),var(--brown-rich));overflow:hidden}
.cta-bg{position:absolute;inset:0;background-image:radial-gradient(circle,rgba(212,168,75,.07) 1px,transparent 1px);background-size:30px 30px}
.cta-content{position:relative;z-index:2;max-width:620px;margin:0 auto}
.cta-title{font-family:var(--font-serif);font-size:clamp(1.9rem,4vw,3rem);font-weight:700;color:#fff;margin:8px 0 16px}
.cta-sub{font-size:1rem;color:rgba(255,255,255,.68);line-height:1.75}
.btn-gold-lg{display:inline-flex;align-items:center;gap:9px;background:linear-gradient(135deg,var(--gold),var(--caramel));color:var(--espresso);font-weight:800;font-size:.88rem;letter-spacing:1px;text-transform:uppercase;border:none;border-radius:50px;padding:16px 38px;text-decoration:none;transition:.25s ease;box-shadow:0 6px 24px rgba(212,168,75,.4)}
.btn-gold-lg:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(212,168,75,.55);color:var(--espresso)}
.btn-outline-light-lg{display:inline-flex;align-items:center;gap:8px;border:1.5px solid rgba(255,255,255,.35);color:rgba(255,255,255,.82);border-radius:50px;padding:15px 34px;font-size:.88rem;font-weight:600;letter-spacing:.5px;text-decoration:none;transition:.22s ease}
.btn-outline-light-lg:hover{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.65);color:#fff}

/* ────────────────────────────────────────────────────────────
   EMPTY STATE
──────────────────────────────────────────────────────────── */
.empty-state{text-align:center;padding:60px 20px;color:var(--text-muted)}
.empty-state span{font-size:5rem;opacity:.2;display:block;margin-bottom:12px}

/* ────────────────────────────────────────────────────────────
   RESPONSIVE
──────────────────────────────────────────────────────────── */
@media(max-width:991px){
  .hero__wrap{padding:90px 0 60px}
  .hero__stats{display:none}
  .about-visual{height:300px}
  .about-values{grid-template-columns:1fr}
}
@media(max-width:767px){
  .section-gap{padding:60px 0}
  .products-grid{grid-template-columns:repeat(2,1fr);gap:14px}
  .cat-grid{grid-template-columns:repeat(3,1fr)}
}
@media(max-width:480px){
  .cat-grid{grid-template-columns:repeat(2,1fr)}
  .products-grid{grid-template-columns:1fr 1fr}
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>