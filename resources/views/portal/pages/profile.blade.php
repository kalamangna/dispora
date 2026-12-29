<x-layouts.app
    title="Profil Instansi"
    description="Visi, misi, dan arsip informasi kelembagaan Dinas Pemuda dan Olahraga Kabupaten Sinjai."
>
    <x-page-header
        badge="Kelembagaan"
        title="Profil Dinas Pemuda dan Olahraga"
        description="Visi dan misi serta arsip resmi kelembagaan yang dimigrasikan dari portal sebelumnya."
        breadcrumb="Profil"
    />

    <section class="max-w-5xl mx-auto px-5 sm:px-8 lg:px-12 py-10 flex flex-col gap-8">
        <x-leadership-section :show-link="false" />

        @if($pages->count() > 0)
            <nav aria-label="Daftar bagian profil" class="flex flex-wrap gap-2">
                @foreach($pages as $page)
                    <a
                        href="#{{ $page->slug }}"
                        class="inline-flex items-center min-h-11 px-4 rounded border border-outline bg-white font-label text-xs font-semibold uppercase tracking-wide text-navy hover:bg-surface-mid transition-colors"
                    >
                        {{ $page->title }}
                    </a>
                @endforeach
            </nav>

            @foreach($pages as $page)
                <x-card id="{{ $page->slug }}" variant="top-rule" :rule="$page->group === 'arsip' ? 'gold' : 'navy'" class="p-6 sm:p-8 scroll-mt-24">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-outline">
                        <div>
                            <x-badge :variant="$page->group === 'arsip' ? 'warning' : 'info'">
                                {{ $page->group === 'arsip' ? 'Arsip' : 'Profil' }}
                            </x-badge>
                            <h2 class="font-headline text-3xl font-bold text-navy mt-2">{{ $page->title }}</h2>
                        </div>
                        @if($page->updated_at_source)
                            <span class="font-label text-xs uppercase text-ink-muted">
                                Diperbarui {{ $page->updated_at_source->locale('id')->translatedFormat('d F Y') }}
                            </span>
                        @endif
                    </div>

                    <div class="editorial-body">
                        {!! $page->body !!}
                    </div>
                </x-card>
            @endforeach
        @else
            <x-empty-state
                title="Data Profil Belum Tersedia"
                description="Informasi visi, misi, dan kelembagaan sedang diperbarui. Silakan kunjungi kembali beberapa saat lagi."
                icon="inventory_2"
            />
        @endif
    </section>
</x-layouts.app>
