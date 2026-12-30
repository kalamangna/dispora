@props([
    'title' => 'Panel Admin',
])

@php
    $pageTitle = "{$title} | Dispora Sinjai";
    $logoUrl = asset('images/logo.png');
    $navItems = [
        ['label' => 'Berita', 'route' => 'admin.posts.index', 'match' => 'admin.posts.*'],
        ['label' => 'Profil', 'route' => 'admin.profiles.index', 'match' => 'admin.profiles.*'],
        ['label' => 'PPID', 'route' => 'admin.ppid.index', 'match' => 'admin.ppid.*'],
        ['label' => 'Pengaturan', 'route' => 'admin.settings.edit', 'match' => 'admin.settings.*'],
    ];

    if (auth()->user()?->isSuperAdmin()) {
        $navItems[] = ['label' => 'Akun', 'route' => 'admin.users.index', 'match' => 'admin.users.*'];
        $navItems[] = ['label' => 'Audit Log', 'route' => 'admin.audit-logs.index', 'match' => 'admin.audit-logs.*'];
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
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=add,arrow_back,article,check_circle,chevron_left,chevron_right,delete,description,edit,error,login,logout,open_in_new,search_off,visibility,visibility_off&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-navy focus:text-white focus:rounded focus:font-bold">
        Lewati ke konten utama
    </a>

    @auth
        <header class="sticky top-0 z-40 bg-navy text-white border-b-4 border-accent pl-[env(safe-area-inset-left)] pr-[env(safe-area-inset-right)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-6 xl:px-12 h-16 sm:h-18 flex items-center justify-between gap-3 sm:gap-4">
                <div class="flex items-center gap-3 sm:gap-4 xl:gap-6 min-w-0">
                    <a href="{{ route('admin.posts.index') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0 shrink rounded">
                        <div class="w-9 h-9 rounded bg-white p-1 flex items-center justify-center shrink-0">
                            <img
                                src="{{ $logoUrl }}"
                                alt=""
                                width="28"
                                height="28"
                                class="w-7 h-7 object-contain"
                            >
                        </div>
                        <div class="flex flex-col leading-tight min-w-0">
                            <span class="font-headline text-sm sm:text-base font-bold tracking-tight text-white truncate">DISPORA SINJAI</span>
                            <span class="font-label text-[11px] uppercase tracking-wider text-navy-muted truncate">Panel Admin</span>
                        </div>
                    </a>

                    <nav aria-label="Navigasi Admin" class="hidden lg:flex items-center gap-2 xl:gap-4">
                        @foreach($navItems as $item)
                            @php
                                $active = request()->routeIs($item['match']);
                            @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                @if($active) aria-current="page" @endif
                                class="inline-flex items-center min-h-11 px-1.5 xl:px-2 border-b-2 font-body text-sm font-bold transition-colors whitespace-nowrap {{ $active ? 'text-white border-accent' : 'text-navy-muted border-transparent hover:text-white' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Lihat portal publik di tab baru"
                        class="inline-flex md:hidden lg:inline-flex xl:hidden items-center justify-center min-h-11 min-w-11 rounded border border-white/25 text-white hover:bg-white/10 transition-colors"
                    >
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                    </a>

                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hidden md:inline-flex lg:hidden xl:inline-flex items-center gap-1.5 min-h-11 px-3 rounded border border-white/25 text-xs font-bold text-white hover:bg-white/10 transition-colors whitespace-nowrap"
                    >
                        <span>Lihat Portal<span class="sr-only"> (buka di tab baru)</span></span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                    </a>

                    <span class="hidden lg:inline-flex items-center gap-2 font-body text-xs text-navy-muted">
                        <span class="hidden xl:inline truncate max-w-36">{{ auth()->user()->name }}</span>
                        <span class="px-1.5 py-0.5 rounded-sm bg-white/10 text-white font-label text-[11px] uppercase tracking-wide whitespace-nowrap">
                            {{ auth()->user()->roleLabel() }}
                        </span>
                    </span>

                    <form method="POST" action="{{ route('admin.logout') }}" data-prevent-double-submit>
                        @csrf
                        <button
                            type="submit"
                            aria-label="Keluar dari panel admin"
                            data-loading-label="Keluar..."
                            class="inline-flex items-center justify-center gap-1.5 min-h-11 min-w-11 px-2.5 sm:px-3 rounded border border-white/25 bg-transparent text-white text-xs font-bold hover:bg-white/10 transition-colors cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline" data-submit-label>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            <nav aria-label="Navigasi Admin Seluler" class="lg:hidden border-t border-white/15">
                <div class="max-w-7xl mx-auto px-4 sm:px-8 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 sm:gap-4 overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                        @foreach($navItems as $item)
                            @php
                                $active = request()->routeIs($item['match']);
                            @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                @if($active) aria-current="page" @endif
                                class="inline-flex items-center min-h-11 px-2 border-b-2 font-body text-sm font-bold transition-colors whitespace-nowrap shrink-0 {{ $active ? 'text-white border-accent' : 'text-navy-muted border-transparent hover:text-white' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-2 font-body text-xs text-navy-muted shrink-0">
                        <span class="truncate max-w-32">{{ auth()->user()->name }}</span>
                        <span class="px-1.5 py-0.5 rounded-sm bg-white/10 text-white font-label text-[11px] uppercase tracking-wide whitespace-nowrap">
                            {{ auth()->user()->roleLabel() }}
                        </span>
                    </span>
                </div>
            </nav>
        </header>
    @endauth

    <main id="main-content" class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 pt-4 sm:pt-6">
                <div role="status" class="flex items-start gap-3 px-4 py-3 rounded border border-sinjai-green/25 bg-sinjai-green-soft text-sinjai-green-ink">
                    <span class="material-symbols-outlined text-xl shrink-0" aria-hidden="true">check_circle</span>
                    <p class="font-body text-sm font-bold">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 pt-4 sm:pt-6">
                <div role="alert" class="flex items-start gap-3 px-4 py-3 rounded border border-danger/25 bg-danger-soft text-danger-ink">
                    <span class="material-symbols-outlined text-xl shrink-0" aria-hidden="true">error</span>
                    <p class="font-body text-sm font-bold">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-outline bg-white mt-8 sm:mt-12 pl-[env(safe-area-inset-left)] pr-[env(safe-area-inset-right)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-3 sm:py-4 pb-[max(0.75rem,env(safe-area-inset-bottom))] sm:pb-[max(1rem,env(safe-area-inset-bottom))] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-1.5 sm:gap-4 text-xs text-ink-muted">
            <div class="flex flex-col sm:flex-row sm:items-center gap-0.5 sm:gap-2 min-w-0">
                <p>&copy; {{ now()->year }} Dispora Sinjai | Panel Admin</p>
                @auth
                    <p class="sm:hidden text-ink-muted break-words">Masuk sebagai <strong class="text-navy">{{ auth()->user()->name }}</strong> ({{ auth()->user()->roleLabel() }})</p>
                @endauth
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center min-h-11 lg:min-h-0 font-bold text-navy hover:text-accent-dark transition-colors whitespace-nowrap shrink-0">Kembali ke Portal Publik</a>
        </div>
    </footer>
</body>
</html>
