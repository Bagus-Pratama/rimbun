@extends('layouts.frontend')

@section('title', 'RIMBUN — Kafe & Ruang Nyaman')

@push('styles')
<style>
    .menu-search-wrap { border: 1px solid var(--rimbun-border); border-radius: 12px; overflow: hidden; background: #fff; transition: border-color .2s ease, box-shadow .2s ease; }
    .menu-search-wrap:focus-within { border-color: rgba(36, 87, 245, .6); box-shadow: 0 0 0 3px rgba(36, 87, 245, .08); }
    .menu-search-icon, .menu-search-input, .menu-search-clear { border: 0; background: transparent; box-shadow: none !important; }
    .menu-search-icon { color: var(--rimbun-text-muted); padding-left: 1rem; }
    .menu-search-input { min-height: 46px; font-family: var(--font-sans); font-size: .85rem; }
    .menu-search-input:focus { background: transparent; }
    .menu-search-input::placeholder { color: var(--rimbun-text-subtle); }
    .menu-search-clear { color: var(--rimbun-text-muted); padding-inline: 1rem; }
    .menu-search-clear:hover { color: var(--rimbun-blue); }
    #menu-no-results[hidden], #menu-search-clear[hidden] { display: none !important; }
    @media (max-width: 767.98px) {
        .menu-search-wrap { margin-top: .5rem; }
        .menu-search-wrap + .d-flex { justify-content: flex-start !important; }
    }
</style>
@endpush

@section('content')
<!-- ================= HERO SECTION (FULLSCREEN & RATA TENGAH) ================= -->
<section id="about" class="hero-section position-relative min-vh-100 d-flex align-items-center justify-content-center overflow-hidden pt-5"
         style="background-image: linear-gradient(to bottom, rgba(12, 12, 12, 0.48) 0%, rgba(12, 12, 12, 0.58) 58%, rgba(12, 12, 12, 0.78) 84%, var(--rimbun-bg) 100%), url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1920&q=80'); background-position: center; background-size: cover; background-repeat: no-repeat;">
    
    <div class="container px-3 px-md-5 py-5 w-100 text-center animate-fade-up">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-8">
                
                <!-- Judul Utama (Rata Tengah) -->
                <h1 class="hero-headline mb-4 text-white" style="max-width: 980px; margin-left: auto; margin-right: auto;">
                    Your next favorite spot.<br class="d-none d-sm-inline">
                </h1>

                <!-- Deskripsi (Rata Tengah) -->
                <p class="hero-description fs-6 fs-md-5 fw-light mb-4 mb-lg-5 col-12 col-xl-9 mx-auto">
                    Tempat untuk menikmati kopi, menemukan favorit baru, dan menghabiskan waktu bersama orang-orang terdekat.
                </p>

                <!-- Tombol Aksi (Rata Tengah) -->
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 pt-2">
                    <a href="#menu" class="btn btn-rimbun-primary text-center">
                        Jelajahi Menu
                    </a>
                    <a href="#space" class="btn btn-rimbun-outline text-center">
                        Lihat Suasana
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ================= INFO BISNIS ================= -->
<section id="info" class="business-section section-reveal">
    <div class="container-fluid px-3 px-md-5">
        <div class="business-grid">
            <div class="business-copy reveal-item">
                <span class="eyebrow">A PLACE TO CONNECT</span>
                <h2 class="section-title mt-3 mb-4">More than just<br> a coffee stop<span class="blue-period">.</span></h2>
                <p class="business-description">Singgah untuk kopi favorit, ngobrol lebih lama, atau menikmati jeda kecil di tengah hari.</p>
                <a href="#menu" class="text-link-blue">Temukan menu favoritmu <span aria-hidden="true">↗</span></a>
                <div class="business-socials" aria-label="Media sosial RIMBUN">
                    <span class="business-socials-label">IKUTI CERITA RIMBUN</span>
                    <a href="#" class="social-cta social-cta-instagram" data-placeholder-link aria-label="Instagram RIMBUN segera hadir">
                        <i class="bi bi-instagram" aria-hidden="true"></i>
                        <span>Instagram <small>Segera hadir</small></span>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="social-cta" data-placeholder-link aria-label="TikTok RIMBUN segera hadir">
                        <i class="bi bi-tiktok" aria-hidden="true"></i>
                        <span>TikTok <small>Segera hadir</small></span>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="business-details reveal-item">
                <div class="business-blue-block">
                    <span class="eyebrow eyebrow-light">COME BY WHENEVER</span>
                    <div class="business-hours-label">Jam operasional</div>
                    <div class="business-hours">Setiap hari<br><strong>08.00 — 23.00 WIB</strong></div>
                    <div class="business-location">
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span><strong>Lokasi RIMBUN</strong><br>Bandung, Indonesia <small>Alamat lengkap segera hadir</small></span>
                    </div>
                    <a class="btn btn-rimbun-light" href="#visit">Info kunjungan <span aria-hidden="true">↗</span></a>
                </div>
                <div class="business-note"><span class="business-note-dot"></span> GOOD COFFEE. GOOD COMPANY.</div>
            </div>
        </div>
    </div>
</section>

<!-- ================= MENU PILIHAN (DENGAN FILTER ID) ================= -->
<section id="menu" class="menu-section py-5 py-lg-6 section-reveal">
    <div class="container-fluid px-3 px-md-5">
        
        <!-- Header Section & Tombol Filter Kategori Interaktif -->
        <div class="row align-items-end justify-content-between mb-4 mb-lg-5 g-3">
            <div class="col-12 col-md-6">
                <span class="badge-caps" >THE MENU</span>
                <h2 class="section-title mt-2 mb-0">Find your kind of good<span class="blue-period">.</span></h2>
                <p class="section-intro mt-3 mb-0">Pilihan untuk menemani harimu, dari tegukan pertama sampai suapan terakhir.</p>
            </div>
            
            <div class="col-12 col-md-6">
                <label for="menu-search" class="visually-hidden">Cari makanan atau minuman</label>
                <div class="input-group menu-search-wrap mb-3">
                    <span class="input-group-text menu-search-icon" aria-hidden="true"><i class="bi bi-search"></i></span>
                    <input type="search" id="menu-search" class="form-control menu-search-input"
                           placeholder="Cari makanan atau minuman..." autocomplete="off"
                           aria-label="Cari makanan atau minuman">
                    <button type="button" class="btn menu-search-clear" id="menu-search-clear"
                            aria-label="Hapus pencarian" hidden><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="d-flex flex-wrap justify-content-md-end gap-2">
                    <button type="button" class="btn btn-rimbun-outline btn-sm active filter-btn" data-filter="all">Semua</button>
                    @foreach($categories as $category)
                        <button type="button" class="btn btn-rimbun-outline btn-sm filter-btn" data-filter="{{ $category->id }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Daftar Produk Grid -->
        <div class="row g-4 g-xl-4" id="menu-grid">
            @forelse($products as $product)
                <div class="col-12 col-md-6 col-lg-4 d-flex menu-item" data-category="{{ $product->category_id }}">
                    <article class="rimbun-card w-100 d-flex flex-column {{ $product->is_available ? '' : 'product-sold-out' }}">
                        <div class="editorial-img-wrap position-relative">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                                 alt="{{ $product->name }}"
                                 class="w-100 object-fit-cover"
                                 style="aspect-ratio: 16/11; {{ !$product->is_available ? 'filter: grayscale(100%) brightness(65%);' : '' }}
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80';>

                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge-caps accent-pill">
                                    {{ $product->category->name ?? 'Artisan' }}
                                </span>
                            </div>

                            @if($product->is_best_seller)
                                <div class="position-absolute top-0 start-0 m-3" style="z-index: 3;">
                                    <span class="badge-caps" style="background:#2457F5;color:#fff;padding:.55rem .75rem;">
                                        BEST SELLER
                                    </span>
                                </div>
                            @endif

                            @if(!$product->is_available)
                                <div class="position-absolute top-50 start-50 translate-middle" style="z-index: 2;">
                                    <span class="badge-caps"
                                          style="background: rgba(32, 33, 36, 0.92); color: #fff; padding: .65rem 1rem; font-size: .85rem; letter-spacing: 2px; font-weight: 700; white-space: nowrap;">
                                        SOLD OUT
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="p-4 p-xl-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-baseline gap-2 mb-2">
                                    <h3 class="font-serif fs-4 mb-0 product-name fw-normal">
                                        {{ $product->name }}
                                    </h3>
                                    <span class="font-sans fw-semibold product-price fs-6 text-nowrap">
                                        {{ $product->price_formatted }}
                                    </span>
                                </div>

                                <p class="small mb-3" style="color: var(--rimbun-text-muted); line-height: 1.6;">
                                    {{ $product->description }}
                                </p>
                            </div>

                            <div class="pt-3 rimbun-border-top">
                                @if(!$product->is_available)
                                    <span class="badge-caps text-secondary" style="font-size: 0.65rem;">
                                        Sedang tidak tersedia
                                    </span>
                                @else
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 py-5 text-center">
                    <div class="p-5 rimbun-border" style="background-color: var(--rimbun-surface);">
                        <i class="bi bi-cup-hot fs-1 mb-3 d-block" style="color: var(--rimbun-accent-sage);"></i>
                        <h3 class="font-serif fs-3 mb-2">Something good is brewing</h3>
                        <p class="small mb-0">
                            Menu pilihan sedang disiapkan. Nantikan update berikutnya.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="py-5 text-center" id="menu-no-results" hidden>
            <i class="bi bi-search fs-1 d-block mb-3" style="color: var(--rimbun-text-subtle);"></i>
            <h3 class="font-serif fs-3 mb-2">Menu tidak ditemukan</h3>
            <p class="small mb-0" style="color: var(--rimbun-text-muted);">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
        </div>

    </div>
</section>

<!-- ================= GALERI SUASANA ================= -->
<section id="space" class="gallery-section py-5 py-lg-6 section-reveal">
    <div class="container-fluid px-3 px-md-5">
        <div class="gallery-heading">
            <div>
                <span class="eyebrow">THE RIMBUN EXPERIENCE</span>
                <h2 class="section-title mt-3 mb-0">Good moments<br>happen here<span class="blue-period">.</span></h2>
            </div>
            <p class="section-intro gallery-intro">Sedikit suasana, sudut favorit, dan momen yang bikin ingin berlama-lama.</p>
        </div>

        @if(isset($highlights) && $highlights->count() > 0)
            <div class="gallery-masonry">
                @foreach($highlights as $index => $photo)
                    <figure class="gallery-item gallery-item-{{ ($index % 6) + 1 }} reveal-item">
                        <div class="gallery-image-wrap">
                            <img src="{{ asset('storage/' . $photo->image) }}"
                                 alt="Suasana RIMBUN {{ $index + 1 }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1000&q=80';">
                            <span class="gallery-image-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </figure>
                @endforeach
            </div>
        @else
            <div class="gallery-masonry gallery-masonry-dummy">
                <figure class="gallery-item gallery-item-1 reveal-item"><div class="gallery-image-wrap"><img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=85" alt="Contoh suasana kafe" loading="lazy"><span class="gallery-image-index">01</span></div></figure>
                <figure class="gallery-item gallery-item-2 reveal-item"><div class="gallery-image-wrap"><img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=900&q=85" alt="Contoh area duduk kafe" loading="lazy"><span class="gallery-image-index">02</span></div></figure>
                <figure class="gallery-item gallery-item-3 reveal-item"><div class="gallery-image-wrap"><img src="https://images.unsplash.com/photo-1493857671505-72967e2e2760?auto=format&fit=crop&w=900&q=85" alt="Contoh interior kafe" loading="lazy"><span class="gallery-image-index">03</span></div></figure>
                <figure class="gallery-item gallery-item-4 reveal-item"><div class="gallery-image-wrap"><img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1000&q=85" alt="Contoh suasana meja kafe" loading="lazy"><span class="gallery-image-index">04</span></div></figure>
            </div>
            <p class="dummy-note">Foto contoh sementara — akan diganti dengan foto asli RIMBUN.</p>
        @endif
        <div class="gallery-cta-row">
            <span class="gallery-cta-copy">Make this your next stop.</span>
            <a href="#visit" class="btn btn-rimbun-primary">Rencanakan kunjungan <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>

<!-- ================= VISIT CTA ================= -->
<section id="visit" class="visit-section section-reveal">
    <div class="container-fluid px-3 px-md-5">
        <div class="visit-panel">
            <div>
                <span class="eyebrow eyebrow-light">YOUR NEXT STOP</span>
                <h2 class="visit-title">See you at<br>RIMBUN<span>.</span></h2>
            </div>
            <div class="visit-action">
                <p>Alamat lengkap dan tautan lokasi akan segera tersedia.</p>
                <span class="btn btn-rimbun-light disabled" aria-disabled="true">Google Maps segera hadir</span>
            </div>
            <span class="visit-graphic" aria-hidden="true">R.</span>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const menuItems = Array.from(document.querySelectorAll('.menu-item'));
        const searchInput = document.getElementById('menu-search');
        const clearSearchButton = document.getElementById('menu-search-clear');
        const noResults = document.getElementById('menu-no-results');
        let activeCategory = 'all';

        function normalizeText(value) {
            return (value || '').toLocaleLowerCase('id-ID')
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
        }

        function applyMenuFilters() {
            const query = normalizeText(searchInput ? searchInput.value : '');
            let visibleCount = 0;

            menuItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category') || '';
                const name = item.querySelector('.product-name')?.textContent || '';
                const description = item.querySelector('p')?.textContent || '';
                const searchableText = normalizeText(name + ' ' + description);
                const matchesCategory = activeCategory === 'all' || itemCategory === activeCategory;
                const matchesSearch = !query || searchableText.includes(query);
                const isVisible = matchesCategory && matchesSearch;

                item.style.setProperty('display', isVisible ? 'flex' : 'none', 'important');
                if (isVisible) visibleCount++;
            });

            if (noResults) noResults.hidden = visibleCount !== 0;
            if (clearSearchButton) clearSearchButton.hidden = !(searchInput && searchInput.value.length);
        }

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                activeCategory = this.getAttribute('data-filter') || 'all';
                applyMenuFilters();
            });
        });

        if (searchInput) searchInput.addEventListener('input', applyMenuFilters);

        if (clearSearchButton) {
            clearSearchButton.addEventListener('click', function() {
                if (!searchInput) return;
                searchInput.value = '';
                searchInput.focus();
                applyMenuFilters();
            });
        }

        applyMenuFilters();
    });

    const revealTargets = document.querySelectorAll('.section-reveal, .reveal-item');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });
        revealTargets.forEach(target => revealObserver.observe(target));
    } else {
        revealTargets.forEach(target => target.classList.add('is-visible'));
    }
</script>
@endpush