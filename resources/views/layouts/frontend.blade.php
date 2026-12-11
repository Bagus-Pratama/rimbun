<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RIMBUN — Cafe, Coffee & Good Company')</title>

    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
        :root {
            --rimbun-bg: #F7F6F2;
            --rimbun-surface: #FFFFFF;
            --rimbun-surface-card: #FFFFFF;
            --rimbun-surface-hover: #F0F0ED;
            --rimbun-text-primary: #202124;
            --rimbun-text-muted: #686B70;
            --rimbun-text-subtle: #92949A;
            --rimbun-blue: #2457F5;
            --rimbun-blue-deep: #1738A8;
            --rimbun-accent-moss: #2457F5;
            --rimbun-accent-sage: #2457F5;
            --rimbun-accent-glow: rgba(36, 87, 245, 0.12);
            --rimbun-border: rgba(32, 33, 36, 0.12);
            --rimbun-border-hover: rgba(32, 33, 36, 0.24);
            --font-serif: 'Cormorant Garamond', Georgia, serif;
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        html { scroll-behavior: smooth; scroll-padding-top: 90px; }
        body { background: var(--rimbun-bg); color: var(--rimbun-text-primary); font-family: var(--font-sans); letter-spacing: -0.015em; line-height: 1.65; overflow-x: hidden; }
        .font-serif { font-family: var(--font-serif); }
        .font-sans { font-family: var(--font-sans); }
        .hero-headline { font-family: var(--font-sans); font-size: clamp(2.8rem, 6.2vw, 5.9rem); line-height: .99; font-weight: 700; letter-spacing: -.06em; text-wrap: balance; }
        .hero-description { max-width: 680px; color: rgba(255,255,255,.78) !important; line-height: 1.8; }
        .hero-section { isolation: isolate; background-color: var(--rimbun-bg); }
        .hero-section > .container { position: relative; z-index: 1; padding-top: clamp(5rem, 9vh, 7rem) !important; padding-bottom: clamp(5rem, 9vh, 7rem) !important; }
        .section-title { font-family: var(--font-sans); font-size: clamp(2.25rem, 4.7vw, 4.5rem); font-weight: 700; line-height: 1.02; letter-spacing: -.055em; }
        .badge-caps, .eyebrow { font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; font-weight: 700; }
        .eyebrow { color: var(--rimbun-blue); display: inline-block; }
        .eyebrow-light { color: rgba(255,255,255,.75); }
        .blue-period { color: var(--rimbun-blue); }
        .rimbun-border { border: 1px solid var(--rimbun-border); }
        .rimbun-border-bottom { border-bottom: 1px solid var(--rimbun-border); }
        .rimbun-border-top { border-top: 1px solid var(--rimbun-border); }
        .rimbun-border-start { border-left: 1px solid var(--rimbun-border); }
        .rimbun-border-end { border-right: 1px solid var(--rimbun-border); }
        .rimbun-card { background: var(--rimbun-surface); border: 1px solid var(--rimbun-border); border-radius: 4px; overflow: hidden; transition: transform .45s cubic-bezier(.2,.7,.2,1), border-color .3s ease, box-shadow .3s ease; }
        .rimbun-card:hover { transform: translateY(-6px); border-color: rgba(36,87,245,.35); box-shadow: 0 18px 38px rgba(32,33,36,.08); }
        .rimbun-navbar {
            position: fixed; top: 1rem; left: 50%; width: min(1240px, calc(100% - 2rem)); z-index: 1030;
            transform: translateX(-50%); border: 1px solid rgba(32,33,36,.09); border-radius: 999px;
            background: rgba(247,246,242,.91) !important; backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 12px 38px rgba(32,33,36,.10); opacity: 1; visibility: visible;
            transition: transform .38s cubic-bezier(.2,.7,.2,1), opacity .28s ease, visibility .28s ease, box-shadow .25s ease;
        }
        .rimbun-navbar.navbar-hidden { transform: translate(-50%, calc(-100% - 2rem)); opacity: 0; visibility: hidden; pointer-events: none; }
        .rimbun-navbar .navbar { padding-top: .65rem !important; padding-bottom: .65rem !important; }
        .rimbun-navbar .navbar-brand span:first-child { color: var(--rimbun-text-primary) !important; font-family: var(--font-sans); font-weight: 800 !important; letter-spacing: .18em !important; }
        .rimbun-navbar .navbar-brand .badge-caps { color: var(--rimbun-text-muted) !important; border-color: var(--rimbun-border) !important; }
        .rimbun-navbar .nav-link-rimbun { color: var(--rimbun-text-primary); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; transition: color .2s ease; padding: .55rem .7rem; }
        .rimbun-navbar .nav-link-rimbun:hover, .rimbun-navbar .nav-link-rimbun:focus { color: var(--rimbun-blue); }
        .btn-rimbun-primary, .btn-rimbun-outline, .btn-rimbun-light { display: inline-flex; align-items: center; justify-content: center; gap: .65rem; font-family: var(--font-sans); font-size: .76rem; letter-spacing: .04em; font-weight: 700; padding: .9rem 1.25rem; border-radius: 12px; text-decoration: none; transition: transform .25s ease, background-color .25s ease, color .25s ease, border-color .25s ease; }
        .btn-rimbun-primary { background: var(--rimbun-blue); color: #fff; border: 1px solid var(--rimbun-blue); }
        .btn-rimbun-primary:hover { background: var(--rimbun-blue-deep); border-color: var(--rimbun-blue-deep); color: #fff; transform: translateY(-2px); }
        .btn-rimbun-outline { background: rgba(255,255,255,.08); color: #fff; border: 1px solid rgba(255,255,255,.6); }
        .btn-rimbun-outline:hover { background: #fff; color: var(--rimbun-text-primary); border-color: #fff; }
        .btn-rimbun-light { background: #fff; color: var(--rimbun-blue); border: 1px solid #fff; }
        .btn-rimbun-light:hover { background: #EAF0FF; color: var(--rimbun-blue-deep); transform: translateY(-2px); }
        .btn-rimbun-light.disabled { opacity: .72; pointer-events: none; }
        .editorial-img-wrap { position: relative; overflow: hidden; background: #E8E8E5; }
        .editorial-img-wrap img { transition: transform .8s cubic-bezier(.16,1,.3,1), filter .8s ease; }
        .rimbun-card:hover .editorial-img-wrap img { transform: scale(1.045); }
        .accent-pill { color: #fff; border: 1px solid rgba(255,255,255,.4); background: rgba(32,33,36,.75); padding: .3rem .65rem; font-size: .62rem; letter-spacing: .1em; text-transform: uppercase; }
        .section-reveal { opacity: 0; transform: translateY(28px); transition: opacity .75s ease, transform .75s cubic-bezier(.2,.7,.2,1); }
        .section-reveal.is-visible { opacity: 1; transform: translateY(0); }
        .reveal-item { opacity: 0; transform: translateY(22px); transition: opacity .7s ease, transform .7s cubic-bezier(.2,.7,.2,1); }
        .reveal-item.is-visible { opacity: 1; transform: translateY(0); }
        .rimbun-navbar .navbar-toggler-rimbun { color: var(--rimbun-text-primary); border: 0; background: transparent; padding: .4rem; }
        .rimbun-navbar .navbar-toggler-rimbun i { color: var(--rimbun-text-primary) !important; }
        .business-section { padding: clamp(4rem, 6.5vw, 6.5rem) 0 clamp(4.5rem, 7vw, 7rem); background: var(--rimbun-bg); position: relative; }
        .business-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(320px, .78fr); gap: clamp(2.5rem, 8vw, 9rem); align-items: center; }
        .business-copy { max-width: 700px; }
        .business-description, .section-intro { max-width: 520px; color: var(--rimbun-text-muted); font-size: clamp(.95rem, 1.25vw, 1.08rem); line-height: 1.8; }
        .text-link-blue { display: inline-flex; align-items: center; gap: 1rem; margin-top: 1.2rem; color: var(--rimbun-blue); font-size: .9rem; font-weight: 700; text-decoration: none; }
        .text-link-blue span { transition: transform .2s ease; }
        .text-link-blue:hover span { transform: translate(3px,-3px); }
        .business-socials { display: flex; flex-wrap: wrap; gap: .65rem; margin-top: 2.2rem; padding-top: 1.25rem; border-top: 1px solid var(--rimbun-border); }
        .business-socials-label { flex: 0 0 100%; margin-bottom: .2rem; color: var(--rimbun-text-muted); font-size: .64rem; font-weight: 800; letter-spacing: .14em; }
        .social-cta { display: inline-flex; align-items: center; gap: .65rem; min-width: 175px; padding: .75rem .9rem; border: 1px solid var(--rimbun-border); border-radius: 4px; color: var(--rimbun-text-primary); text-decoration: none; transition: border-color .25s ease, background .25s ease, transform .25s ease; }
        .social-cta > i:first-child { color: var(--rimbun-blue); font-size: 1.15rem; }
        .social-cta > span { display: flex; flex-direction: column; font-size: .8rem; font-weight: 800; line-height: 1.35; }
        .social-cta small { color: var(--rimbun-text-muted); font-size: .65rem; font-weight: 500; }
        .social-cta > i:last-child { margin-left: auto; color: var(--rimbun-blue); }
        .social-cta:hover { border-color: var(--rimbun-blue); background: rgba(36,87,245,.045); color: var(--rimbun-text-primary); transform: translateY(-2px); }
        .business-details { max-width: 520px; width: 100%; justify-self: end; }
        .business-blue-block { padding: clamp(1.6rem, 3vw, 2.6rem); background: var(--rimbun-blue); color: #fff; position: relative; overflow: hidden; }
        .business-blue-block:after { content: ''; position: absolute; width: 210px; height: 210px; border: 1px solid rgba(255,255,255,.2); border-radius: 50%; right: -85px; top: -95px; pointer-events: none; }
        .business-hours-label { margin-top: 2.2rem; color: rgba(255,255,255,.7); font-size: .78rem; }
        .business-hours { font-size: 1rem; line-height: 1.8; }
        .business-hours strong { font-size: clamp(1.1rem, 2vw, 1.45rem); }
        .business-location { display: flex; align-items: flex-start; gap: .8rem; margin: 1.7rem 0; padding-top: 1.4rem; border-top: 1px solid rgba(255,255,255,.24); }
        .business-location i { font-size: 1.2rem; }
        .business-location small { display: inline-block; margin-top: .3rem; color: rgba(255,255,255,.68); }
        .business-note { display: flex; align-items: center; gap: .6rem; padding-top: 1rem; color: var(--rimbun-text-muted); font-size: .65rem; letter-spacing: .12em; font-weight: 700; }
        .business-note-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--rimbun-blue); }
        .menu-section { background: #fff; padding-top: clamp(4rem, 7vw, 7rem) !important; padding-bottom: clamp(4rem, 7vw, 7rem) !important; }
        .filter-btn { border-radius: 999px; border-color: var(--rimbun-border); color: var(--rimbun-text-primary); background: transparent; font-size: .72rem; padding: .6rem 1rem; letter-spacing: 0; text-transform: none; }
        .filter-btn:hover, .filter-btn.active { background: var(--rimbun-blue); color: #fff; border-color: var(--rimbun-blue); }
        .product-name { color: var(--rimbun-text-primary); }
        .product-price { color: var(--rimbun-blue); }
        .gallery-section { background: var(--rimbun-bg); padding-top: clamp(4.5rem, 8vw, 8rem) !important; padding-bottom: clamp(4rem, 7vw, 7rem) !important; }
        .gallery-heading { display: flex; align-items: end; justify-content: space-between; gap: 2rem; margin-bottom: clamp(2rem, 5vw, 4rem); }
        .gallery-intro { max-width: 330px; margin-bottom: .25rem; }
        .gallery-masonry { display: grid; grid-template-columns: repeat(12, minmax(0,1fr)); grid-auto-rows: 42px; gap: clamp(.7rem, 1.5vw, 1.35rem); align-items: stretch; }
        .gallery-item { margin: 0; min-width: 0; }
        .gallery-item-1 { grid-column: 1 / span 5; grid-row: span 7; }
        .gallery-item-2 { grid-column: 7 / span 3; grid-row: span 5; margin-top: 2.2rem; }
        .gallery-item-3 { grid-column: 10 / span 3; grid-row: span 4; margin-top: -1.3rem; }
        .gallery-item-4 { grid-column: 2 / span 3; grid-row: span 4; margin-top: -1rem; }
        .gallery-item-5 { grid-column: 6 / span 4; grid-row: span 6; margin-top: 1.2rem; }
        .gallery-item-6 { grid-column: 10 / span 3; grid-row: span 5; margin-top: 2.5rem; }
        .gallery-item:nth-child(n+7) { grid-column: span 4; grid-row: span 5; }
        .gallery-image-wrap { height: 100%; width: 100%; overflow: hidden; position: relative; background: #E8E8E5; }
        .gallery-image-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .8s cubic-bezier(.16,1,.3,1), filter .5s ease; }
        .gallery-item:hover .gallery-image-wrap img { transform: scale(1.045); }
        .gallery-image-index { position: absolute; right: .8rem; bottom: .8rem; color: white; background: rgba(32,33,36,.65); padding: .3rem .55rem; font-size: .65rem; letter-spacing: .1em; }
        .dummy-note { color: var(--rimbun-text-subtle); font-size: .75rem; margin-top: 1rem; }
        .gallery-cta-row { margin-top: clamp(2.5rem, 5vw, 4rem); padding-top: 1.5rem; border-top: 1px solid var(--rimbun-border); display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; }
        .gallery-cta-copy { font-size: clamp(1.2rem, 2.4vw, 2rem); font-weight: 700; letter-spacing: -.04em; }
        .visit-section { background: #fff; padding: 0 0 clamp(4rem, 7vw, 7rem); }
        .visit-panel { background: var(--rimbun-blue); color: #fff; padding: clamp(2rem, 6vw, 5.5rem); display: flex; align-items: end; justify-content: space-between; gap: 2rem; position: relative; overflow: hidden; }
        .visit-title { font-size: clamp(3.5rem, 8vw, 7.5rem); line-height: .88; font-weight: 800; letter-spacing: -.07em; margin: 1.2rem 0 0; position: relative; z-index: 1; }
        .visit-title span { color: #B9C8FF; }
        .visit-action { max-width: 300px; position: relative; z-index: 1; }
        .visit-action p { color: rgba(255,255,255,.78); font-size: .9rem; }
        .visit-graphic { position: absolute; right: 28%; top: -42%; font-size: clamp(15rem, 30vw, 32rem); font-weight: 800; line-height: 1; color: rgba(255,255,255,.07); letter-spacing: -.1em; pointer-events: none; }
        .rimbun-footer { background: #202124; color: #fff; }
        .rimbun-footer p, .rimbun-footer a { color: rgba(255,255,255,.68); }
        .rimbun-footer a:hover { color: #fff; }
        @media (max-width: 991.98px) {
            .rimbun-navbar { top: .65rem; width: calc(100% - 1.25rem); border-radius: 1.2rem; }
            .rimbun-navbar:has(.navbar-collapse.show) { border-radius: 1.2rem; }
            .navbar-collapse { background: rgba(247,246,242,.98); backdrop-filter: blur(16px); border-top: 1px solid var(--rimbun-border); padding: .8rem .25rem .35rem; margin-top: .65rem; }
            .rimbun-navbar .navbar-nav { align-items: stretch !important; }
            .rimbun-navbar .navbar-nav .btn { margin: .5rem 0 0 !important; }
            .business-grid { grid-template-columns: 1fr; gap: 2.5rem; }
            .business-details { justify-self: stretch; max-width: none; }
            .gallery-masonry { grid-auto-rows: 32px; }
            .gallery-item-1 { grid-column: 1 / span 7; }
            .gallery-item-2 { grid-column: 9 / span 4; }
            .gallery-item-3 { grid-column: 8 / span 5; }
            .gallery-item-4 { grid-column: 1 / span 4; }
            .gallery-item-5 { grid-column: 5 / span 5; }
            .gallery-item-6 { grid-column: 10 / span 3; }
        }
        @media (max-width: 575.98px) {
            .hero-headline { font-size: clamp(2.55rem, 11.5vw, 3.8rem); line-height: 1.02; }
            .hero-section > .container { padding-top: 5.5rem !important; padding-bottom: 4.5rem !important; }
            .business-section { padding: 4rem 0; }
            .gallery-heading { display: block; }
            .gallery-intro { margin-top: 1.25rem; }
            .gallery-masonry { grid-template-columns: repeat(6, minmax(0,1fr)); grid-auto-rows: 32px; gap: .65rem; }
            .gallery-item-1 { grid-column: 1 / span 4; grid-row: span 5; }
            .gallery-item-2 { grid-column: 5 / span 2; grid-row: span 4; margin-top: 1.2rem; }
            .gallery-item-3 { grid-column: 4 / span 3; grid-row: span 4; margin-top: 0; }
            .gallery-item-4 { grid-column: 1 / span 3; grid-row: span 4; margin-top: -.4rem; }
            .gallery-item-5 { grid-column: 2 / span 4; grid-row: span 5; margin-top: .5rem; }
            .gallery-item-6 { grid-column: 5 / span 2; grid-row: span 4; margin-top: 1rem; }
            .gallery-item:nth-child(n+7) { grid-column: span 3; grid-row: span 4; }
            .gallery-cta-row, .visit-panel { align-items: flex-start; flex-direction: column; }
            .visit-action { max-width: none; }
            .visit-graphic { right: -4%; top: -10%; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; scroll-behavior: auto !important; }
            .section-reveal, .reveal-item { opacity: 1; transform: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="rimbun-wrapper d-flex flex-column min-vh-100">

    <!-- ================= NAVBAR (TRANSPARAN & AUTO-HIDE) ================= -->
    <header class="rimbun-navbar">
        <nav class="navbar navbar-expand-lg px-3 px-md-5 py-3">
            <div class="container-fluid px-0">
                <!-- Brand Logo / Monogram -->
                <a class="navbar-brand text-decoration-none d-flex align-items-center gap-2" href="{{ url('/') }}">
                    <span class="fs-4 font-serif fw-light tracking-wide text-uppercase" style="letter-spacing: 0.28em;">RIMBUN</span>
                    <span class="badge-caps text-secondary ps-1 d-none d-sm-inline-block border-start border-secondary ps-2" style="border-color: rgba(255,255,255,0.15) !important;">Café & Space</span>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button class="navbar-toggler navbar-toggler-rimbun d-lg-none" 
                        type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#rimbunNav" 
                        aria-controls="rimbunNav" 
                        aria-expanded="false" 
                        aria-label="Toggle navigation">
                    <i class="bi bi-list fs-2"></i>
                </button>

                <!-- Navigation Links (Private Rooms & Reserve Table Telah Dihapus) -->
                <div class="collapse navbar-collapse justify-content-end" id="rimbunNav">
                    <ul class="navbar-nav align-items-lg-center gap-lg-4 my-3 my-lg-0">
                        <li class="nav-item">
                            <a class="nav-link nav-link-rimbun" href="#info">Tentang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-rimbun" href="#menu">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-rimbun" href="#space">Suasana</a>
                        <li class="nav-item"><a class="btn btn-rimbun-primary btn-sm ms-lg-2" href="#visit">Kunjungi ↗</a></li>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- KONTEN UTAMA HALAMAN -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="rimbun-footer rimbun-border-top py-5">
        <div class="container-fluid px-3 px-md-5">
            <div class="row g-4 justify-content-between">
                
                <div class="col-12 col-md-4">
                    <span class="fs-4 font-serif text-white tracking-wide text-uppercase" style="letter-spacing: 0.28em;">RIMBUN</span>
                    <p class="small text-secondary mt-2 mb-0" style="color: var(--rimbun-text-muted) !important;">
                        Tempat untuk menikmati kopi, menemukan favorit baru, dan menghabiskan waktu bersama orang-orang terdekat.
                    </p>
                </div>

                <div class="col-6 col-md-3">
                    <div class="badge-caps text-secondary mb-2">Lokasi</div>
                    <p class="small mb-0">
                        Bandung, Indonesia<br>
                        <span class="text-white-50">Alamat lengkap segera hadir.</span>
                    </p>
                </div>

                <div class="col-6 col-md-3">
                    <div class="badge-caps text-secondary mb-2">Jam Operasional</div>
                    <p class="small mb-0">Setiap hari<br><span class="text-white">08.00–23.00 WIB</span><br><span class="text-white-50">Informasi dummy sementara.</span></p>
                </div>

            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-4 mt-5 rimbun-border-top gap-3">
                <span class="badge-caps text-secondary" style="font-size: 0.65rem;">
                    &copy; {{ date('Y') }} RIMBUN CAFÉ & SPACE. HAK CIPTA DILINDUNGI.
                </span>
                <div class="d-flex gap-4">
                    <span class="small">Instagram segera hadir</span>
                </div>
            </div>
        </div>
    </footer>

</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    (() => {
        const navbar = document.querySelector('.rimbun-navbar');
        const navCollapse = document.getElementById('rimbunNav');
        if (!navbar) return;

        let lastScrollY = window.scrollY;
        let scrollTicking = false;
        let clickToggleTimer;
        const scrollThreshold = 8;

        const showNavbar = () => navbar.classList.remove('navbar-hidden');
        const hideNavbar = () => navbar.classList.add('navbar-hidden');
        const toggleNavbar = () => navbar.classList.contains('navbar-hidden') ? showNavbar() : hideNavbar();

        window.addEventListener('scroll', () => {
            if (scrollTicking) return;
            scrollTicking = true;
            window.requestAnimationFrame(() => {
                const currentY = window.scrollY;
                if (currentY <= 24) {
                    showNavbar();
                } else if (currentY > lastScrollY + scrollThreshold) {
                    hideNavbar();
                } else if (currentY < lastScrollY - scrollThreshold) {
                    showNavbar();
                }
                lastScrollY = currentY;
                scrollTicking = false;
            });
        }, { passive: true });

        // Klik di area konten bergantian menyembunyikan/menampilkan navbar.
        // Klik di dalam navbar tetap dapat digunakan untuk navigasi dan hamburger.
        document.addEventListener('click', (event) => {
            if (navbar.contains(event.target)) {
                showNavbar();
                return;
            }
            toggleNavbar();
        });

        // Tutup menu mobile setelah tautan navigasi dipilih.
        document.querySelectorAll('#rimbunNav a[href^="#"]').forEach(link => {
            link.addEventListener('click', () => {
                if (navCollapse && navCollapse.classList.contains('show') && window.bootstrap) {
                    bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                }
                // Setelah memilih tujuan, navbar disembunyikan agar tidak menutupi konten.
                window.clearTimeout(clickToggleTimer);
                clickToggleTimer = window.setTimeout(hideNavbar, 80);
            });
        });

        // Tautan media sosial dummy belum diarahkan ke akun yang belum dibuat.
        document.querySelectorAll('[data-placeholder-link]').forEach(link => {
            link.addEventListener('click', event => event.preventDefault());
        });
    })();
</script>
@stack('scripts')
</body>
</html>