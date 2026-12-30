@php
    $articleImage = $post->featured_image
        ? (str_starts_with($post->featured_image, 'http') ? $post->featured_image : url($post->featured_image))
        : asset('images/meta.png');

    $cleanTitle = trim((string) preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', (string) $post->title)));
    $metaTitle = \Illuminate\Support\Str::limit($cleanTitle, 58, '…', preserveWords: true);

    $rawExcerpt = trim((string) $post->excerpt);
    $metaDescription = \App\Support\HtmlSanitizer::excerpt($rawExcerpt !== '' ? $rawExcerpt : (string) $post->body, 155);
    if ($metaDescription === '') {
        $metaDescription = "Dokumentasi {$cleanTitle}. Informasi kegiatan Dinas Pemuda dan Olahraga Kabupaten Sinjai.";
    }

    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $cleanTitle,
        'description' => $metaDescription,
        'image' => [$articleImage],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('posts.show', $post),
        ],
        'author' => [
            '@type' => 'Organization',
            'name' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
        ],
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

    $shareUrl = route('posts.show', $post);
    $shareTitle = $cleanTitle;
    $whatsappShareUrl = 'https://wa.me/?text='.rawurlencode($shareTitle."\n".$shareUrl);
    $facebookShareUrl = 'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($shareUrl);
    $xShareUrl = 'https://x.com/intent/tweet?text='.rawurlencode($shareTitle).'&url='.rawurlencode($shareUrl);
@endphp

<x-layouts.app
    :title="$metaTitle"
    :description="$metaDescription"
    :og-image="$post->featured_image"
    :og-image-alt="$cleanTitle"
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
                        <li class="text-white truncate max-w-[160px] sm:max-w-xs" aria-current="page">{{ $post->title }}</li>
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

            <x-card class="p-4 sm:p-10 min-w-0">
                <div class="editorial-body max-w-[68ch] mx-auto break-words">
                    {!! $post->renderedBody() !!}
                </div>

                <div class="max-w-[68ch] mx-auto mt-8 pt-6 border-t border-outline flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p id="share-heading" class="font-label text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        Bagikan Berita
                    </p>
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-labelledby="share-heading">
                        <a
                            href="{{ $whatsappShareUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Bagikan ke WhatsApp (buka di tab baru)"
                            class="inline-flex items-center justify-center w-11 h-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid hover:border-navy transition-colors"
                        >
                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                <path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 0 5.4 0 12c0 2.1.6 4.2 1.6 6L0 24l6.2-1.6A11.9 11.9 0 0 0 12 24c6.6 0 12-5.4 12-12 0-3.2-1.2-6.2-3.5-8.5zM12 22a9.9 9.9 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A10 10 0 1 1 22 12c0 5.5-4.5 10-10 10zm5.5-7.5c-.3-.2-1.8-.9-2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.2 8.2 0 0 1-2.4-1.5 9.1 9.1 0 0 1-1.7-2.1c-.2-.3 0-.5.1-.6l.5-.5.3-.5v-.6l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.8s1.2 3.2 1.4 3.4c.2.2 2.3 3.6 5.6 5 .8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.2-.3-.2-.6-.4z"></path>
                            </svg>
                        </a>
                        <a
                            href="{{ $facebookShareUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Bagikan ke Facebook (buka di tab baru)"
                            class="inline-flex items-center justify-center w-11 h-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid hover:border-navy transition-colors"
                        >
                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                <path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.6V3.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V10H7.5v3h2.8v8h3.2z"></path>
                            </svg>
                        </a>
                        <a
                            href="{{ $xShareUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Bagikan ke X (buka di tab baru)"
                            class="inline-flex items-center justify-center w-11 h-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid hover:border-navy transition-colors"
                        >
                            <svg viewBox="0 0 24 24" class="w-[18px] h-[18px]" fill="currentColor" aria-hidden="true">
                                <path d="M18.2 3h3.3l-7.2 8.2L22.8 21h-6.6l-5.2-6.8L5.1 21H1.8l7.7-8.8L1.3 3h6.8l4.7 6.2L18.2 3zm-1.2 16h1.8L7.1 4.9H5.2L17 19z"></path>
                            </svg>
                        </a>
                        <button
                            type="button"
                            data-copy-link="{{ $shareUrl }}"
                            class="inline-flex items-center justify-center gap-2 min-h-11 px-3.5 rounded border border-outline bg-white text-navy hover:bg-surface-mid hover:border-navy font-body text-sm font-bold transition-colors cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-lg" data-copy-icon aria-hidden="true">content_copy</span>
                            <span data-copy-label>Salin Tautan</span>
                        </button>
                        <button
                            type="button"
                            data-share-native
                            data-share-title="{{ $shareTitle }}"
                            data-share-url="{{ $shareUrl }}"
                            aria-label="Bagikan lewat aplikasi lain"
                            class="hidden items-center justify-center w-11 h-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid hover:border-navy transition-colors cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">share</span>
                        </button>
                        <span class="sr-only" role="status" aria-live="polite" data-copy-status></span>
                    </div>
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
                <h2 class="font-headline text-3xl font-bold text-navy mb-5 sm:mb-6">Berita Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($relatedPosts as $related)
                        <x-card class="p-4 sm:p-5 flex flex-col gap-2">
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
