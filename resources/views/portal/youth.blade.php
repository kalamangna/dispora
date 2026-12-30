<x-layouts.app
    title="Organisasi Kepemudaan"
    description="Statistik OKP, kegiatan tahunan, dan program kepemudaan Dinas Pemuda dan Olahraga Kabupaten Sinjai."
    :api-status="$apiStatus"
    :api-error="$apiError"
>
    <x-page-header
        title="Organisasi Kepemudaan"
        description="Data OKP aktif, kegiatan tahunan, dan program pemuda."
        breadcrumb="Organisasi Kepemudaan"
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-6 sm:mb-8">
            <x-stat-card label="Total OKP Terdaftar" :value="number_format($totalOkp, 0, ',', '.')" rule="green" />
            <x-stat-card label="Total Kegiatan OKP" :value="number_format($totalActivities, 0, ',', '.')" rule="navy" />
            <x-stat-card label="Anggota OKP Terdata" :value="number_format($memberCount, 0, ',', '.')" rule="accent" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 mb-8 sm:mb-10">
            <x-card class="lg:col-span-7 p-4 sm:p-6 min-w-0">
                <h2 class="font-headline text-2xl font-bold text-navy mb-1">Kegiatan OKP per Tahun</h2>
                <p class="font-body text-xs text-ink-muted mb-4">Jumlah kegiatan kepemudaan per tahun.</p>
                @if($activityChart)
                    <div class="relative h-60 sm:h-64 w-full">
                        <canvas
                            aria-label="Grafik jumlah kegiatan OKP per tahun. Rinciannya ada di daftar Rincian Tahunan."
                            role="img"
                            data-chart-config="{{ json_encode($activityChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        >Grafik memerlukan JavaScript. Lihat daftar Rincian Tahunan di samping.</canvas>
                    </div>
                @else
                    <x-empty-state embedded title="Grafik Kegiatan Belum Tersedia" description="Gagal memuat data kegiatan OKP per tahun. Muat ulang halaman nanti." icon="bar_chart" />
                @endif
            </x-card>

            <x-card class="lg:col-span-5 p-4 sm:p-6 min-w-0">
                <h2 class="font-headline text-2xl font-bold text-navy mb-4">Distribusi Jenis OKP</h2>
                @if(count($byType) > 0)
                    <ul class="divide-y divide-outline">
                        @foreach($byType as $row)
                            <li class="py-3 flex items-center justify-between gap-3">
                                <span class="font-body text-sm font-bold text-ink min-w-0">{{ $row['jenis_organisasi'] ?? '-' }}</span>
                                <x-badge variant="success" class="tabular-nums shrink-0">{{ number_format((int) ($row['jumlah_okp'] ?? 0), 0, ',', '.') }} OKP</x-badge>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-empty-state embedded title="Data Jenis OKP Belum Tersedia" description="Gagal memuat sebaran jenis organisasi kepemudaan. Muat ulang halaman nanti." icon="groups" />
                @endif

                @if(count($activitiesByYear) > 0)
                    <div class="mt-6 pt-5 border-t border-outline">
                        <h3 class="font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-3">Rincian Tahunan</h3>
                        <ul class="space-y-2 text-sm">
                            @foreach($activitiesByYear as $row)
                                <li class="flex items-center justify-between gap-3">
                                    <span class="font-body text-ink-muted">Tahun {{ $row['label_tahun'] ?? $row['tahun'] ?? '-' }}</span>
                                    <span class="font-label font-bold text-navy tabular-nums whitespace-nowrap shrink-0">{{ (int) ($row['jumlah_kegiatan'] ?? 0) }} kegiatan</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
            <div class="lg:col-span-5">
                <figure class="rounded-md overflow-hidden border border-outline bg-white">
                    <img
                        src="{{ asset('images/knpi-sinjai-2026.webp') }}"
                        alt="Pengurus DPD KNPI Kabupaten Sinjai periode 2026–2029 bersama Bupati dan Wakil Bupati usai pelantikan di Ruang Pola Kantor Bupati"
                        width="1185"
                        height="854"
                        class="w-full aspect-[4/3] object-cover object-top"
                        loading="lazy"
                    >
                    <figcaption class="px-3 sm:px-4 py-2.5 border-t border-outline bg-surface-low font-body text-xs text-ink-muted">
                        Pelantikan DPD KNPI Sinjai 2026–2029, 8 September 2026. Foto: Humas Pemkab Sinjai.
                    </figcaption>
                </figure>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-4">
                <h2 class="font-headline text-3xl font-bold text-navy">Program Kepemudaan Sinjai</h2>
                <div class="grid grid-cols-1 gap-3 sm:gap-4">
                    @foreach($programs as $program)
                        <x-card variant="top-rule" rule="green" class="p-4 sm:p-5">
                            <h3 class="font-body text-lg font-bold text-navy">{{ $program['title'] }}</h3>
                            <p class="font-body text-sm text-ink-muted mt-1">{{ $program['description'] }}</p>
                        </x-card>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
