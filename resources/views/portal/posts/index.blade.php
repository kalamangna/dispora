<x-layouts.app
    title="Berita & Kegiatan"
    description="Arsip berita, kegiatan kepemudaan, turnamen, dan pengumuman resmi Dinas Pemuda dan Olahraga Kabupaten Sinjai."
>
    <x-page-header
        badge="Warta Resmi"
        title="Berita & Kegiatan Dispora Sinjai"
        description="Liputan kegiatan kepemudaan, turnamen olahraga, dan informasi pelayanan dari arsip resmi Dinas Pemuda dan Olahraga Kabupaten Sinjai."
        breadcrumb="Berita"
    />

    <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-10">
        <x-card class="p-5 mb-6">
            <form method="GET" action="{{ route('posts.index') }}" data-prevent-double-submit class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                <div class="sm:col-span-9">
                    <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Berita</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Masukkan kata kunci judul atau ringkasan berita..."
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-sm text-ink focus:border-navy focus:ring-0"
                    >
                </div>

                <div class="sm:col-span-3 flex gap-2">
                    <x-button type="submit" variant="primary" class="flex-1">
                        <span data-submit-label>Cari</span>
                    </x-button>
                    @if($search !== '')
                        <x-button :href="route('posts.index')" variant="secondary">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($posts as $post)
                    <x-card class="overflow-hidden flex flex-col">
                        <a href="{{ route('posts.show', $post) }}" class="block bg-surface-low border-b border-outline">
                            @if($post->featured_image)
                                <img
                                    src="{{ $post->featured_image }}"
                                    alt="{{ $post->title }}"
                                    width="960"
                                    height="640"
                                    data-fallback-initials="1"
                                    class="w-full h-48 object-cover"
                                    loading="lazy"
                                >
                                <div data-avatar-fallback class="hidden w-full h-48 bg-navy-container text-navy-muted items-center justify-center" aria-hidden="true">
                                    <span class="material-symbols-outlined text-4xl">article</span>
                                </div>
                            @else
                                <div class="w-full h-48 bg-navy-container text-navy-muted flex items-center justify-center" aria-hidden="true">
                                    <span class="material-symbols-outlined text-4xl">article</span>
                                </div>
                            @endif
                        </a>

                        <div class="p-5 flex flex-col flex-1 gap-2.5">
                            @if($post->published_at)
                                <time datetime="{{ $post->published_at->toDateString() }}" class="font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    {{ $post->published_at->locale('id')->translatedFormat('d F Y') }}
                                </time>
                            @endif

                            <h2 class="font-body text-lg font-bold text-navy leading-snug">
                                <a href="{{ route('posts.show', $post) }}" class="hover:text-accent-dark transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            @if($post->excerpt)
                                <p class="font-body text-sm text-ink-muted line-clamp-3">{{ $post->excerpt }}</p>
                            @endif

                            <div class="mt-auto pt-3 border-t border-outline">
                                <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-accent-dark hover:text-navy transition-colors">
                                    <span>Baca selengkapnya</span>
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <x-pagination :pagination="['page' => $posts->currentPage(), 'total_pages' => $posts->lastPage(), 'total' => $posts->total()]" />
        @else
            <x-empty-state
                title="Berita Tidak Ditemukan"
                description="Belum ada berita yang sesuai kata kunci pencarian."
                icon="search_off"
            >
                @if($search !== '')
                    <x-button :href="route('posts.index')" variant="secondary">Tampilkan Semua Berita</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.app>
