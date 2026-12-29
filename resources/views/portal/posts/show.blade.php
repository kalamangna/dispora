@php
    $articleImage = $post->featured_image
        ? (str_starts_with($post->featured_image, 'http') ? $post->featured_image : url($post->featured_image))
        : asset('images/meta.png');

    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $post->title,
        'description' => $post->excerpt ?? $post->title,
        'image' => [$articleImage],
        'mainEntityOfPage' => url()->current(),
        'publisher' => [
            '@type' => 'GovernmentOrganization',
            'name' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo.png'),
            ],
        ],
    ];

    if ($post->published_at) {
        $articleSchema['datePublished'] = $post->published_at->toIso8601String();
    }

    if ($post->updated_at_source ?? $post->updated_at) {
        $articleSchema['dateModified'] = ($post->updated_at_source ?? $post->updated_at)->toIso8601String();
    }
@endphp

<x-layouts.app
    :title="$post->title"
    :description="$post->excerpt ?? $post->title"
    :og-image="$post->featured_image"
    :og-image-alt="$post->title"
    og-type="article"
    :published-at="$post->published_at"
    :updated-at="$post->updated_at_source ?? $post->updated_at"
    :json-ld="$articleSchema"
>
    <article>
        <section class="bg-navy text-white border-b-4 border-accent">
            <div class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-12">
                <nav aria-label="Breadcrumb" class="mb-4">
                    <ol class="flex flex-wrap items-center gap-2 font-label text-xs uppercase tracking-wide text-navy-muted">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-white transition-colors">Berita</a></li>
                        <li aria-hidden="true">/</li>
                        <li class="text-white truncate max-w-[180px] sm:max-w-xs" aria-current="page">{{ $post->title }}</li>
                    </ol>
                </nav>

                @if($post->published_at)
                    <div class="mb-3">
                        <time datetime="{{ $post->published_at->toDateString() }}" class="inline-flex items-center px-2 py-0.5 rounded-sm bg-accent text-navy font-label text-xs font-semibold uppercase tracking-wide">
                            Diterbitkan {{ $post->published_at->locale('id')->translatedFormat('d F Y') }}
                        </time>
                    </div>
                @endif

                <h1 class="font-headline text-2xl sm:text-4xl lg:text-5xl font-bold leading-tight text-balance">
                    {{ $post->title }}
                </h1>
            </div>
        </section>

        <div class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-10">
            @if($post->featured_image)
                <figure class="mb-6 sm:mb-8 rounded-md overflow-hidden border border-outline bg-white">
                    <img
                        src="{{ $post->featured_image }}"
                        alt="{{ $post->title }}"
                        width="1200"
                        height="675"
                        data-fallback-initials="1"
                        class="w-full max-h-64 sm:max-h-[520px] object-cover"
                    >
                    <div data-avatar-fallback class="hidden w-full h-64 bg-navy-container text-navy-muted items-center justify-center" aria-hidden="true">
                        <span class="material-symbols-outlined text-5xl">article</span>
                    </div>
                </figure>
            @endif

            <x-card class="p-5 sm:p-10">
                <div class="editorial-body max-w-[68ch] mx-auto">
                    {!! $post->body !!}
                </div>
            </x-card>

            <div class="mt-8">
                <x-button :href="route('posts.index')" variant="secondary" class="w-full sm:w-auto">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_left</span>
                    <span>Kembali ke Daftar Berita</span>
                </x-button>
            </div>
        </div>
    </article>

    @if($relatedPosts->count() > 0)
        <section class="bg-surface-low border-t border-outline py-8 sm:py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
                <h2 class="font-headline text-3xl font-bold text-navy mb-6">Berita Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $related)
                        <x-card class="p-5 flex flex-col gap-2">
                            @if($related->published_at)
                                <time datetime="{{ $related->published_at->toDateString() }}" class="font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    {{ $related->published_at->locale('id')->translatedFormat('d F Y') }}
                                </time>
                            @endif
                            <h3 class="font-body text-base font-bold text-navy leading-snug">
                                <a href="{{ route('posts.show', $related) }}" class="hover:text-accent-dark transition-colors">
                                    {{ $related->title }}
                                </a>
                            </h3>
                            @if($related->excerpt)
                                <p class="font-body text-sm text-ink-muted line-clamp-2">{{ $related->excerpt }}</p>
                            @endif
                        </x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
