<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | Dispora Sinjai</title>
    <meta name="theme-color" content="#101F3C">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700;900&family=Source+Code+Pro:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #F4F6F9;
            color: #172033;
            font-family: 'Lato', system-ui, -apple-system, sans-serif;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        :focus-visible {
            outline: 2px solid #101F3C;
            outline-offset: 2px;
        }
        header {
            background: #FFFFFF;
            border-bottom: 1px solid #CBD5E1;
        }
        .header-inner {
            max-width: 80rem;
            margin: 0 auto;
            padding-inline: max(1rem, env(safe-area-inset-left)) max(1rem, env(safe-area-inset-right));
            height: 64px;
            display: flex;
            align-items: center;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            border-radius: 4px;
            text-decoration: none;
            min-width: 0;
        }
        .brand-logo {
            width: 36px;
            height: 36px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
            min-width: 0;
        }
        .brand-name,
        .brand-sub {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .brand-name {
            font-family: 'Crimson Pro', Georgia, serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #101F3C;
        }
        .brand-sub {
            font-family: 'Source Code Pro', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #475569;
        }
        .hero {
            background: #101F3C;
            color: #FFFFFF;
            border-bottom: 4px solid #F05A28;
        }
        .hero-inner {
            max-width: 80rem;
            margin: 0 auto;
            padding-block: 2rem;
            padding-inline: max(1rem, env(safe-area-inset-left)) max(1rem, env(safe-area-inset-right));
        }
        .breadcrumb {
            margin: 0 0 0.75rem;
            font-family: 'Source Code Pro', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #B8C7E0;
        }
        .breadcrumb a {
            display: inline-block;
            padding-block: 0.25rem;
            color: #B8C7E0;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .breadcrumb a:hover { color: #FFFFFF; }
        .breadcrumb :focus-visible { outline-color: #FFFFFF; }
        .hero h1 {
            margin: 0;
            font-family: 'Crimson Pro', Georgia, serif;
            font-size: clamp(1.875rem, 4.5vw, 3rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: #FFFFFF;
            overflow-wrap: anywhere;
        }
        main {
            flex: 1;
            width: 100%;
            max-width: 80rem;
            margin: 0 auto;
            padding-block: 2.5rem 4rem;
            padding-inline: max(1rem, env(safe-area-inset-left)) max(1rem, env(safe-area-inset-right));
        }
        .desc {
            max-width: 36rem;
            margin: 0 0 1.5rem;
            font-size: 1rem;
            line-height: 1.6;
            color: #475569;
            overflow-wrap: anywhere;
        }
        .actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0.625rem 1.25rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 150ms ease-out, border-color 150ms ease-out;
        }
        .btn-primary {
            background: #101F3C;
            color: #FFFFFF;
            border: 1px solid #101F3C;
        }
        .btn-primary:hover { background: #1C3158; }
        .btn-secondary {
            background: #FFFFFF;
            color: #101F3C;
            border: 1px solid #CBD5E1;
        }
        .btn-secondary:hover { background: #E2E7EE; border-color: #101F3C; }
        footer {
            background: #101F3C;
            color: #B8C7E0;
            border-top: 4px solid #F05A28;
            padding-block: 1.5rem max(1.5rem, env(safe-area-inset-bottom));
        }
        .footer-inner {
            max-width: 80rem;
            margin: 0 auto;
            padding-inline: max(1rem, env(safe-area-inset-left)) max(1rem, env(safe-area-inset-right));
            font-size: 0.8125rem;
        }
        @media (min-width: 640px) {
            .header-inner {
                padding-inline: max(2rem, env(safe-area-inset-left)) max(2rem, env(safe-area-inset-right));
                height: 72px;
            }
            .brand { gap: 0.75rem; }
            .brand-logo { width: 40px; height: 40px; }
            .brand-name { font-size: 1.125rem; }
            .hero-inner {
                padding-block: 3rem;
                padding-inline: max(2rem, env(safe-area-inset-left)) max(2rem, env(safe-area-inset-right));
            }
            main {
                padding-block: 4rem;
                padding-inline: max(2rem, env(safe-area-inset-left)) max(2rem, env(safe-area-inset-right));
            }
            .actions { flex-direction: row; flex-wrap: wrap; }
            .footer-inner {
                padding-inline: max(2rem, env(safe-area-inset-left)) max(2rem, env(safe-area-inset-right));
            }
        }
        @media (min-width: 1024px) {
            .header-inner,
            .hero-inner,
            main,
            .footer-inner {
                padding-inline: max(3rem, env(safe-area-inset-left)) max(3rem, env(safe-area-inset-right));
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .btn { transition: none; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="" width="40" height="40" class="brand-logo">
                <span class="brand-text">
                    <span class="brand-name">DISPORA SINJAI</span>
                    <span class="brand-sub">Pemuda &amp; Olahraga</span>
                </span>
            </a>
        </div>
    </header>

    <section class="hero" aria-labelledby="error-title">
        <div class="hero-inner">
            <p class="breadcrumb"><a href="{{ url('/') }}">Beranda</a> / {{ $code }}</p>
            <h1 id="error-title">{{ $title }}</h1>
        </div>
    </section>

    <main id="main-content">
        <p class="desc">{{ $message }}</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
            @isset($secondaryUrl, $secondaryLabel)
                <a href="{{ $secondaryUrl }}" class="btn btn-secondary">{{ $secondaryLabel }}</a>
            @endisset
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            &copy; {{ date('Y') }} Dinas Pemuda dan Olahraga Kabupaten Sinjai.
        </div>
    </footer>
</body>
</html>
