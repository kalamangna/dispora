@props([
    'title' => 'Dinas Pemuda dan Olahraga | Kabupaten Sinjai',
    'description' => 'Portal layanan dan data publik kepemudaan, keolahragaan, prestasi atlet, serta sarana prasarana olahraga Dinas Pemuda dan Olahraga Kabupaten Sinjai.',
    'apiStatus' => true,
    'apiError' => null,
    'ogImage' => null,
    'ogType' => 'website',
    'ogImageAlt' => null,
    'publishedAt' => null,
    'updatedAt' => null,
    'jsonLd' => null,
])

@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'match' => 'home'],
        ['label' => 'Cabor', 'route' => 'sports.index', 'match' => 'sports.*'],
        ['label' => 'Atlet', 'route' => 'athletes.index', 'match' => 'athletes.*'],
        ['label' => 'Prestasi', 'route' => 'achievements.index', 'match' => 'achievements.*'],
        ['label' => 'Kepemudaan', 'route' => 'youth.index', 'match' => 'youth.*'],
        ['label' => 'Pembinaan', 'route' => 'coaching.index', 'match' => 'coaching.*'],
        ['label' => 'Sarana', 'route' => 'facilities.index', 'match' => 'facilities.*'],
        ['label' => 'Berita', 'route' => 'posts.index', 'match' => 'posts.*'],
        ['label' => 'Profil', 'route' => 'pages.profile', 'match' => 'pages.profile'],
        ['label' => 'Dokumen', 'route' => 'pages.documents', 'match' => 'pages.documents'],
    ];

    $pageTitle = $title === 'Dinas Pemuda dan Olahraga | Kabupaten Sinjai'
        ? $title
        : "{$title} | Dispora Sinjai";

    $currentPageNum = max(1, (int) request()->query('page', 1));
    $canonicalUrl = $currentPageNum > 1
        ? url()->current().'?page='.$currentPageNum
        : url()->current();
    $isDefaultOgImage = empty($ogImage);
    $socialImage = match (true) {
        $isDefaultOgImage => asset('images/meta.png'),
        str_starts_with($ogImage, 'http://') || str_starts_with($ogImage, 'https://') => $ogImage,
        default => url($ogImage),
    };
    $socialImageAlt = $ogImageAlt ?? ($isDefaultOgImage
        ? 'Lambang Pemerintah Kabupaten Sinjai — Dinas Pemuda dan Olahraga'
        : $title);
    $logoUrl = asset('images/logo.png');

    $apiErrorMessage = match ($apiError) {
        'missing_key' => 'Data statistik dan direktori langsung belum tersedia sementara. Berita, profil, dan dokumen tetap dapat diakses.',
        'unauthorized' => 'Sebagian data langsung sedang tidak dapat diakses. Muat ulang halaman beberapa saat lagi; berita, profil, dan dokumen tetap dapat diakses.',
        'rate_limited' => 'Layanan data sedang ramai diakses. Tunggu beberapa saat lalu muat ulang halaman.',
        default => 'Sebagian data langsung sedang tidak tersedia. Muat ulang halaman beberapa saat lagi; berita, profil, dan dokumen tetap dapat diakses.',
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#101F3C">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $socialImage }}">
    @if($isDefaultOgImage)
        <meta property="og:image:width" content="1640">
        <meta property="og:image:height" content="924">
    @endif
    <meta property="og:image:alt" content="{{ $socialImageAlt }}">
    <meta property="og:site_name" content="Dispora Kabupaten Sinjai">
    @if($ogType === 'article' && $publishedAt)
        <meta property="article:published_time" content="{{ $publishedAt->toIso8601String() }}">
    @endif
    @if($ogType === 'article' && $updatedAt)
        <meta property="article:modified_time" content="{{ $updatedAt->toIso8601String() }}">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <meta name="twitter:image:alt" content="{{ $socialImageAlt }}">

    @if(is_array($jsonLd))
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700;900&family=Source+Code+Pro:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward,article,badge,bar_chart,chevron_left,chevron_right,close,emoji_events,groups,info,inventory_2,location_on,menu,open_in_new,payments,person_search,search_off,stadium&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-navy focus:text-white focus:rounded focus:font-bold">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 bg-white border-b border-outline pl-[env(safe-area-inset-left)] pr-[env(safe-area-inset-right)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 2xl:px-12 h-16 sm:h-18 flex items-center justify-between gap-3 sm:gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 rounded min-w-0 shrink">
                <img
                    src="{{ $logoUrl }}"
                    alt="Lambang Pemerintah Kabupaten Sinjai"
                    width="40"
                    height="40"
                    class="w-9 h-9 sm:w-10 sm:h-10 object-contain shrink-0"
                >
                <div class="flex flex-col leading-tight min-w-0">
                    <span class="font-headline text-base sm:text-lg font-bold tracking-tight text-navy truncate">DISPORA SINJAI</span>
                    <span class="font-label text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-ink-muted truncate">Pemuda &amp; Olahraga</span>
                </div>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-4 2xl:gap-5">
                @foreach($navItems as $item)
                    @php
                        $active = request()->routeIs($item['match']);
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($active) aria-current="page" @endif
                        class="font-body text-sm font-bold pb-1 border-b-2 transition-colors duration-150 whitespace-nowrap {{ $active ? 'text-navy border-accent' : 'text-ink-muted border-transparent hover:text-navy hover:border-outline-strong' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <button
                id="mobile-menu-toggle"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu-drawer"
                class="xl:hidden shrink-0 inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors cursor-pointer"
            >
                <span class="material-symbols-outlined text-2xl" aria-hidden="true">menu</span>
            </button>
        </div>
    </header>

    <div id="mobile-menu-drawer" class="hidden fixed inset-0 z-50 xl:hidden" role="dialog" aria-modal="true" aria-labelledby="mobile-menu-title">
        <div id="mobile-menu-backdrop" class="fixed inset-0 bg-navy/60"></div>
        <div class="fixed top-0 right-0 bottom-0 w-full max-w-xs bg-white border-l border-outline flex flex-col pt-[env(safe-area-inset-top)] pr-[env(safe-area-inset-right)]">
            <div class="flex items-center justify-between px-4 sm:px-5 h-16 sm:h-18 border-b border-outline shrink-0">
                <h2 id="mobile-menu-title" class="font-headline text-lg font-bold text-navy">Menu Navigasi</h2>
                <button
                    id="mobile-menu-close"
                    type="button"
                    aria-label="Tutup menu navigasi"
                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline text-navy hover:bg-surface-mid transition-colors cursor-pointer"
                >
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">close</span>
                </button>
            </div>
            <nav aria-label="Navigasi Seluler" class="flex-1 overflow-y-auto overscroll-y-contain p-4 sm:p-5 pb-[max(1.25rem,env(safe-area-inset-bottom))] flex flex-col gap-1">
                @foreach($navItems as $item)
                    @php
                        $active = request()->routeIs($item['match']);
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($active) aria-current="page" @endif
                        class="flex items-center gap-2.5 min-h-11 px-3 rounded font-body text-sm font-bold transition-colors {{ $active ? 'bg-surface-mid text-navy' : 'text-ink-muted hover:bg-surface-low hover:text-navy' }}"
                    >
                        @if($active)
                            <span class="w-1 h-5 rounded-sm bg-accent shrink-0" aria-hidden="true"></span>
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    @if(! $apiStatus)
        <div role="status" class="bg-gold-soft border-b border-gold/50 pl-[env(safe-area-inset-left)] pr-[env(safe-area-inset-right)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-3 flex items-start gap-3">
                <span class="material-symbols-outlined text-gold-ink text-xl shrink-0 mt-0.5" aria-hidden="true">info</span>
                <p class="font-body text-sm text-gold-ink">{{ $apiErrorMessage }}</p>
            </div>
        </div>
    @endif

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-navy text-surface border-t-4 border-accent mt-10 sm:mt-16 pl-[env(safe-area-inset-left)] pr-[env(safe-area-inset-right)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-12 lg:py-16 pb-[max(2.5rem,env(safe-area-inset-bottom))] sm:pb-[max(3rem,env(safe-area-inset-bottom))]">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 sm:gap-10">
                <div class="md:col-span-2 lg:col-span-5 flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded bg-white p-1 flex items-center justify-center shrink-0">
                            <img
                                src="{{ $logoUrl }}"
                                alt=""
                                width="36"
                                height="36"
                                class="w-8 h-8 sm:w-9 sm:h-9 object-contain"
                                loading="lazy"
                            >
                        </div>
                        <div class="min-w-0">
                            <p class="font-headline text-lg sm:text-xl font-bold text-white leading-tight">Dinas Pemuda dan Olahraga</p>
                            <p class="font-label text-xs uppercase tracking-wider text-navy-muted">Kabupaten Sinjai</p>
                        </div>
                    </div>
                    <p class="font-body text-sm text-navy-muted max-w-md text-pretty">
                        Informasi publik kepemudaan, cabang olahraga, prestasi atlet, dan sarana olahraga Kabupaten Sinjai.
                    </p>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <h2 class="font-label text-xs font-semibold uppercase tracking-wider text-gold">Direktori Publik</h2>
                    <ul class="grid grid-cols-2 gap-x-3 sm:gap-x-4 gap-y-0.5 lg:gap-y-2 font-body text-sm text-navy-muted">
                        @foreach($navItems as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="inline-flex items-center min-h-11 lg:min-h-0 hover:text-white transition-colors">{{ $item['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-3">
                    <h2 class="font-label text-xs font-semibold uppercase tracking-wider text-gold">Alamat Kantor</h2>
                    <address class="not-italic font-body text-sm text-navy-muted flex flex-col gap-2">
                        <p>Kawasan Stadion H. Andi Bintang, Jl. Stadion Mini, Kecamatan Sinjai Utara, Kabupaten Sinjai, Sulawesi Selatan.</p>
                    </address>
                </div>
            </div>

            <div class="mt-8 sm:mt-10 pt-5 sm:pt-6 border-t border-white/15 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-3 text-xs text-navy-muted">
                <p>&copy; {{ now()->year }} Dinas Pemuda dan Olahraga Kabupaten Sinjai.</p>
                <p class="font-label uppercase tracking-wide">Pemerintah Kabupaten Sinjai</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/gh/kalamangna/a11y-sinjaikab@main/dist/widget.min.js" defer></script>
</body>
</html>
