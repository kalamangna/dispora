<x-layouts.app
    title="Profil Instansi"
    description="Visi misi, tugas pokok dan fungsi, struktur organisasi, sejarah singkat, dan maklumat pelayanan Dinas Pemuda dan Olahraga Kabupaten Sinjai."
>
    <x-page-header
        title="Profil Instansi"
        description="Visi misi, tupoksi, struktur organisasi, dan maklumat pelayanan."
        breadcrumb="Profil"
    />

    <section class="max-w-5xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10 flex flex-col gap-6 sm:gap-8">
        @if($pages->count() > 0)
            @if($pages->count() > 1)
                <nav aria-label="Daftar bagian profil" class="flex overflow-x-auto -mx-4 px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0 sm:flex-wrap sm:overflow-visible gap-2">
                    @foreach($pages as $page)
                        <a
                            href="#{{ $page->slug }}"
                            class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border border-outline bg-white font-body text-sm font-bold text-navy hover:bg-surface-mid hover:border-navy transition-colors"
                        >
                            {{ $page->title }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @foreach($pages as $page)
                <x-card id="{{ $page->slug }}" variant="top-rule" :rule="$page->group === 'arsip' ? 'gold' : 'navy'" class="p-4 sm:p-8 scroll-mt-24 min-w-0">
                    <div class="pb-4 mb-5 border-b border-outline">
                        @if($page->group === 'arsip')
                            <x-badge variant="warning" class="mb-2">Arsip</x-badge>
                        @endif
                        <h2 class="font-headline text-2xl sm:text-3xl font-bold text-navy">{{ $page->title }}</h2>
                    </div>

                    <div class="editorial-body max-w-[70ch] break-words">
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
