<x-layouts.app
    title="Organisasi Kepemudaan"
    description="Statistik organisasi kepemudaan (OKP), kegiatan pemuda per tahun, dan program pemberdayaan kepemudaan Dinas Pemuda dan Olahraga Kabupaten Sinjai."
    :api-status="$apiStatus"
    :api-error="$apiError"
>
    <x-page-header
        badge="Kepemudaan • Data Resmi"
        title="Organisasi Kepemudaan & Partisipasi Komunitas"
        description="Pemetaan organisasi kepemudaan (OKP) aktif, rekap kegiatan tahunan, serta agenda pemberdayaan generasi muda di Kabupaten Sinjai."
        breadcrumb="Organisasi Kepemudaan"
    />

    <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <x-stat-card label="Total OKP Terdaftar" :value="number_format($totalOkp, 0, ',', '.')" rule="green" />
            <x-stat-card label="Total Kegiatan OKP" :value="number_format($totalActivities, 0, ',', '.')" rule="navy" />
            <x-stat-card label="Anggota OKP Terdata" :value="number_format($memberCount, 0, ',', '.')" rule="accent" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-10">
            <x-card class="lg:col-span-7 p-6">
                <h2 class="font-headline text-2xl font-bold text-navy mb-1">Kegiatan OKP per Tahun</h2>
                <p class="font-body text-xs text-ink-muted mb-4">Perkembangan jumlah kegiatan kepemudaan yang tercatat pada basis data Dispora Sinjai.</p>
                @if($activityChart)
                    <div class="relative h-64 w-full">
                        <canvas
                            aria-label="Grafik jumlah kegiatan OKP per tahun"
                            role="img"
                            data-chart-config="{{ json_encode($activityChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        ></canvas>
                    </div>
                @else
                    <x-empty-state title="Grafik Kegiatan Belum Tersedia" icon="bar_chart" />
                @endif
            </x-card>

            <x-card class="lg:col-span-5 p-6">
                <h2 class="font-headline text-2xl font-bold text-navy mb-4">Distribusi Jenis OKP</h2>
                @if(count($byType) > 0)
                    <ul class="divide-y divide-outline">
                        @foreach($byType as $row)
                            <li class="py-3 flex items-center justify-between gap-3">
                                <span class="font-body text-sm font-bold text-ink">{{ $row['jenis_organisasi'] ?? '-' }}</span>
                                <x-badge variant="success" class="tabular-nums">{{ number_format((int) ($row['jumlah_okp'] ?? 0), 0, ',', '.') }} OKP</x-badge>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-empty-state title="Data Jenis OKP Belum Tersedia" icon="groups" />
                @endif

                @if(count($activitiesByYear) > 0)
                    <div class="mt-6 pt-5 border-t border-outline">
                        <h3 class="font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-3">Rincian Tahunan</h3>
                        <ul class="space-y-2 text-sm">
                            @foreach($activitiesByYear as $row)
                                <li class="flex items-center justify-between">
                                    <span class="font-body text-ink-muted">Tahun {{ $row['label_tahun'] ?? $row['tahun'] ?? '-' }}</span>
                                    <span class="font-label font-bold text-navy tabular-nums">{{ (int) ($row['jumlah_kegiatan'] ?? 0) }} kegiatan</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5">
                <div class="rounded-md overflow-hidden border border-outline">
                    <img
                        src="{{ asset('images/pemuda-forum.jpg') }}"
                        alt="Pemuda Kabupaten Sinjai dalam diskusi program kepemudaan"
                        width="960"
                        height="717"
                        class="w-full h-72 object-cover"
                        loading="lazy"
                    >
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-4">
                <div>
                    <x-badge variant="success">Program Pemberdayaan</x-badge>
                    <h2 class="font-headline text-3xl font-bold text-navy mt-2">Agenda Strategis Pemuda Sinjai</h2>
                </div>
                <div class="grid grid-cols-1 gap-4">
                    @foreach($programs as $program)
                        <x-card variant="top-rule" rule="green" class="p-5">
                            <span class="font-label text-xs font-semibold uppercase tracking-wide text-sinjai-green-ink">{{ $program['badge'] }}</span>
                            <h3 class="font-body text-lg font-bold text-navy mt-1">{{ $program['title'] }}</h3>
                            <p class="font-body text-sm text-ink-muted mt-1">{{ $program['description'] }}</p>
                        </x-card>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
