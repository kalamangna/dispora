<x-layouts.app
    title="Prestasi Olahraga"
    description="Rekap perolehan medali emas, perak, perunggu, dan partisipasi kejuaraan atlet Kabupaten Sinjai per tingkat event, tahun, dan cabang olahraga."
    :api-status="$apiStatus"
    :api-error="$apiError"
>
    <x-page-header
        title="Prestasi Olahraga"
        description="Rekap partisipasi dan medali per event, tahun, dan cabor."
        breadcrumb="Prestasi Olahraga"
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
            <x-stat-card label="Total Partisipasi" :value="number_format($medals['total'], 0, ',', '.')" rule="navy" />
            <x-stat-card label="Medali Emas" :value="number_format($medals['emas'], 0, ',', '.')" rule="gold" />
            <x-stat-card label="Medali Perak" :value="number_format($medals['perak'], 0, ',', '.')" rule="navy" />
            <x-stat-card label="Medali Perunggu" :value="number_format($medals['perunggu'], 0, ',', '.')" rule="accent" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 mb-6 sm:mb-8">
            <x-card class="p-4 sm:p-6 min-w-0">
                <h2 class="font-headline text-2xl font-bold text-navy mb-1">Capaian per Tingkat Event</h2>
                <p class="font-body text-xs text-ink-muted mb-4">Perbandingan partisipasi dan perolehan medali dari tingkat kabupaten hingga internasional.</p>
                @if($levelChart)
                    <div class="relative h-64 sm:h-72 w-full">
                        <canvas
                            aria-label="Grafik partisipasi dan medali atlet per tingkat kejuaraan. Rincian lengkap tersedia di tabel per tingkat event di bawah."
                            role="img"
                            data-chart-config="{{ json_encode($levelChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        >Grafik memerlukan JavaScript. Lihat rincian pada Tabel per Tingkat Event di bawah.</canvas>
                    </div>
                @else
                    <x-empty-state embedded title="Grafik Tingkat Belum Tersedia" description="Data prestasi per tingkat event sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="bar_chart" />
                @endif
            </x-card>

            <x-card class="p-4 sm:p-6 min-w-0">
                <h2 class="font-headline text-2xl font-bold text-navy mb-1">Tren Partisipasi per Tahun</h2>
                <p class="font-body text-xs text-ink-muted mb-4">Jumlah partisipasi kejuaraan dibanding total medali yang diraih.</p>
                @if($yearChart)
                    <div class="relative h-64 sm:h-72 w-full">
                        <canvas
                            aria-label="Grafik tren partisipasi kejuaraan dan perolehan medali per tahun"
                            role="img"
                            data-chart-config="{{ json_encode($yearChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        >Grafik memerlukan JavaScript.</canvas>
                    </div>
                @else
                    <x-empty-state embedded title="Grafik Tahunan Belum Tersedia" description="Data tren tahunan sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="bar_chart" />
                @endif
            </x-card>
        </div>

        <x-card class="p-4 sm:p-6 mb-6 sm:mb-8 min-w-0">
            <h2 class="font-headline text-2xl font-bold text-navy mb-1">Perolehan Medali per Cabang Olahraga</h2>
            <p class="font-body text-xs text-ink-muted mb-4">Total medali emas, perak, dan perunggu per cabang olahraga.</p>
            @if($sportChart)
                @php
                    $sportChartHeight = max(280, count($sportChart['labels'] ?? []) * 32 + 96);
                @endphp
                <div class="relative w-full" style="height: {{ $sportChartHeight }}px">
                    <canvas
                        aria-label="Grafik batang bertumpuk perolehan medali emas, perak, dan perunggu per cabang olahraga. Rincian lengkap tersedia di tabel per cabang olahraga di bawah."
                        role="img"
                        data-chart-config="{{ json_encode($sportChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                    >Grafik memerlukan JavaScript. Lihat rincian pada Tabel per Cabang Olahraga di bawah.</canvas>
                </div>
            @else
                <x-empty-state embedded title="Grafik Cabor Belum Tersedia" description="Data medali per cabang olahraga sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="emoji_events" />
            @endif
        </x-card>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
            <x-card class="lg:col-span-5 p-4 sm:p-6 min-w-0">
                <h2 class="font-headline text-2xl font-bold text-navy mb-4">Tabel per Tingkat Event</h2>
                @if(count($byLevel) > 0)
                    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b-2 border-navy font-label text-xs uppercase text-ink-muted">
                                    <th scope="col" class="py-2.5 pr-3 whitespace-nowrap">Tingkat</th>
                                    <th scope="col" class="py-2.5 px-2 text-right whitespace-nowrap">Emas</th>
                                    <th scope="col" class="py-2.5 px-2 text-right whitespace-nowrap">Perak</th>
                                    <th scope="col" class="py-2.5 px-2 text-right whitespace-nowrap">Perunggu</th>
                                    <th scope="col" class="py-2.5 pl-2 text-right whitespace-nowrap">Partisipasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline">
                                @foreach($byLevel as $row)
                                    <tr>
                                        <td class="py-2.5 pr-3 font-bold text-ink whitespace-nowrap">{{ $row['tingkat'] ?? '-' }}</td>
                                        <td class="py-2.5 px-2 text-right font-label tabular-nums">{{ (int) ($row['emas'] ?? 0) }}</td>
                                        <td class="py-2.5 px-2 text-right font-label tabular-nums">{{ (int) ($row['perak'] ?? 0) }}</td>
                                        <td class="py-2.5 px-2 text-right font-label tabular-nums">{{ (int) ($row['perunggu'] ?? 0) }}</td>
                                        <td class="py-2.5 pl-2 text-right font-label tabular-nums">{{ (int) ($row['jumlah_partisipasi'] ?? 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty-state embedded title="Data Tingkat Belum Tersedia" description="Rincian per tingkat event sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="emoji_events" />
                @endif
            </x-card>

            <x-card class="lg:col-span-7 p-4 sm:p-6 min-w-0">
                <h2 class="font-headline text-2xl font-bold text-navy mb-4">Tabel per Cabang Olahraga</h2>
                @if(count($bySport) > 0)
                    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b-2 border-navy font-label text-xs uppercase text-ink-muted">
                                    <th scope="col" class="py-2.5 pr-3">Cabang Olahraga</th>
                                    <th scope="col" class="py-2.5 px-2 text-right whitespace-nowrap">Emas</th>
                                    <th scope="col" class="py-2.5 px-2 text-right whitespace-nowrap">Perak</th>
                                    <th scope="col" class="py-2.5 px-2 text-right whitespace-nowrap">Perunggu</th>
                                    <th scope="col" class="py-2.5 pl-2 text-right whitespace-nowrap">Partisipasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline">
                                @foreach($bySport as $row)
                                    <tr>
                                        <td class="py-2.5 pr-3 font-bold text-ink">{{ $row['nama_cabor'] ?? '-' }}</td>
                                        <td class="py-2.5 px-2 text-right font-label tabular-nums">{{ (int) ($row['emas'] ?? 0) }}</td>
                                        <td class="py-2.5 px-2 text-right font-label tabular-nums">{{ (int) ($row['perak'] ?? 0) }}</td>
                                        <td class="py-2.5 px-2 text-right font-label tabular-nums">{{ (int) ($row['perunggu'] ?? 0) }}</td>
                                        <td class="py-2.5 pl-2 text-right font-label tabular-nums">{{ (int) ($row['jumlah_partisipasi'] ?? 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty-state embedded title="Data Prestasi Cabor Belum Tersedia" description="Rincian medali per cabang olahraga sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="emoji_events" />
                @endif
            </x-card>
        </div>
    </section>
</x-layouts.app>
