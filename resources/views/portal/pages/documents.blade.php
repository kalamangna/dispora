<x-layouts.app
    title="Dokumen Publik"
    description="Daftar dokumen publik resmi seperti LKJ, IKU, SK, dan arsip kelembagaan Dinas Pemuda dan Olahraga Kabupaten Sinjai."
>
    <x-page-header
        title="Dokumen Publik Dispora Sinjai"
        description="Laporan kinerja, IKU, SK, dan arsip publik Dispora Sinjai."
        breadcrumb="Dokumen"
    />

    <section class="max-w-5xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10 flex flex-col gap-5 sm:gap-6">
        <p class="font-body text-xs text-ink-muted">Tautan Google Drive pada dokumen akan terbuka di tab baru.</p>
        @forelse($pages as $page)
            <x-card variant="top-rule" rule="green" class="p-4 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-outline">
                    <h2 class="font-headline text-2xl sm:text-3xl font-bold text-navy">{{ $page->title }}</h2>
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
        @empty
            <x-empty-state
                title="Dokumen Publik Belum Tersedia"
                description="Dokumen publik resmi belum tersedia saat ini. Silakan kunjungi kembali beberapa saat lagi."
                icon="inventory_2"
            />
        @endforelse
    </section>
</x-layouts.app>
