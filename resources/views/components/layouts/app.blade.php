@props([
    'title' => 'Dinas Pemuda dan Olahraga | Kabupaten Sinjai',
    'description' => 'Portal data publik cabang olahraga, prestasi atlet, sarana olahraga, kepemudaan, dan layanan PPID Dinas Pemuda dan Olahraga Kabupaten Sinjai.',
    'apiStatus' => true,
    'apiError' => null,
    'ogImage' => null,
    'ogType' => 'website',
    'ogImageAlt' => null,
    'publishedAt' => null,
    'updatedAt' => null,
    'jsonLd' => null,
    'robots' => null,
])

@php
    $sportNavItems = [
        ['label' => 'Cabang Olahraga', 'route' => 'sports.index', 'match' => 'sports.*'],
        ['label' => 'Direktori Atlet', 'route' => 'athletes.index', 'match' => 'athletes.*'],
        ['label' => 'Prestasi Olahraga', 'route' => 'achievements.index', 'match' => 'achievements.*'],
        ['label' => 'Pembinaan & TC', 'route' => 'coaching.index', 'match' => 'coaching.*'],
    ];

    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'match' => 'home'],
        ['label' => 'Cabang Olahraga', 'route' => 'sports.index', 'match' => 'sports.*'],
        ['label' => 'Direktori Atlet', 'route' => 'athletes.index', 'match' => 'athletes.*'],
        ['label' => 'Prestasi Olahraga', 'route' => 'achievements.index', 'match' => 'achievements.*'],
        ['label' => 'Pembinaan & TC', 'route' => 'coaching.index', 'match' => 'coaching.*'],
        ['label' => 'Kepemudaan', 'route' => 'youth.index', 'match' => 'youth.*'],
        ['label' => 'Sarana', 'route' => 'facilities.index', 'match' => 'facilities.*'],
        ['label' => 'Berita', 'route' => 'posts.index', 'match' => 'posts.*'],
        ['label' => 'Profil', 'route' => 'pages.profile', 'match' => 'pages.profile'],
        ['label' => 'PPID', 'route' => 'ppid.index', 'match' => 'ppid.*'],
    ];

    $primaryNavItems = [
        ['label' => 'Beranda', 'route' => 'home', 'match' => 'home'],
        ['label' => 'Olahraga', 'children' => $sportNavItems],
        ['label' => 'Kepemudaan', 'route' => 'youth.index', 'match' => 'youth.*'],
        ['label' => 'Sarana', 'route' => 'facilities.index', 'match' => 'facilities.*'],
        ['label' => 'Berita', 'route' => 'posts.index', 'match' => 'posts.*'],
        ['label' => 'Profil', 'route' => 'pages.profile', 'match' => 'pages.profile'],
        ['label' => 'PPID', 'route' => 'ppid.index', 'match' => 'ppid.*'],
    ];

    $sportsActive = request()->routeIs('sports.*', 'athletes.*', 'achievements.*', 'coaching.*');

    $pageTitle = $title === 'Dinas Pemuda dan Olahraga | Kabupaten Sinjai'
        ? $title
        : "{$title} | Dispora Sinjai";

    $currentPageNum = max(1, (int) request()->query('page', 1));
    $hasFilterQuery = collect(request()->query())
        ->except('page')
        ->filter(fn ($value) => is_string($value) ? trim($value) !== '' : ! empty($value))
        ->isNotEmpty();
    $canonicalUrl = (! $hasFilterQuery && $currentPageNum > 1)
        ? url()->current().'?page='.$currentPageNum
        : url()->current();
    $isDefaultOgImage = empty($ogImage);
    $defaultMetaPath = public_path('images/meta.png');
    $defaultMetaVersion = is_file($defaultMetaPath) ? '?v='.filemtime($defaultMetaPath) : '';
    $socialImage = match (true) {
        $isDefaultOgImage => asset('images/meta.png').$defaultMetaVersion,
        str_starts_with($ogImage, 'http://') || str_starts_with($ogImage, 'https://') => $ogImage,
        default => url($ogImage),
    };
    $socialImageWidth = null;
    $socialImageHeight = null;
    $socialImageMime = null;
    if ($isDefaultOgImage) {
        $socialImageWidth = 1200;
        $socialImageHeight = 630;
        $socialImageMime = 'image/png';
    } elseif (str_starts_with($ogImage, '/') && ! str_starts_with($ogImage, '//') && ! str_contains($ogImage, '..')) {
        $localImagePath = public_path(ltrim($ogImage, '/'));
        if (is_file($localImagePath)) {
            $imageInfo = @getimagesize($localImagePath);
            if (is_array($imageInfo)) {
                $socialImageWidth = $imageInfo[0] ?? null;
                $socialImageHeight = $imageInfo[1] ?? null;
                $socialImageMime = $imageInfo['mime'] ?? null;
            }
        }
    }
    $socialImageAlt = $ogImageAlt ?? ($isDefaultOgImage
        ? 'Dinas Pemuda dan Olahraga Kabupaten Sinjai, Dr. Mansyur, S.Pd., M.Si. (Kepala Dinas)'
        : $title);
    $logoUrl = asset('images/logo.png');

    $apiErrorMessage = match ($apiError) {
        'missing_key' => 'Data statistik dan direktori sedang tidak tersedia. Anda tetap bisa membuka berita, profil, dan layanan PPID.',
        'unauthorized' => 'Sebagian data langsung gagal dimuat. Muat ulang halaman nanti; berita, profil, dan layanan PPID tetap bisa Anda buka.',
        'rate_limited' => 'Terlalu banyak permintaan data. Tunggu sebentar lalu muat ulang halaman.',
        default => 'Sebagian data langsung sedang tidak tersedia. Anda tetap bisa membuka berita, profil, dan layanan PPID.',
    };

    $settings = $siteSettings ?? [];
    $contactAddress = ($settings['contact_address'] ?? '') !== '' ? $settings['contact_address'] : \App\Models\SiteSetting::DEFAULT_ADDRESS;
    $contactPhone = $settings['contact_phone'] ?? '';
    $contactTelHref = \App\Models\SiteSetting::telHref($contactPhone);
    $contactWhatsapp = $settings['contact_whatsapp'] ?? '';
    $contactWaUrl = \App\Models\SiteSetting::whatsappUrl($contactWhatsapp);
    $contactEmail = $settings['contact_email'] ?? '';
    $contactHours = $settings['contact_hours'] ?? '';
    $contactMapUrl = \App\Models\SiteSetting::safeUrl($settings['contact_map_url'] ?? null);
    $sp4nLaporUrl = \App\Models\SiteSetting::safeUrl(
        ($settings['sp4n_lapor_url'] ?? '') !== '' ? $settings['sp4n_lapor_url'] : \App\Models\SiteSetting::DEFAULT_SP4N_LAPOR_URL
    );
    $skmUrl = \App\Models\SiteSetting::safeUrl($settings['skm_url'] ?? null);
    $hasExtraContact = $contactTelHref !== null || $contactWaUrl !== null || $contactEmail !== '' || $contactHours !== '';

    $socialLinks = [];
    foreach (\App\Models\SiteSetting::SOCIAL_PLATFORMS as $socialKey => $socialLabel) {
        $safeSocialUrl = \App\Models\SiteSetting::safeUrl($settings[$socialKey] ?? null);
        if ($safeSocialUrl !== null) {
            $socialLinks[] = [
                'key' => $socialKey,
                'label' => $socialLabel,
                'url' => $safeSocialUrl,
            ];
        }
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    @if($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif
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
    @if($socialImageMime)
        <meta property="og:image:type" content="{{ $socialImageMime }}">
    @endif
    @if($socialImageWidth && $socialImageHeight)
        <meta property="og:image:width" content="{{ $socialImageWidth }}">
        <meta property="og:image:height" content="{{ $socialImageHeight }}">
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
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward,article,badge,bar_chart,call,chat,check,chevron_left,chevron_right,close,content_copy,download,emoji_events,groups,info,inventory_2,keyboard_arrow_down,location_on,mail,menu,open_in_new,payments,person_search,schedule,search_off,share,stadium&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-navy focus:text-white focus:rounded focus:font-bold">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 bg-white border-b border-outline pl-[env(safe-area-inset-left)] pr-[env(safe-area-inset-right)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 h-16 sm:h-18 flex items-center justify-between gap-3 sm:gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 rounded min-w-0 shrink">
                <img
                    src="{{ $logoUrl }}"
                    alt=""
                    width="40"
                    height="40"
                    class="w-9 h-9 sm:w-10 sm:h-10 object-contain shrink-0"
                >
                <div class="flex flex-col leading-tight min-w-0">
                    <span class="font-headline text-base sm:text-lg font-bold tracking-tight text-navy truncate">DISPORA SINJAI</span>
                    <span class="font-label text-[11px] font-semibold uppercase tracking-wider text-ink-muted truncate">Pemuda &amp; Olahraga</span>
                </div>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-5 xl:gap-6">
                @foreach($primaryNavItems as $item)
                    @if(isset($item['children']))
                        <div class="relative" data-nav-dropdown>
                            <button
                                type="button"
                                aria-expanded="false"
                                aria-controls="nav-olahraga-menu"
                                data-nav-dropdown-trigger
                                class="inline-flex items-center gap-1 min-h-11 border-b-2 font-body text-sm font-bold transition-colors duration-150 whitespace-nowrap cursor-pointer {{ $sportsActive ? 'text-navy border-accent' : 'text-ink-muted border-transparent hover:text-navy hover:border-outline-strong' }}"
                            >
                                <span>{{ $item['label'] }}</span>
                                <span class="material-symbols-outlined text-lg transition-transform duration-150" data-nav-dropdown-icon aria-hidden="true">keyboard_arrow_down</span>
                            </button>
                            <div
                                id="nav-olahraga-menu"
                                data-nav-dropdown-menu
                                class="hidden absolute top-full left-0 mt-1 min-w-52 bg-white border border-outline rounded-md py-1.5 z-50"
                            >
                                @foreach($item['children'] as $child)
                                    @php
                                        $childActive = request()->routeIs($child['match']);
                                    @endphp
                                    <a
                                        href="{{ route($child['route']) }}"
                                        @if($childActive) aria-current="page" @endif
                                        class="flex items-center gap-2 min-h-11 px-4 font-body text-sm font-bold transition-colors whitespace-nowrap {{ $childActive ? 'bg-surface-mid text-navy' : 'text-ink-muted hover:bg-surface-low hover:text-navy' }}"
                                    >
                                        @if($childActive)
                                            <span class="w-1 h-4 rounded-sm bg-accent shrink-0" aria-hidden="true"></span>
                                        @endif
                                        <span>{{ $child['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        @php
                            $active = request()->routeIs($item['match']);
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @if($active) aria-current="page" @endif
                            class="inline-flex items-center min-h-11 border-b-2 font-body text-sm font-bold transition-colors duration-150 whitespace-nowrap {{ $active ? 'text-navy border-accent' : 'text-ink-muted border-transparent hover:text-navy hover:border-outline-strong' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <button
                id="mobile-menu-toggle"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu-drawer"
                class="lg:hidden shrink-0 inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors cursor-pointer"
            >
                <span class="material-symbols-outlined text-2xl" aria-hidden="true">menu</span>
            </button>
        </div>
    </header>

    <div id="mobile-menu-drawer" class="hidden fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-labelledby="mobile-menu-title">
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
                @foreach($primaryNavItems as $item)
                    @if(isset($item['children']))
                        <div class="my-1 pt-2 pb-1 border-y border-outline flex flex-col gap-1">
                            <span class="px-3 font-label text-[11px] font-semibold uppercase tracking-wider text-ink-muted">{{ $item['label'] }}</span>
                            @foreach($item['children'] as $child)
                                @php
                                    $childActive = request()->routeIs($child['match']);
                                @endphp
                                <a
                                    href="{{ route($child['route']) }}"
                                    @if($childActive) aria-current="page" @endif
                                    class="flex items-center gap-2.5 min-h-11 px-3 rounded font-body text-sm font-bold transition-colors {{ $childActive ? 'bg-surface-mid text-navy' : 'text-ink-muted hover:bg-surface-low hover:text-navy' }}"
                                >
                                    @if($childActive)
                                        <span class="w-1 h-5 rounded-sm bg-accent shrink-0" aria-hidden="true"></span>
                                    @endif
                                    <span>{{ $child['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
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
                    @endif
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
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-12 lg:py-16 pb-[max(5rem,env(safe-area-inset-bottom))] lg:pb-[max(4.5rem,env(safe-area-inset-bottom))]">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-8 xl:gap-10">
                <div class="md:col-span-2 lg:col-span-4 xl:col-span-5 flex flex-col gap-4">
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
                        Data publik cabang olahraga, prestasi atlet, sarana olahraga, kepemudaan, dan layanan PPID.
                    </p>
                    @if(count($socialLinks) > 0)
                        <div class="flex flex-wrap items-center gap-2 pt-1" aria-label="Media sosial resmi">
                            @foreach($socialLinks as $social)
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $social['label'] }} Dispora Sinjai (buka di tab baru)"
                                    class="inline-flex items-center justify-center w-11 h-11 rounded border border-white/20 bg-navy-container/60 text-navy-muted hover:text-white hover:border-white/40 hover:bg-white/10 transition-colors"
                                >
                                    @switch($social['key'])
                                        @case('social_instagram')
                                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                                <path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1 .4-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.2-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.4 2.2-.4C8.4 2.2 8.8 2.2 12 2.2zm0 1.8c-3.1 0-3.5 0-4.8.1-1.1.1-1.7.2-2.1.4-.5.2-.9.4-1.2.8-.4.3-.6.7-.8 1.2-.2.4-.3 1-.4 2.1-.1 1.3-.1 1.7-.1 4.8s0 3.5.1 4.8c.1 1.1.2 1.7.4 2.1.2.5.4.9.8 1.2.3.4.7.6 1.2.8.4.2 1 .3 2.1.4 1.3.1 1.7.1 4.8.1s3.5 0 4.8-.1c1.1-.1 1.7-.2 2.1-.4.5-.2.9-.4 1.2-.8.4-.3.6-.7.8-1.2.2-.4.3-1 .4-2.1.1-1.3.1-1.7.1-4.8s0-3.5-.1-4.8c-.1-1.1-.2-1.7-.4-2.1-.2-.5-.4-.9-.8-1.2-.3-.4-.7-.6-1.2-.8-.4-.2-1-.3-2.1-.4-1.3-.1-1.7-.1-4.8-.1zm0 3.1a4.9 4.9 0 1 1 0 9.8 4.9 4.9 0 0 1 0-9.8zm0 8a3.1 3.1 0 1 0 0-6.2 3.1 3.1 0 0 0 0 6.2zm6.3-8.2a1.15 1.15 0 1 1-2.3 0 1.15 1.15 0 0 1 2.3 0z"></path>
                                            </svg>
                                            @break
                                        @case('social_facebook')
                                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                                <path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.6V3.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V10H7.5v3h2.8v8h3.2z"></path>
                                            </svg>
                                            @break
                                        @case('social_youtube')
                                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                                <path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3L10 15z"></path>
                                            </svg>
                                            @break
                                        @case('social_tiktok')
                                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                                <path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-1.8-2.5V9.7a5.7 5.7 0 1 0 4.9 5.6V8.9a7.3 7.3 0 0 0 4.3 1.4V7.2a4.3 4.3 0 0 1-3.2-1.4z"></path>
                                            </svg>
                                            @break
                                        @default
                                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                                <path d="M18.2 3h3.3l-7.2 8.2L22.8 21h-6.6l-5.2-6.8L5.1 21H1.8l7.7-8.8L1.3 3h6.8l4.7 6.2L18.2 3zm-1.2 16h1.8L7.1 4.9H5.2L17 19z"></path>
                                            </svg>
                                    @endswitch
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-4 xl:col-span-3 flex flex-col gap-3">
                    <h2 class="font-label text-xs font-semibold uppercase tracking-wider text-gold">Direktori Publik</h2>
                    <nav aria-label="Navigasi Footer">
                        <ul class="grid grid-cols-2 gap-x-3 sm:gap-x-4 gap-y-0 font-body text-sm text-navy-muted">
                            @foreach($navItems as $item)
                                @php
                                    $footerActive = request()->routeIs($item['match']);
                                @endphp
                                <li class="flex min-w-0">
                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if($footerActive) aria-current="page" @endif
                                        class="inline-flex items-center min-h-10 lg:min-h-0 py-1.5 lg:py-1 min-w-0 break-words transition-colors {{ $footerActive ? 'text-white font-bold' : 'hover:text-white' }}"
                                    >{{ $item['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-3">
                    <h2 class="font-label text-xs font-semibold uppercase tracking-wider text-gold">{{ $hasExtraContact ? 'Kontak & Alamat' : 'Alamat Kantor' }}</h2>
                    <address class="not-italic font-body text-sm text-navy-muted flex flex-col gap-0.5 lg:gap-2">
                        <p class="mb-1.5 lg:mb-0">{{ $contactAddress }}</p>
                        @if($contactHours !== '')
                            <p class="inline-flex items-start gap-2 mb-1 lg:mb-0">
                                <span class="material-symbols-outlined text-base text-gold shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                                <span class="min-w-0">{{ $contactHours }}</span>
                            </p>
                        @endif
                        @if($contactTelHref !== null)
                            <a href="{{ $contactTelHref }}" class="inline-flex items-center gap-2 min-h-11 lg:min-h-0 py-1 lg:py-0.5 w-fit max-w-full hover:text-white transition-colors tabular-nums">
                                <span class="material-symbols-outlined text-base text-gold shrink-0" aria-hidden="true">call</span>
                                <span class="min-w-0 break-words">{{ $contactPhone }}</span>
                            </a>
                        @endif
                        @if($contactWaUrl !== null)
                            <a href="{{ $contactWaUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Dispora Sinjai {{ $contactWhatsapp }} (buka di tab baru)" class="inline-flex items-start lg:items-center gap-2 min-h-11 lg:min-h-0 py-1 lg:py-0.5 w-fit max-w-full hover:text-white transition-colors tabular-nums">
                                <span class="material-symbols-outlined text-base text-gold shrink-0 mt-0.5 lg:mt-0" aria-hidden="true">chat</span>
                                <span class="min-w-0 break-words">WhatsApp: {{ $contactWhatsapp }}</span>
                                <span class="material-symbols-outlined text-sm opacity-75 shrink-0 mt-1 lg:mt-0" aria-hidden="true">open_in_new</span>
                            </a>
                        @endif
                        @if($contactEmail !== '')
                            <a href="mailto:{{ $contactEmail }}" class="inline-flex items-start lg:items-center gap-2 min-h-11 lg:min-h-0 py-1 lg:py-0.5 w-fit max-w-full hover:text-white transition-colors">
                                <span class="material-symbols-outlined text-base text-gold shrink-0 mt-0.5 lg:mt-0" aria-hidden="true">mail</span>
                                <span class="min-w-0 break-all">{{ $contactEmail }}</span>
                            </a>
                        @endif
                        @if($contactMapUrl !== null)
                            <div class="pt-1">
                                <a href="{{ $contactMapUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka peta kantor Dispora Sinjai di Google Maps (buka di tab baru)" class="inline-flex items-center gap-1 min-h-11 lg:min-h-0 py-1 lg:py-0.5 font-bold text-white/90 hover:text-white underline underline-offset-4 transition-colors">
                                    <span class="material-symbols-outlined text-base shrink-0" aria-hidden="true">location_on</span>
                                    <span>Peta Kantor</span>
                                    <span class="material-symbols-outlined text-sm opacity-75 shrink-0" aria-hidden="true">open_in_new</span>
                                </a>
                            </div>
                        @endif
                    </address>
                    @if($sp4nLaporUrl !== null || $skmUrl !== null)
                        <div class="pt-2 border-t border-white/15 flex flex-wrap items-center gap-x-4 gap-y-1 font-body text-sm text-navy-muted" aria-label="Layanan eksternal">
                            @if($sp4nLaporUrl !== null)
                                <a href="{{ $sp4nLaporUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Pengaduan SP4N-LAPOR! (buka di tab baru)" class="inline-flex items-center gap-1 min-h-11 lg:min-h-0 py-1 lg:py-0.5 whitespace-nowrap font-bold text-white/90 hover:text-white underline underline-offset-4 transition-colors">
                                    <span>SP4N-LAPOR!</span>
                                    <span class="material-symbols-outlined text-sm opacity-75 shrink-0" aria-hidden="true">open_in_new</span>
                                </a>
                            @endif
                            @if($skmUrl !== null)
                                <a href="{{ $skmUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Survei Kepuasan Masyarakat Dispora Sinjai (buka di tab baru)" class="inline-flex items-center gap-1 min-h-11 lg:min-h-0 py-1 lg:py-0.5 whitespace-nowrap font-bold text-white/90 hover:text-white underline underline-offset-4 transition-colors">
                                    <span>Survei Kepuasan (SKM)</span>
                                    <span class="material-symbols-outlined text-sm opacity-75 shrink-0" aria-hidden="true">open_in_new</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-8 sm:mt-10 pt-5 sm:pt-6 border-t border-white/15 flex flex-col items-start gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4 text-xs text-navy-muted">
                <p class="min-w-0">&copy; {{ now()->year }} Dinas Pemuda dan Olahraga Kabupaten Sinjai.</p>
                @auth
                    <a href="{{ route('admin.posts.index') }}" rel="nofollow" class="inline-flex items-center min-h-11 lg:min-h-0 shrink-0 whitespace-nowrap hover:text-white transition-colors">Panel Admin</a>
                @else
                    <a href="{{ route('login') }}" rel="nofollow" class="inline-flex items-center min-h-11 lg:min-h-0 shrink-0 whitespace-nowrap hover:text-white transition-colors">Masuk Admin</a>
                @endauth
            </div>
        </div>
    </footer>

    <script
        src="https://cdn.jsdelivr.net/gh/kalamangna/a11y-sinjaikab@34e27e2fa7a8aee93c9bafe207ffcd534f8af24b/dist/widget.min.js"
        integrity="sha384-ACCkx6TTzTRNJDCzs5r2RUeaZQAthQjpbKYV54sparUqHHG7qaMpE4GUnu1UOFSf"
        crossorigin="anonymous"
        defer
    ></script>
</body>
</html>
