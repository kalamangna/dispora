@props([
    'title',
    'description' => null,
    'breadcrumb' => null,
])

<section class="bg-navy text-white border-b-4 border-accent pl-[env(safe-area-inset-left)] pr-[env(safe-area-inset-right)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-12">
        <nav aria-label="Breadcrumb" class="mb-4">
            <ol class="flex flex-wrap items-center gap-2 font-label text-xs uppercase tracking-wide text-navy-muted">
                <li>
                    <a href="{{ route('home') }}" class="inline-flex items-center min-h-10 sm:min-h-0 py-1.5 sm:py-1 hover:text-white transition-colors">Beranda</a>
                </li>
                <li aria-hidden="true">/</li>
                <li class="text-white" aria-current="page">{{ $breadcrumb ?? $title }}</li>
            </ol>
        </nav>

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
