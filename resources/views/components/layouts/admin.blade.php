@props([
    'title' => 'Panel Admin',
])

@php
    $pageTitle = "{$title} — Admin Dispora Sinjai";
    $logoUrl = asset('images/logo.png');
    $navItems = [
        ['label' => 'Berita', 'route' => 'admin.posts.index', 'match' => 'admin.posts.*'],
        ['label' => 'Halaman', 'route' => 'admin.pages.index', 'match' => 'admin.pages.*'],
    ];

    if (auth()->user()?->isSuperAdmin()) {
        $navItems[] = ['label' => 'Akun', 'route' => 'admin.users.index', 'match' => 'admin.users.*'];
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $pageTitle }}</title>
    <meta name="theme-color" content="#101F3C">
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700;900&family=Source+Code+Pro:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=add,arrow_back,article,check_circle,delete,description,edit,error,login,logout,open_in_new,search_off&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-navy focus:text-white focus:rounded focus:font-bold">
        Lewati ke konten utama
    </a>

    @auth
        <header class="sticky top-0 z-40 bg-navy text-white border-b-4 border-accent">
            <div class="max-w-7xl mx-auto px-3 sm:px-8 lg:px-12 h-18 flex items-center justify-between gap-2 sm:gap-4">
                <div class="flex items-center gap-3 sm:gap-6 min-w-0">
                    <a href="{{ route('admin.posts.index') }}" class="flex items-center gap-3 shrink-0 rounded">
                        <div class="w-9 h-9 rounded bg-white p-1 flex items-center justify-center shrink-0">
                            <img
                                src="{{ $logoUrl }}"
                                alt="Lambang Pemerintah Kabupaten Sinjai"
                                width="28"
                                height="28"
                                class="w-7 h-7 object-contain"
                            >
                        </div>
                        <div class="hidden sm:flex flex-col leading-tight">
                            <span class="font-headline text-base font-bold tracking-tight text-white">ADMIN DISPORA</span>
                            <span class="font-label text-[11px] uppercase tracking-wider text-navy-muted">Kelola Konten</span>
                        </div>
                    </a>

                    <nav aria-label="Navigasi Admin" class="flex items-center gap-2 sm:gap-4">
                        @foreach($navItems as $item)
                            @php
                                $active = request()->routeIs($item['match']);
                            @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                @if($active) aria-current="page" @endif
                                class="inline-flex items-center min-h-11 px-2 border-b-2 font-body text-sm font-bold transition-colors whitespace-nowrap {{ $active ? 'text-white border-accent' : 'text-navy-muted border-transparent hover:text-white' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hidden md:inline-flex items-center gap-1.5 min-h-11 px-3 rounded border border-white/25 text-xs font-bold text-white hover:bg-white/10 transition-colors"
                    >
                        <span>Lihat Portal</span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                    </a>

                    <span class="hidden lg:inline-flex items-center gap-2 font-body text-xs text-navy-muted">
                        <span class="truncate max-w-36">{{ auth()->user()->name }}</span>
                        <span class="px-1.5 py-0.5 rounded-sm bg-white/10 text-white font-label text-[11px] uppercase tracking-wide">
                            {{ auth()->user()->roleLabel() }}
                        </span>
                    </span>

                    <form method="POST" action="{{ route('admin.logout') }}" data-prevent-double-submit>
                        @csrf
                        <button
                            type="submit"
                            aria-label="Keluar dari panel admin"
                            class="inline-flex items-center justify-center gap-1.5 min-h-11 min-w-11 px-2.5 sm:px-3 rounded border border-white/25 bg-transparent text-white text-xs font-bold hover:bg-white/10 transition-colors cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline" data-submit-label>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    <main id="main-content" class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pt-6">
                <div role="status" class="flex items-start gap-3 px-4 py-3 rounded border border-sinjai-green/25 bg-sinjai-green-soft text-sinjai-green-ink">
                    <span class="material-symbols-outlined text-xl shrink-0" aria-hidden="true">check_circle</span>
                    <p class="font-body text-sm font-bold">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pt-6">
                <div role="alert" class="flex items-start gap-3 px-4 py-3 rounded border border-danger/25 bg-danger-soft text-danger-ink">
                    <span class="material-symbols-outlined text-xl shrink-0" aria-hidden="true">error</span>
                    <p class="font-body text-sm font-bold">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-outline bg-white mt-12">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-4 pb-[max(1rem,env(safe-area-inset-bottom))] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-ink-muted">
            <p>&copy; {{ now()->year }} Dispora Kabupaten Sinjai — Panel Pengelola Konten</p>
            <a href="{{ route('home') }}" class="font-bold text-navy hover:text-accent-dark transition-colors">Kembali ke Portal Publik</a>
        </div>
    </footer>
</body>
</html>
