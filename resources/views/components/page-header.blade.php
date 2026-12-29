@props([
    'title',
    'description' => null,
    'badge' => null,
    'breadcrumb' => null,
])

<section class="bg-navy text-white border-b-4 border-accent">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-10 sm:py-12">
        <nav aria-label="Breadcrumb" class="mb-4">
            <ol class="flex flex-wrap items-center gap-2 font-label text-xs uppercase tracking-wide text-navy-muted">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                </li>
                <li aria-hidden="true">/</li>
                <li class="text-white" aria-current="page">{{ $breadcrumb ?? $title }}</li>
            </ol>
        </nav>

        @if($badge)
            <div class="mb-3">
                <x-badge variant="accent-solid">{{ $badge }}</x-badge>
            </div>
        @endif

        <h1 class="font-headline text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-balance max-w-4xl">
            {{ $title }}
        </h1>

        @if($description)
            <p class="mt-3 font-body text-base sm:text-lg text-navy-muted max-w-3xl text-pretty">
                {{ $description }}
            </p>
        @endif

        @if($slot->isNotEmpty())
            <div class="mt-6">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
