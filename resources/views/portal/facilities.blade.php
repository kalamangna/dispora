<x-layouts.app
    title="Sarana & Prasarana"
    description="Katalog fasilitas olahraga Kabupaten Sinjai, tarif resmi retribusi aktif, koordinat lokasi, serta transparansi realisasi PAD terverifikasi."
    :api-status="$apiStatus"
    :api-error="$apiError"
>
    <x-page-header
        title="Sarana & Prasarana"
        description="Lokasi, tarif retribusi, dan rekap PAD tahun {{ $year }}."
        breadcrumb="Sarana & Prasarana"
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-6 sm:mb-8">
            <x-stat-card label="Total Kategori" :value="number_format(count($categories), 0, ',', '.')" rule="navy" />
            <x-stat-card label="Lokasi Fasilitas" :value="number_format($totalLocations, 0, ',', '.')" rule="accent" />
            <x-stat-card
                :label="'PAD Terverifikasi '.$year"
                :value="'Rp '.number_format($totalPad, 0, ',', '.')"
                :sublabel="number_format($totalTransactions, 0, ',', '.').' transaksi terverifikasi'"
                rule="green"
            />
        </div>

        @if(count($categories) > 0)
            <nav class="flex overflow-x-auto -mx-4 px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0 sm:flex-wrap sm:overflow-visible items-center gap-2 mb-6" aria-label="Filter kategori fasilitas">
                <a
                    href="{{ route('facilities.index') }}"
                    @if($selectedCategory === '') aria-current="page" @endif
                    class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-3.5 rounded font-label text-xs font-semibold uppercase tracking-wide border transition-colors {{ $selectedCategory === '' ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
                >
                    Semua ({{ $totalLocations }})
                </a>
                @foreach($categories as $category)
                    @php
                        $code = strtoupper((string) ($category['kode_kategori'] ?? ''));
                        $isActive = $selectedCategory === $code;
                    @endphp
                    <a
                        href="{{ route('facilities.index', ['kategori' => $code]) }}"
                        @if($isActive) aria-current="page" @endif
                        class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-3.5 rounded font-label text-xs font-semibold uppercase tracking-wide border transition-colors {{ $isActive ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
                    >
                        {{ $category['nama_kategori'] ?? $code }} ({{ count($category['lokasi'] ?? []) }})
                    </a>
                @endforeach
            </nav>
        @endif

        @if(count($locations) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 mb-10 sm:mb-12">
                @foreach($locations as $location)
                    <x-card variant="top-rule" rule="navy" class="p-4 sm:p-5 flex flex-col justify-between gap-4">
                        <div>
                            <x-badge variant="info">{{ $location['nama_kategori'] }}</x-badge>
                            <h2 class="font-body text-lg font-bold text-navy mt-2 leading-snug">{{ $location['nama_lokasi'] }}</h2>
                            <p class="font-body text-sm text-ink-muted mt-1">{{ $location['alamat_lokasi'] }}</p>

                            <div class="mt-4 pt-4 border-t border-outline">
                                <span class="block font-label text-[11px] font-semibold uppercase tracking-wide text-ink-muted mb-2">Tarif Resmi Aktif</span>
                                @if(count($location['tarif']) > 0)
                                    <ul class="space-y-1.5">
                                        @foreach($location['tarif'] as $tariff)
                                            <li class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-0.5 sm:gap-3 text-sm">
                                                <span class="font-body text-ink">{{ $tariff['nama_tarif'] ?? '-' }}</span>
                                                <span class="font-label text-xs font-bold text-navy whitespace-nowrap tabular-nums">
                                                    Rp {{ number_format((int) ($tariff['nominal_tarif'] ?? 0), 0, ',', '.') }}
                                                    @if(! empty($tariff['satuan_hitung']))
                                                        <span class="font-normal text-ink-muted">/ {{ $tariff['satuan_hitung'] }}</span>
                                                    @endif
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="font-body text-xs text-ink-muted">Tarif mengikuti ketentuan Dispora.</p>
                                @endif
                            </div>
                        </div>

                        @if($location['latitude'] !== null && $location['longitude'] !== null)
                            <div class="pt-3 border-t border-outline">
                                <a
                                    href="https://www.google.com/maps?q={{ $location['latitude'] }},{{ $location['longitude'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="Buka lokasi {{ $location['nama_lokasi'] }} di Google Maps (tab baru)"
                                    class="inline-flex items-center gap-1.5 min-h-11 font-body text-sm font-bold text-accent-dark hover:text-navy transition-colors"
                                >
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">location_on</span>
                                    <span>Buka di Google Maps</span>
                                    <span class="material-symbols-outlined text-sm" aria-hidden="true">open_in_new</span>
                                </a>
                            </div>
                        @endif
                    </x-card>
                @endforeach
            </div>
        @else
            <div class="mb-12">
                @php
                    $emptyFacilityDescription = $selectedCategory !== ''
                        ? 'Tidak ada fasilitas pada kategori ini. Pilih kategori lain atau tampilkan semua lokasi.'
                        : 'Katalog sarana olahraga sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi.';
                @endphp
                <x-empty-state
                    title="Fasilitas Olahraga Belum Tersedia"
                    :description="$emptyFacilityDescription"
                    icon="stadium"
                >
                    @if($selectedCategory !== '')
                        <x-button :href="route('facilities.index')" variant="secondary">Tampilkan Semua Kategori</x-button>
                    @endif
                </x-empty-state>
            </div>
        @endif

        <div class="border-t border-outline pt-10">
            <h2 class="font-headline text-3xl font-bold text-navy mb-2">Transparansi PAD Retribusi Tahun {{ $year }}</h2>
            <p class="font-body text-sm text-ink-muted mb-6">Angka hanya mencakup transaksi yang sudah diverifikasi bendahara.</p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <x-card class="p-4 sm:p-6 min-w-0">
                    <h3 class="font-body text-lg font-bold text-navy mb-1">Realisasi PAD per Bulan</h3>
                    <p class="font-body text-xs text-ink-muted mb-4">Total per bulan dari transaksi terverifikasi bendahara.</p>
                    @if($monthlyChart)
                        <div class="relative h-64 sm:h-72 w-full">
                            <canvas
                                aria-label="Grafik total PAD retribusi per bulan tahun {{ $year }} dalam rupiah"
                                role="img"
                                data-chart-config="{{ json_encode($monthlyChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                            >Grafik memerlukan JavaScript. Lihat rincian kategori dan metode pembayaran di bawah.</canvas>
                        </div>
                    @else
                        <x-empty-state embedded title="Grafik PAD Bulanan Belum Tersedia" description="Realisasi bulanan sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="bar_chart" />
                    @endif
                </x-card>

                <x-card class="p-4 sm:p-6 min-w-0">
                    <h3 class="font-body text-lg font-bold text-navy mb-1">Kontribusi PAD per Fasilitas</h3>
                    <p class="font-body text-xs text-ink-muted mb-4">Total retribusi terverifikasi per lokasi fasilitas.</p>
                    @if($facilityChart)
                        @php
                            $facilityChartHeight = max(260, count($facilityChart['labels'] ?? []) * 36 + 76);
                        @endphp
                        <div class="relative w-full" style="height: {{ $facilityChartHeight }}px">
                            <canvas
                                aria-label="Grafik kontribusi PAD retribusi per lokasi fasilitas tahun {{ $year }} dalam rupiah"
                                role="img"
                                data-chart-config="{{ json_encode($facilityChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                            >Grafik memerlukan JavaScript. Lihat rincian kategori di bawah.</canvas>
                        </div>
                    @else
                        <x-empty-state embedded title="Grafik PAD per Fasilitas Belum Tersedia" description="Kontribusi per fasilitas sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="bar_chart" />
                    @endif
                </x-card>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
                <x-card class="lg:col-span-7 p-4 sm:p-6 min-w-0">
                    <h3 class="font-body text-lg font-bold text-navy mb-4">Ringkasan per Kategori Retribusi</h3>
                    @if(count($padByCategory) > 0)
                        <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="border-b-2 border-navy font-label text-xs uppercase text-ink-muted">
                                        <th scope="col" class="py-2.5 pr-3">Kategori</th>
                                        <th scope="col" class="py-2.5 px-2 text-right whitespace-nowrap">Transaksi</th>
                                        <th scope="col" class="py-2.5 pl-2 text-right whitespace-nowrap">Total (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline">
                                    @foreach($padByCategory as $row)
                                        <tr>
                                            <td class="py-2.5 pr-3 font-bold text-ink">{{ $row['nama_kategori'] ?? '-' }}</td>
                                            <td class="py-2.5 px-2 text-right font-label tabular-nums whitespace-nowrap">{{ number_format((int) ($row['jumlah_transaksi'] ?? 0), 0, ',', '.') }}</td>
                                            <td class="py-2.5 pl-2 text-right font-label font-bold text-navy tabular-nums whitespace-nowrap">Rp {{ number_format((int) ($row['total_rp'] ?? 0), 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <x-empty-state embedded title="Data Kategori Belum Tersedia" description="Ringkasan retribusi per kategori sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="payments" />
                    @endif
                </x-card>

                <x-card class="lg:col-span-5 p-4 sm:p-6 min-w-0">
                    <h3 class="font-body text-lg font-bold text-navy mb-4">Metode Pembayaran</h3>
                    @if(count($padByMethod) > 0)
                        <ul class="divide-y divide-outline">
                            @foreach($padByMethod as $row)
                                <li class="py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-body text-sm font-bold text-navy">{{ $row['metode_pembayaran'] ?? '-' }}</p>
                                        <p class="font-body text-xs text-ink-muted tabular-nums">{{ number_format((int) ($row['jumlah_transaksi'] ?? 0), 0, ',', '.') }} transaksi</p>
                                    </div>
                                    <span class="font-label text-sm font-bold text-sinjai-green-ink tabular-nums whitespace-nowrap shrink-0">
                                        Rp {{ number_format((int) ($row['total_rp'] ?? 0), 0, ',', '.') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <x-empty-state embedded title="Data Metode Pembayaran Belum Tersedia" description="Rekap metode pembayaran sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi." icon="payments" />
                    @endif
                </x-card>
            </div>
        </div>
    </section>
</x-layouts.app>
