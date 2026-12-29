@props([
    'title' => 'Portal Resmi Dispora Kabupaten Sinjai',
    'description' => 'Portal layanan dan data publik kepemudaan, keolahragaan, prestasi atlet, serta sarana prasarana olahraga Dinas Pemuda dan Olahraga Kabupaten Sinjai.',
    'apiStatus' => true,
    'apiError' => null,
    'ogImage' => null,
])

@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Cabor', 'route' => 'sports.index'],
        ['label' => 'Atlet', 'route' => 'athletes.index'],
        ['label' => 'Prestasi', 'route' => 'achievements.index'],
        ['label' => 'Kepemudaan', 'route' => 'youth.index'],
        ['label' => 'Pembinaan & TC', 'route' => 'coaching.index'],
        ['label' => 'Sarana & PAD', 'route' => 'facilities.index'],
    ];

    $pageTitle = $title === 'Portal Resmi Dispora Kabupaten Sinjai'
        ? $title
        : "{$title} — Dispora Kabupaten Sinjai";

    $canonicalUrl = url()->current();
    $socialImage = $ogImage ?? asset('images/hero-atletik.jpg');
    $favicon = 'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" rx="4" fill="#101F3C"/><path d="M8 29L17 12L23 22L27 16L32 29H8Z" fill="#1D7659"/><circle cx="29" cy="11" r="2.5" fill="#E7AE3E"/><path d="M8 32H32" stroke="#F05A28" stroke-width="2.5"/></svg>');

    $apiErrorMessage = match ($apiError) {
        'missing_key' => 'Kunci API SI-MOMPO belum dikonfigurasi pada server. Data langsung sementara belum dapat dimuat.',
        'unauthorized' => 'Kunci API SI-MOMPO ditolak oleh server sumber. Hubungi pengelola untuk memverifikasi kredensial.',
        'rate_limited' => 'Permintaan ke API SI-MOMPO mencapai batas sementara. Silakan muat ulang beberapa saat lagi.',
        default => 'Sebagian data langsung dari SI-MOMPO sedang tidak terjangkau. Silakan coba kembali beberapa saat lagi.',
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#101F3C">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/svg+xml" href="{{ $favicon }}">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:site_name" content="Dispora Kabupaten Sinjai">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $socialImage }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700;900&family=Source+Code+Pro:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward,badge,bar_chart,chevron_left,chevron_right,close,emoji_events,groups,info,inventory_2,location_on,menu,open_in_new,payments,person_search,search_off,stadium&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-navy focus:text-white focus:rounded focus:font-bold">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 bg-white border-b border-outline">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 h-18 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded shrink-0">
                <svg width="38" height="38" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="shrink-0">
                    <rect width="40" height="40" rx="4" fill="#101F3C"></rect>
                    <path d="M8 29L17 12L23 22L27 16L32 29H8Z" fill="#1D7659"></path>
                    <circle cx="29" cy="11" r="2.5" fill="#E7AE3E"></circle>
                    <path d="M8 32H32" stroke="#F05A28" stroke-width="2.5"></path>
                </svg>
                <div class="flex flex-col leading-tight">
                    <span class="font-headline text-lg font-bold tracking-tight text-navy">DISPORA SINJAI</span>
                    <span class="font-label text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Pemuda &amp; Olahraga</span>
                </div>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-6">
                @foreach($navItems as $item)
                    @php
                        $active = request()->routeIs($item['route']);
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

            <div class="flex items-center gap-3">
                <x-button
                    href="https://simompo.sinjaikab.go.id"
                    target="_blank"
                    rel="noopener noreferrer"
                    variant="accent"
                    class="hidden sm:inline-flex"
                >
                    <span>Akses SI-MOMPO</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                </x-button>

                <button
                    id="mobile-menu-toggle"
                    type="button"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mobile-menu-drawer"
                    class="xl:hidden inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors cursor-pointer"
                >
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">menu</span>
                </button>
            </div>
        </div>
    </header>

    <div id="mobile-menu-drawer" class="hidden fixed inset-0 z-50 xl:hidden" role="dialog" aria-modal="true" aria-label="Menu Navigasi">
        <div id="mobile-menu-backdrop" class="fixed inset-0 bg-navy/60"></div>
        <div class="fixed top-0 right-0 bottom-0 w-full max-w-xs bg-white border-l border-outline flex flex-col">
            <div class="flex items-center justify-between px-5 h-18 border-b border-outline">
                <span class="font-headline text-lg font-bold text-navy">Navigasi Portal</span>
                <button
                    id="mobile-menu-close"
                    type="button"
                    aria-label="Tutup menu navigasi"
                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline text-navy hover:bg-surface-mid transition-colors cursor-pointer"
                >
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">close</span>
                </button>
            </div>
            <nav aria-label="Navigasi Seluler" class="flex-1 overflow-y-auto p-5 flex flex-col gap-1">
                @foreach($navItems as $item)
                    @php
                        $active = request()->routeIs($item['route']);
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($active) aria-current="page" @endif
                        class="flex items-center min-h-11 px-3 rounded font-body text-sm font-bold transition-colors {{ $active ? 'bg-surface-mid text-navy border-l-4 border-accent' : 'text-ink-muted hover:bg-surface-low hover:text-navy' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="p-5 border-t border-outline">
                <x-button
                    href="https://simompo.sinjaikab.go.id"
                    target="_blank"
                    rel="noopener noreferrer"
                    variant="accent"
                    class="w-full"
                >
                    <span>Akses SI-MOMPO</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                </x-button>
            </div>
        </div>
    </div>

    @if(! $apiStatus)
        <div role="status" class="bg-gold-soft border-b border-gold/50">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-3 flex items-start gap-3">
                <span class="material-symbols-outlined text-gold-ink text-xl shrink-0 mt-0.5" aria-hidden="true">info</span>
                <p class="font-body text-sm text-gold-ink">{{ $apiErrorMessage }}</p>
            </div>
        </div>
    @endif

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-navy text-surface border-t-4 border-accent mt-16">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-5 flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="shrink-0">
                            <rect width="40" height="40" rx="4" fill="#1C3158"></rect>
                            <path d="M8 29L17 12L23 22L27 16L32 29H8Z" fill="#1D7659"></path>
                            <circle cx="29" cy="11" r="2.5" fill="#E7AE3E"></circle>
                            <path d="M8 32H32" stroke="#F05A28" stroke-width="2.5"></path>
                        </svg>
                        <div>
                            <p class="font-headline text-xl font-bold text-white leading-tight">Dinas Pemuda dan Olahraga</p>
                            <p class="font-label text-xs uppercase tracking-wider text-navy-muted">Kabupaten Sinjai</p>
                        </div>
                    </div>
                    <p class="font-body text-sm text-navy-muted max-w-md text-pretty">
                        Portal publik informasi kepemudaan, pembinaan cabang olahraga, rekam jejak prestasi atlet, serta pengelolaan sarana olahraga daerah terintegrasi SI-MOMPO.
                    </p>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <h2 class="font-label text-xs font-semibold uppercase tracking-wider text-gold">Direktori Publik</h2>
                    <ul class="flex flex-col gap-2 font-body text-sm text-navy-muted">
                        @foreach($navItems as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="hover:text-white transition-colors">{{ $item['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-3">
                    <h2 class="font-label text-xs font-semibold uppercase tracking-wider text-gold">Layanan &amp; Lokasi</h2>
                    <address class="not-italic font-body text-sm text-navy-muted flex flex-col gap-2">
                        <p>Kawasan Stadion H. Andi Bintang, Jl. Stadion Mini, Kecamatan Sinjai Utara, Kabupaten Sinjai, Sulawesi Selatan.</p>
                        <p class="pt-1">
                            <a href="https://simompo.sinjaikab.go.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-bold text-accent hover:text-white transition-colors">
                                <span>Portal SI-MOMPO (PORABASE)</span>
                                <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                            </a>
                        </p>
                    </address>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-navy-muted">
                <p>&copy; {{ now()->year }} Dinas Pemuda dan Olahraga Kabupaten Sinjai.</p>
                <p class="font-label uppercase tracking-wide">Data Publik Bersumber dari API SI-MOMPO</p>
            </div>
        </div>
    </footer>
</body>
</html>
