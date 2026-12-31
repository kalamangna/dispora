@php
    $settings = \App\Models\SiteSetting::allCached();
    $contactAddress = trim((string) (($settings['contact_address'] ?? '') !== '' ? $settings['contact_address'] : \App\Models\SiteSetting::DEFAULT_ADDRESS));

    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentOrganization',
        'name' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
        'url' => url('/'),
        'logo' => asset('images/logo.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $contactAddress,
            'addressLocality' => 'Sinjai Utara',
            'addressRegion' => 'Sulawesi Selatan',
            'addressCountry' => 'ID',
        ],
    ];

    if (($settings['contact_phone'] ?? '') !== '') {
        $orgSchema['telephone'] = $settings['contact_phone'];
    }

    if (($settings['contact_email'] ?? '') !== '') {
        $orgSchema['email'] = $settings['contact_email'];
    }

    $sameAs = [];
    foreach (array_keys(\App\Models\SiteSetting::SOCIAL_PLATFORMS) as $socialKey) {
        $safeUrl = \App\Models\SiteSetting::safeUrl($settings[$socialKey] ?? null);
        if ($safeUrl !== null) {
            $sameAs[] = $safeUrl;
        }
    }
    if ($sameAs !== []) {
        $orgSchema['sameAs'] = $sameAs;
    }
@endphp

<x-layouts.app
    title="Dinas Pemuda dan Olahraga | Kabupaten Sinjai"
    description="Portal data publik cabang olahraga, prestasi atlet, sarana olahraga, kepemudaan, dan layanan PPID Dinas Pemuda dan Olahraga Kabupaten Sinjai."
    :api-status="$apiStatus"
    :api-error="$apiError"
    :json-ld="$orgSchema"
>
    @php
        $olahraga = $stats['olahraga'] ?? [];
        $kepemudaan = $stats['kepemudaan'] ?? [];
        $prestasi = $stats['prestasi'] ?? [];
        $saranaPad = $stats['sarana_dan_pad'] ?? [];
    @endphp

    <section class="bg-navy text-white border-b-4 border-accent">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4 sm:gap-5">
                    <h1 class="font-headline text-3xl sm:text-5xl lg:text-[54px] font-bold leading-[1.08] tracking-tight text-balance">
                        Mompo Pemudana, Manggola Olahragana
                    </h1>
                    <p class="font-body text-base sm:text-lg text-navy-muted max-w-2xl text-pretty">
                        Data cabang olahraga, prestasi atlet, sarana olahraga, kepemudaan, dan layanan PPID.
                    </p>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-2">
                        <x-button :href="route('sports.index')" variant="accent" class="w-full sm:w-auto">
                            <span>Lihat Cabang Olahraga</span>
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                        </x-button>
                        <x-button :href="route('facilities.index')" variant="outline-light" class="w-full sm:w-auto">
                            <span>Sarana &amp; Tarif</span>
                        </x-button>
                    </div>
                </div>

                @php
                    $heroImagePath = public_path('images/hero-atletik.jpg');
                    $heroImageVersion = is_file($heroImagePath) ? '?v='.filemtime($heroImagePath) : '';
                @endphp
                <div class="lg:col-span-5">
                    <figure class="border-2 border-white/20 rounded-md overflow-hidden bg-navy-container">
                        <img
                            src="{{ asset('images/hero-atletik.jpg').$heroImageVersion }}"
                            alt="Lomba senam pelajar di lapangan beratap Kompleks Stadion H. Andi Bintang Kabupaten Sinjai"
                            width="1024"
                            height="768"
                            class="w-full aspect-[16/10] object-cover object-center"
                            fetchpriority="high"
                        >
                        <figcaption class="px-3 sm:px-4 py-2.5 sm:py-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-[11px] sm:text-xs text-navy-muted">
                            <span class="font-label uppercase tracking-wide">Kompleks Stadion H. Andi Bintang</span>
                            <span class="font-label uppercase tracking-wide text-gold shrink-0">Sinjai Utara</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 mt-4 sm:-mt-6 relative z-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <x-card variant="top-rule" rule="accent" class="p-4 sm:p-5 flex flex-col justify-between gap-3 sm:gap-4">
                <div class="flex flex-col gap-1.5">
                    <h2 class="font-body text-base font-bold text-navy">Berita &amp; Kegiatan</h2>
                    <p class="font-body text-sm text-ink-muted">Liputan kegiatan, turnamen, dan pengumuman resmi.</p>
                </div>
                <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                    <span>Baca Berita</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </a>
            </x-card>

            <x-card variant="top-rule" rule="navy" class="p-4 sm:p-5 flex flex-col justify-between gap-3 sm:gap-4">
                <div class="flex flex-col gap-1.5">
                    <h2 class="font-body text-base font-bold text-navy">Sarana &amp; Tarif Resmi</h2>
                    <p class="font-body text-sm text-ink-muted">Lokasi, koordinat, dan tarif retribusi aktif.</p>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-1.5 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                    <span>Lihat Sarana &amp; Tarif</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </a>
            </x-card>

            <x-card variant="top-rule" rule="green" class="p-4 sm:p-5 flex flex-col justify-between gap-3 sm:gap-4">
                <div class="flex flex-col gap-1.5">
                    <h2 class="font-body text-base font-bold text-navy">Direktori OKP</h2>
                    <p class="font-body text-sm text-ink-muted">Data OKP aktif dan program kepemudaan.</p>
                </div>
                <a href="{{ route('youth.index') }}" class="inline-flex items-center gap-1.5 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                    <span>Lihat OKP &amp; Pemuda</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </a>
            </x-card>

            <x-card variant="top-rule" rule="gold" class="p-4 sm:p-5 flex flex-col justify-between gap-3 sm:gap-4">
                <div class="flex flex-col gap-1.5">
                    <h2 class="font-body text-base font-bold text-navy">PPID Pelaksana</h2>
                    <p class="font-body text-sm text-ink-muted">Dokumen publik dan permohonan informasi daring.</p>
                </div>
                <a href="{{ route('ppid.index') }}" class="inline-flex items-center gap-1.5 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                    <span>Buka Layanan PPID</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </a>
            </x-card>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-14 lg:py-18">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 sm:gap-4 mb-6 sm:mb-8">
            <h2 class="font-headline text-3xl sm:text-4xl font-bold text-navy">Data Pemuda &amp; Olahraga</h2>
            <div class="flex flex-col sm:items-end gap-0.5 sm:gap-1">
                <span class="font-label text-xs uppercase tracking-wide text-ink-muted">Tahun Berjalan {{ $year }}</span>
                <a href="{{ route('achievements.index') }}" class="inline-flex items-center gap-1 min-h-11 sm:min-h-0 font-body text-sm font-bold text-accent-dark hover:text-navy transition-colors">
                    <span>Lihat Rekap Prestasi</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
            <x-stat-card
                label="Cabang Olahraga"
                :value="isset($olahraga['total_cabor']) ? number_format((int) $olahraga['total_cabor'], 0, ',', '.') : '-'"
                :sublabel="isset($olahraga['cabor_koni'], $olahraga['cabor_npci']) ? $olahraga['cabor_koni'].' KONI • '.$olahraga['cabor_npci'].' NPCI' : null"
                rule="navy"
            />
            <x-stat-card
                label="Atlet Unik Terdata"
                :value="isset($olahraga['total_atlet']) ? number_format((int) $olahraga['total_atlet'], 0, ',', '.') : '-'"
                :sublabel="isset($olahraga['total_pelatih'], $olahraga['total_wasit']) ? $olahraga['total_pelatih'].' Pelatih • '.$olahraga['total_wasit'].' Wasit' : null"
                rule="accent"
            />
            <x-stat-card
                label="Perolehan Medali"
                :value="isset($prestasi['emas'], $prestasi['perak'], $prestasi['perunggu']) ? number_format((int) $prestasi['emas'] + (int) $prestasi['perak'] + (int) $prestasi['perunggu'], 0, ',', '.') : '-'"
                :sublabel="isset($prestasi['emas'], $prestasi['perak'], $prestasi['perunggu']) ? $prestasi['emas'].' Emas • '.$prestasi['perak'].' Perak • '.$prestasi['perunggu'].' Perunggu' : null"
                rule="gold"
            />
            <x-stat-card
                label="PAD Terverifikasi"
                :value="isset($saranaPad['pad_total_terverifikasi_rp']) ? 'Rp '.number_format((int) $saranaPad['pad_total_terverifikasi_rp'], 0, ',', '.') : '-'"
                :sublabel="isset($saranaPad['pad_transaksi_terverifikasi']) ? number_format((int) $saranaPad['pad_transaksi_terverifikasi'], 0, ',', '.').' transaksi retribusi' : null"
                rule="green"
            />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
            <x-card class="lg:col-span-6 p-4 sm:p-6 flex flex-col min-w-0">
                <div class="flex flex-wrap items-start sm:items-center justify-between gap-2 sm:gap-3 mb-4">
                    <div>
                        <h3 class="font-body text-lg font-bold text-navy">Pratinjau Cabang Olahraga</h3>
                        <p class="font-body text-xs text-ink-muted">Enam cabor dengan atlet terbanyak.</p>
                    </div>
                    <a href="{{ route('sports.index') }}" class="inline-flex items-center min-h-11 px-2 -mx-2 sm:mx-0 sm:-mr-2 font-body text-sm font-bold text-accent-dark hover:text-navy whitespace-nowrap">Semua Cabor &rarr;</a>
                </div>

                @if(count($topSports) > 0)
                    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b-2 border-navy text-ink-muted font-label text-xs uppercase">
                                    <th scope="col" class="py-2.5 pr-3">Cabor</th>
                                    <th scope="col" class="py-2.5 px-2">Induk</th>
                                    <th scope="col" class="py-2.5 px-2 text-right">Atlet</th>
                                    <th scope="col" class="py-2.5 pl-2 text-right">Klub</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline">
                                @foreach($topSports as $sport)
                                    <tr>
                                        <td class="py-3 sm:py-2.5 pr-3 font-bold text-ink">
                                            <a href="{{ route('athletes.index', ['id_cabor' => $sport['id_cabor'] ?? null]) }}" class="hover:text-accent-dark transition-colors">
                                                {{ $sport['nama_cabor'] ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="py-3 sm:py-2.5 px-2">
                                            <x-badge :variant="($sport['kategori_induk'] ?? '') === 'NPCI' ? 'success' : 'info'">
                                                {{ $sport['kategori_induk'] ?? '-' }}
                                            </x-badge>
                                        </td>
                                        <td class="py-3 sm:py-2.5 px-2 text-right font-label tabular-nums">{{ number_format((int) ($sport['jumlah_atlet'] ?? 0), 0, ',', '.') }}</td>
                                        <td class="py-3 sm:py-2.5 pl-2 text-right font-label tabular-nums">{{ number_format((int) ($sport['jumlah_klub'] ?? 0), 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty-state embedded title="Data Cabor Belum Tersedia" description="Gagal memuat daftar cabang olahraga. Muat ulang halaman nanti." icon="emoji_events" />
                @endif
            </x-card>

            <x-card class="lg:col-span-6 p-4 sm:p-6 flex flex-col min-w-0">
                <div class="flex flex-wrap items-start sm:items-center justify-between gap-2 sm:gap-3 mb-4">
                    <div>
                        <h3 class="font-body text-lg font-bold text-navy">Realisasi PAD Retribusi {{ $year }}</h3>
                        <p class="font-body text-xs text-ink-muted">Total per bulan dari transaksi terverifikasi bendahara.</p>
                    </div>
                    <a href="{{ route('facilities.index') }}" class="inline-flex items-center min-h-11 px-2 -mx-2 sm:mx-0 sm:-mr-2 font-body text-sm font-bold text-accent-dark hover:text-navy whitespace-nowrap">Detail PAD &rarr;</a>
                </div>

                @if($padChart)
                    <div class="relative h-64 sm:h-72 w-full">
                        <canvas
                            aria-label="Grafik total PAD retribusi olahraga per bulan tahun {{ $year }} dalam rupiah"
                            role="img"
                            data-chart-config="{{ json_encode($padChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        >Grafik memerlukan JavaScript. Lihat rincian di halaman Sarana &amp; Prasarana.</canvas>
                    </div>
                @else
                    <x-empty-state embedded title="Grafik PAD Belum Tersedia" description="Gagal memuat data bulanan retribusi. Muat ulang halaman nanti." icon="bar_chart" />
                @endif
            </x-card>
        </div>
    </section>

    <section class="bg-white border-y border-outline py-10 sm:py-14 lg:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
            <x-leadership-section :show-link="true" />
        </div>
    </section>

    <section class="bg-surface border-b border-outline py-10 sm:py-14 lg:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-5">
                    <figure class="rounded-md overflow-hidden border border-outline bg-white">
                        <img
                            src="{{ asset('images/paskibraka-sinjai-2026.webp') }}"
                            alt="Anggota Paskibraka Kabupaten Sinjai 2026 bersama Bupati dan Forkopimda usai pengukuhan di Pendopo Rumah Jabatan Bupati"
                            width="1280"
                            height="853"
                            class="w-full aspect-[4/3] object-cover object-top"
                            loading="lazy"
                        >
                        <figcaption class="px-3 sm:px-4 py-2.5 border-t border-outline bg-surface-low font-body text-xs text-ink-muted">
                            Pengukuhan 70 anggota Paskibraka Sinjai, 16 Agustus 2026. Foto: Humas Pemkab Sinjai.
                        </figcaption>
                    </figure>
                </div>
                <div class="lg:col-span-7 flex flex-col gap-4 sm:gap-5">
                    <h2 class="font-headline text-3xl sm:text-4xl font-bold text-navy">Pemberdayaan Pemuda Panrita Kitta</h2>
                    <p class="font-body text-base text-ink-muted text-pretty">
                        Dispora Sinjai mencatat {{ number_format((int) ($kepemudaan['total_okp'] ?? 0), 0, ',', '.') }} organisasi kepemudaan (OKP) dan {{ number_format((int) ($kepemudaan['total_kegiatan_okp'] ?? 0), 0, ',', '.') }} kegiatan kepemudaan.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-4 rounded bg-surface-low border border-outline">
                            <h3 class="font-body text-sm font-bold text-navy">Pemuda Pelopor</h3>
                            <p class="font-body text-xs text-ink-muted mt-1">Seleksi inovasi sosial, pangan, dan pendidikan.</p>
                        </div>
                        <div class="p-4 rounded bg-surface-low border border-outline">
                            <h3 class="font-body text-sm font-bold text-navy">Wirausaha Kreatif</h3>
                            <p class="font-body text-xs text-ink-muted mt-1">Inkubasi usaha rintisan pemuda lintas kecamatan.</p>
                        </div>
                        <div class="p-4 rounded bg-surface-low border border-outline">
                            <h3 class="font-body text-sm font-bold text-navy">Paskibraka &amp; Duta</h3>
                            <p class="font-body text-xs text-ink-muted mt-1">Kaderisasi wawasan kebangsaan daerah.</p>
                        </div>
                    </div>
                    <div>
                        <x-button :href="route('youth.index')" variant="primary" class="w-full sm:w-auto">
                            <span>Jelajahi Organisasi Kepemudaan</span>
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-14 lg:py-18">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 flex flex-col gap-4 sm:gap-5 order-2 lg:order-1">
                <h2 class="font-headline text-3xl sm:text-4xl font-bold text-navy">Pembinaan &amp; TC</h2>
                <p class="font-body text-base text-ink-muted text-pretty">
                    Pelatih dan wasit berlisensi membina atlet menghadapi kejuaraan provinsi dan nasional.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <x-card variant="tinted" class="p-4">
                        <h3 class="font-body text-sm font-bold text-navy">Pelatda Muara Tangka</h3>
                        <p class="font-body text-xs text-ink-muted mt-1">Fokus latihan cabang olahraga air dan daya tahan di kawasan pesisir Kelurahan Lappa.</p>
                    </x-card>
                    <x-card variant="tinted" class="p-4">
                        <h3 class="font-body text-sm font-bold text-navy">TC Stadion H. Andi Bintang</h3>
                        <p class="font-body text-xs text-ink-muted mt-1">Latihan fisik dasar atletik dan evaluasi berkala kontingen daerah.</p>
                    </x-card>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <x-button :href="route('coaching.index')" variant="primary" class="w-full sm:w-auto">
                        <span>Lihat Pembinaan &amp; TC</span>
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                    </x-button>
                    <x-button :href="route('athletes.index')" variant="secondary" class="w-full sm:w-auto">
                        <span>Direktori Atlet</span>
                    </x-button>
                </div>
            </div>
            <div class="lg:col-span-5 order-1 lg:order-2">
                <figure class="rounded-md overflow-hidden border border-outline bg-white">
                    <img
                        src="{{ asset('images/dayung-porprov-2026.webp') }}"
                        alt="Tim dayung perahu naga Kabupaten Sinjai berlomba pada Porprov XVIII Sulsel 2026"
                        width="1280"
                        height="854"
                        class="w-full aspect-[4/3] object-cover object-center"
                        loading="lazy"
                    >
                    <figcaption class="px-3 sm:px-4 py-2.5 border-t border-outline bg-surface-low font-body text-xs text-ink-muted">
                        Tim dayung perahu naga Sinjai pada Porprov XVIII Sulsel 2026. Foto: Humas Pemkab Sinjai.
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="bg-surface-low border-y border-outline py-10 sm:py-14 lg:py-18">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 sm:mb-8">
                <h2 class="font-headline text-3xl sm:text-4xl font-bold text-navy">Sarana &amp; Prasarana</h2>
                <x-button :href="route('facilities.index')" variant="secondary" class="w-full sm:w-auto">
                    <span>Semua Fasilitas &amp; Tarif</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </x-button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
                <figure class="lg:col-span-5 rounded-md overflow-hidden border border-outline bg-white">
                    <img
                        src="{{ asset('images/stadion-andi-bintang.jpg') }}"
                        alt="Fasad depan Stadion H. Andi Bintang Kabupaten Sinjai"
                        width="696"
                        height="496"
                        class="w-full aspect-[4/3] object-cover object-center"
                        loading="lazy"
                    >
                    <figcaption class="p-4 sm:p-5">
                        <h3 class="font-body text-lg font-bold text-navy">Stadion H. Andi Bintang</h3>
                        <p class="font-body text-sm text-ink-muted mt-1">Jl. Stadion Mini, Sinjai Utara. Pusat kegiatan atletik, sepak bola, dan agenda olahraga resmi daerah.</p>
                    </figcaption>
                </figure>

                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    @forelse($previewFacilities as $facility)
                        <x-card variant="top-rule" rule="navy" class="p-4 sm:p-5 flex flex-col justify-between gap-3">
                            <div>
                                <x-badge variant="neutral">{{ $facility['nama_kategori'] }}</x-badge>
                                <h3 class="font-body text-base font-bold text-navy mt-2">{{ $facility['nama_lokasi'] }}</h3>
                                <p class="font-body text-xs text-ink-muted mt-1">{{ $facility['alamat_lokasi'] }}</p>
                            </div>
                            <span class="font-label text-xs font-semibold uppercase text-sinjai-green-ink">
                                {{ $facility['tarif_count'] > 0 ? $facility['tarif_count'].' skema tarif aktif' : 'Tarif sesuai ketentuan' }}
                            </span>
                        </x-card>
                    @empty
                        <div class="sm:col-span-2">
                            <x-empty-state title="Daftar Fasilitas Belum Tersedia" description="Gagal memuat lokasi sarana olahraga. Muat ulang halaman nanti." icon="stadium" />
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-14 lg:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 sm:mb-8">
            <h2 class="font-headline text-3xl sm:text-4xl font-bold text-navy">Berita &amp; Kegiatan</h2>
            <x-button :href="route('posts.index')" variant="secondary" class="w-full sm:w-auto">
                <span>Semua Berita</span>
                <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
            </x-button>
        </div>

        @if(isset($latestPosts) && $latestPosts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                @foreach($latestPosts as $post)
                    <x-card class="overflow-hidden flex flex-col">
                        <a href="{{ route('posts.show', $post) }}" tabindex="-1" aria-hidden="true" class="block bg-surface-low border-b border-outline">
                            @if($post->featured_image)
                                <img
                                    src="{{ $post->featured_image }}"
                                    alt=""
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
                        <div class="p-4 sm:p-5 flex flex-col flex-1 gap-2">
                            @if($post->published_at)
                                <time datetime="{{ $post->published_at->toDateString() }}" class="font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    {{ $post->published_at->locale('id')->translatedFormat('d F Y') }}
                                </time>
                            @endif
                            <h3 class="font-body text-base font-bold text-navy leading-snug">
                                <a href="{{ route('posts.show', $post) }}" class="hover:text-accent-dark transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            @if($post->excerpt)
                                <p class="font-body text-sm text-ink-muted line-clamp-3">{{ $post->excerpt }}</p>
                            @endif
                        </div>
                    </x-card>
                @endforeach
            </div>
        @else
            <x-empty-state
                title="Berita Belum Tersedia"
                description="Belum ada berita terbit. Cek kembali nanti."
                icon="article"
            />
        @endif
    </section>
</x-layouts.app>
