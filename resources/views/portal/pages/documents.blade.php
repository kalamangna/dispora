<x-layouts.app
    title="Dokumen Publik"
    description="Daftar dokumen publik resmi seperti LKJ, IKU, SK, dan arsip kelembagaan Dinas Pemuda dan Olahraga Kabupaten Sinjai."
>
    <x-page-header
        badge="Keterbukaan Informasi"
        title="Dokumen Publik Dispora Sinjai"
        description="Kumpulan tautan laporan kinerja (LKJ), indikator kinerja utama (IKU), surat keputusan, dan arsip publik."
        breadcrumb="Dokumen"
    />

    <section class="max-w-5xl mx-auto px-5 sm:px-8 lg:px-12 py-10 flex flex-col gap-6">
        @forelse($pages as $page)
            <x-card variant="top-rule" rule="green" class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-outline">
                    <div>
                        <x-badge variant="success">Dokumen Resmi</x-badge>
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
        @empty
            <x-empty-state
                title="Dokumen Publik Belum Tersedia"
                description="Dokumen publik resmi belum tersedia saat ini. Silakan kunjungi kembali beberapa saat lagi."
                icon="inventory_2"
            />
        @endforelse
    </section>
</x-layouts.app>
