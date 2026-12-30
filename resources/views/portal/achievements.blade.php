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
            <x-card class="p-4 sm:p-6">
                <h2 class="font-headline text-2xl font-bold text-navy mb-1">Capaian per Tingkat Event</h2>
                <p class="font-body text-xs text-ink-muted mb-4">Perbandingan partisipasi dan perolehan medali dari tingkat kabupaten hingga internasional.</p>
                @if($levelChart)
                    <div class="relative h-60 sm:h-72 w-full">
                        <canvas
                            aria-label="Grafik prestasi atlet per tingkat kejuaraan"
                            role="img"
                            data-chart-config="{{ json_encode($levelChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        ></canvas>
                    </div>
                @else
                    <x-empty-state title="Grafik Tingkat Belum Tersedia" description="Data prestasi per tingkat event sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="bar_chart" />
                @endif
            </x-card>

            <x-card class="p-4 sm:p-6">
                <h2 class="font-headline text-2xl font-bold text-navy mb-1">Tren Partisipasi per Tahun</h2>
                <p class="font-body text-xs text-ink-muted mb-4">Jumlah partisipasi kejuaraan dibanding total medali yang diraih.</p>
                @if($yearChart)
                    <div class="relative h-60 sm:h-72 w-full">
                        <canvas
                            aria-label="Grafik tren partisipasi dan medali per tahun"
                            role="img"
                            data-chart-config="{{ json_encode($yearChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        ></canvas>
                    </div>
                @else
                    <x-empty-state title="Grafik Tahunan Belum Tersedia" description="Data tren tahunan sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="bar_chart" />
                @endif
            </x-card>
        </div>

        <x-card class="p-4 sm:p-6 mb-6 sm:mb-8">
            <h2 class="font-headline text-2xl font-bold text-navy mb-1">Perolehan Medali per Cabang Olahraga</h2>
            <p class="font-body text-xs text-ink-muted mb-4">Distribusi emas, perak, dan perunggu pada cabang olahraga dengan catatan prestasi.</p>
            @if($sportChart)
                @php
                    $sportChartHeight = max(280, count($sportChart['labels'] ?? []) * 32 + 64);
                @endphp
                <div class="relative w-full" style="height: {{ $sportChartHeight }}px">
                    <canvas
                        aria-label="Grafik perolehan medali per cabang olahraga"
                        role="img"
                        data-chart-config="{{ json_encode($sportChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                    ></canvas>
                </div>
            @else
                <x-empty-state title="Grafik Cabor Belum Tersedia" description="Data medali per cabang olahraga sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="emoji_events" />
            @endif
        </x-card>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
            <x-card class="lg:col-span-5 p-4 sm:p-6">
                <h2 class="font-headline text-2xl font-bold text-navy mb-4">Tabel per Tingkat Event</h2>
                @if(count($byLevel) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b-2 border-navy font-label text-xs uppercase text-ink-muted">
                                    <th scope="col" class="py-2.5 pr-3">Tingkat</th>
                                    <th scope="col" class="py-2.5 px-2 text-right">Emas</th>
                                    <th scope="col" class="py-2.5 px-2 text-right">Perak</th>
                                    <th scope="col" class="py-2.5 px-2 text-right">Perunggu</th>
                                    <th scope="col" class="py-2.5 pl-2 text-right">Event</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline">
                                @foreach($byLevel as $row)
                                    <tr>
                                        <td class="py-2.5 pr-3 font-bold text-ink">{{ $row['tingkat'] ?? '-' }}</td>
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
                    <x-empty-state title="Data Tingkat Belum Tersedia" description="Rincian per tingkat event sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="emoji_events" />
                @endif
            </x-card>

            <x-card class="lg:col-span-7 p-4 sm:p-6">
                <h2 class="font-headline text-2xl font-bold text-navy mb-4">Tabel per Cabang Olahraga</h2>
                @if(count($bySport) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b-2 border-navy font-label text-xs uppercase text-ink-muted">
                                    <th scope="col" class="py-2.5 pr-3">Cabang Olahraga</th>
                                    <th scope="col" class="py-2.5 px-2 text-right">Emas</th>
                                    <th scope="col" class="py-2.5 px-2 text-right">Perak</th>
                                    <th scope="col" class="py-2.5 px-2 text-right">Perunggu</th>
                                    <th scope="col" class="py-2.5 pl-2 text-right">Event</th>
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
                    <x-empty-state title="Data Prestasi Cabor Belum Tersedia" description="Rincian medali per cabang olahraga sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="emoji_events" />
                @endif
            </x-card>
        </div>
    </section>
</x-layouts.app>
