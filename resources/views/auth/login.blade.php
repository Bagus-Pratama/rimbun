<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — RIMBUN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            color-scheme: light;
            --bg: #F7F6F2;
            --surface: #FFFFFF;
            --text: #202124;
            --muted: #777A80;
            --border: #E2E2DE;
            --accent: #2457F5;
            --accent-deep: #1738A8;
            --danger: #B42318;
            --serif: "Cormorant Garamond", Georgia, serif;
            --sans: "Plus Jakarta Sans", Arial, sans-serif;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font: 14px/1.6 var(--sans);
        }
        a { color: inherit; }
        .auth-layout { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }
        .visual {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(24px, 4vw, 64px);
            overflow: hidden;
            background: #222632;
        }
        .visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(23,56,168,.72), rgba(23,56,168,.18)),
                url("https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1600&q=85") center/cover;
            opacity: .92;
        }
        .visual > * { position: relative; z-index: 1; }
        .brand { font-size: 1.1rem; font-weight: 600; letter-spacing: .22em; text-decoration: none; font-family: 'Cormorant Garamond', serif;}
        .brand span { color: #BFD0FF; }
        .quote { max-width: 470px; }
        .quote p { margin: 0 0 14px; font: clamp(2.4rem, 4.2vw, 4.6rem)/.98 var(--serif); }
        .quote small { color: #ddd; letter-spacing: .12em; text-transform: uppercase; font-size: .68rem; }
        .visual-meta { display: flex; justify-content: space-between; gap: 12px; color: #ddd; font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; }
        .form-pane { min-width: 0; display: flex; flex-direction: column; justify-content: space-between; padding: clamp(24px, 4vw, 64px); }
        .back-link { color: var(--muted); text-decoration: none; font-size: .82rem; }
        .back-link:hover, .text-link:hover { color: var(--accent); }
        .form-wrap { width: 100%; max-width: 420px; margin: 64px auto; }
        .form-pane { background: var(--bg); }
        .back-link { display: inline-flex; align-items: center; gap: 8px; transition: color .2s; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; }
        .eyebrow::before { content: ""; display: inline-block; width: 22px; height: 2px; background: var(--accent); }
        h1 { letter-spacing: -.04em; }
        .intro { line-height: 1.8; }
        .field label { color: #44464B; font-weight: 600; }
        .toggle-password { color: var(--accent); }
        .remember input { accent-color: var(--accent); }
        .visual-meta { color: rgba(255,255,255,.82); }
        .eyebrow { color: var(--accent); font-size: .7rem; letter-spacing: .18em; text-transform: uppercase; }
        h1 { margin: 8px 0; font: 500 clamp(2.6rem, 4vw, 3.6rem)/1 var(--serif); }
        .intro { margin: 0 0 32px; color: var(--muted); }
        .alert { padding: 12px 14px; margin-bottom: 20px; border: 1px solid #F1B7B2; background: #FFF3F2; color: var(--danger); border-radius: 12px; }
        .field { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: .75rem; letter-spacing: .08em; text-transform: uppercase; }
        .input-wrap { display: flex; align-items: center; }
        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%; min-width: 0; padding: 14px 15px; border: 1px solid var(--border);
            border-radius: 12px; outline: none; background: var(--surface); color: var(--text);
            font: inherit; transition: border-color .2s, box-shadow .2s;
        }
        input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(36,87,245,.12); }
        .password-input { padding-right: 76px !important; }
        .toggle-password {
            margin-left: -72px; position: relative; padding: 8px; border: 0; background: transparent;
            color: var(--muted); cursor: pointer; font: inherit; font-size: .75rem;
        }
        .field-error { display: block; margin-top: 7px; color: var(--danger); font-size: .78rem; }
        .form-options { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 4px 0 26px; }
        .remember { display: flex; align-items: center; gap: 8px; color: var(--muted); }
        .remember label { margin: 0; letter-spacing: 0; text-transform: none; }
        .remember input { accent-color: var(--accent); }
        .text-link { color: var(--muted); text-decoration: none; font-size: .8rem; }
        .submit-btn {
            display: flex; width: 100%; align-items: center; justify-content: center; gap: 10px;
            padding: 15px; border: 1px solid var(--accent); border-radius: 999px;
            background: var(--accent); color: #fff; cursor: pointer;
            font: 600 .82rem var(--sans); letter-spacing: .04em;
            transition: background .2s, transform .2s, box-shadow .2s;
            box-shadow: 0 8px 20px rgba(36,87,245,.16);
        }
        .submit-btn:hover { background: var(--accent-deep); border-color: var(--accent-deep); transform: translateY(-1px); box-shadow: 0 10px 24px rgba(36,87,245,.22); }
        .submit-btn:focus-visible, .toggle-password:focus-visible, a:focus-visible { outline: 3px solid rgba(36,87,245,.35); outline-offset: 3px; }
        .footer { display: flex; justify-content: space-between; gap: 12px; color: #666; font-size: .7rem; }
        @media (max-width: 991px) {
            .auth-layout { grid-template-columns: 1fr; }
            .visual { min-height: 230px; padding: 24px; }
            .quote, .visual-meta { display: none; }
            .form-pane { min-height: calc(100vh - 230px); padding: 24px; }
            .form-wrap { margin: 48px auto; }
        }
        @media (max-width: 420px) {
            .form-options, .footer { align-items: flex-start; flex-direction: column; }
            .form-pane { padding: 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>
<body>
<div class="auth-layout">
    <aside class="visual" aria-label="RIMBUN coffee">
        <a class="brand" href="{{ route('home') }}">RIMBUN<span>.</span></a>
        <div class="quote">
            <p>Tempat singgah.<br>Cerita baru.</p>
            <small>Kopi enak, suasana nyaman, waktumu sendiri.</small>
        </div>
        <div class="visual-meta"><span>RUANG UNTUK JEDA</span><span>RIMBUN&nbsp; • &nbsp;COFFEE</span></div>
    </aside>

    <main class="form-pane" id="main-content">
        <a class="back-link" href="{{ route('home') }}">← Kembali ke Beranda</a>

        <section class="form-wrap" aria-labelledby="login-title">
            <div class="eyebrow">Area internal RIMBUN</div>
            <h1 id="login-title">Halo lagi.</h1>
            <p class="intro">Masuk untuk melanjutkan pekerjaanmu. Halaman ini khusus untuk admin dan staff RIMBUN.</p>

            @if (session('status'))
                <div class="alert" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Alamat Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="nama@domain.com"
                        autocomplete="username"
                        required
                        autofocus
                        aria-describedby="email-error"
                    >
                    @error('email')
                        <span class="field-error" id="email-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <input
                            class="password-input"
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan kata sandi Anda"
                            autocomplete="current-password"
                            required
                            aria-describedby="password-error"
                        >
                        <button class="toggle-password" type="button" id="togglePassword" aria-controls="password" aria-pressed="false">
                            Tampilkan
                        </button>
                    </div>
                    @error('password')
                        <span class="field-error" id="password-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-options">
                    <div class="remember">
                        <input id="remember" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="text-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>

                <button class="submit-btn" type="submit">Masuk <span aria-hidden="true">→</span></button>
            </form>
        </section>

        <footer class="footer">
            <span>&copy; {{ date('Y') }} RIMBUN.</span>
            <span>Halaman khusus admin &amp; staff</span>
        </footer>
    </main>
</div>

<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const visible = input.type === 'password';

        input.type = visible ? 'text' : 'password';
        this.textContent = visible ? 'Sembunyikan' : 'Tampilkan';
        this.setAttribute('aria-pressed', String(visible));
    });
</script>
</body>
</html>
