@php
    $contactAddress = ($settings['contact_address'] ?? '') !== '' ? $settings['contact_address'] : \App\Models\SiteSetting::DEFAULT_ADDRESS;
    $contactPhone = $settings['contact_phone'] ?? '';
    $contactTelHref = \App\Models\SiteSetting::telHref($contactPhone);
    $contactWhatsapp = $settings['contact_whatsapp'] ?? '';
    $contactWaUrl = \App\Models\SiteSetting::whatsappUrl($contactWhatsapp);
    $contactEmail = $settings['contact_email'] ?? '';
    $contactHours = $settings['contact_hours'] ?? '';
    $ppidPortalUrl = \App\Models\SiteSetting::safeUrl(
        ($settings['ppid_portal_url'] ?? '') !== '' ? $settings['ppid_portal_url'] : \App\Models\SiteSetting::DEFAULT_PPID_PORTAL_URL
    );
    $sp4nLaporUrl = \App\Models\SiteSetting::safeUrl(
        ($settings['sp4n_lapor_url'] ?? '') !== '' ? $settings['sp4n_lapor_url'] : \App\Models\SiteSetting::DEFAULT_SP4N_LAPOR_URL
    );
    $skmUrl = \App\Models\SiteSetting::safeUrl($settings['skm_url'] ?? null);
    $hasActiveFilter = $activeCategory !== '' || $activeYear !== null || $search !== '';
    $totalPublished = array_sum($categoryCounts);
@endphp

<x-layouts.app
    title="PPID Pelaksana"
    description="Profil PPID Pelaksana, tata cara permohonan informasi publik, dan Daftar Informasi Publik (DIP) Dinas Pemuda dan Olahraga Kabupaten Sinjai."
>
    <x-page-header
        title="PPID Pelaksana"
        description="Daftar Informasi Publik dan layanan permohonan."
        breadcrumb="PPID"
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10 flex flex-col gap-8 sm:gap-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach($categories as $key => $label)
                <x-stat-card
                    :label="$label"
                    :value="number_format($categoryCounts[$key] ?? 0, 0, ',', '.')"
                    :sublabel="$categoryDescriptions[$key] ?? null"
                    :rule="$categoryRules[$key] ?? 'navy'"
                />
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
            <x-card variant="top-rule" rule="navy" class="lg:col-span-7 p-5 sm:p-8 flex flex-col gap-4">
                <h2 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Tata Cara Permohonan Informasi</h2>
                <ol class="flex flex-col gap-3 list-decimal pl-5 font-body text-sm text-ink-muted">
                    <li>
                        <strong class="text-navy">Ajukan permohonan daring.</strong> Isi formulir tanpa unggah KTP. Masukkan email atau nomor WhatsApp aktif.
                    </li>
                    <li>
                        <strong class="text-navy">Simpan nomor tiket.</strong> Anda menerima kode tiket <span class="font-label text-xs font-semibold text-navy">PPID-{{ now()->year }}-XXXXXX</span> dengan batas tanggapan 10 hari kerja.
                    </li>
                    <li>
                        <strong class="text-navy">Lacak dan unduh tanggapan.</strong> Periksa status atau unduh berkas jawaban PDF lewat halaman Lacak Permohonan memakai nomor tiket dan kontak yang sama.
                    </li>
                    <li>
                        <strong class="text-navy">Ajukan keberatan bila perlu.</strong> Jika petugas menolak permohonan, tanggapan tidak sesuai, atau melewati 10 hari kerja, ajukan keberatan ke Atasan PPID (batas 30 hari kerja).
                    </li>
                </ol>
            </x-card>

            <x-card variant="top-rule" rule="green" class="lg:col-span-5 p-5 sm:p-6 flex flex-col gap-4">
                <h2 class="font-headline text-xl sm:text-2xl font-bold text-navy">Layanan Informasi PPID</h2>
                <address class="not-italic font-body text-sm text-ink-muted flex flex-col gap-2.5">
                    <p class="inline-flex items-start gap-2">
                        <span class="material-symbols-outlined text-lg text-navy shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                        <span class="min-w-0">{{ $contactAddress }}</span>
                    </p>
                    @if($contactHours !== '')
                        <p class="inline-flex items-start gap-2">
                            <span class="material-symbols-outlined text-lg text-navy shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                            <span class="min-w-0">{{ $contactHours }}</span>
                        </p>
                    @endif
                    @if($contactTelHref !== null)
                        <a href="{{ $contactTelHref }}" class="inline-flex items-start lg:items-center gap-2 min-h-11 lg:min-h-0 w-fit max-w-full font-bold text-navy hover:text-accent-dark transition-colors tabular-nums">
                            <span class="material-symbols-outlined text-lg shrink-0 mt-0.5 lg:mt-0" aria-hidden="true">call</span>
                            <span class="min-w-0 break-words">{{ $contactPhone }}</span>
                        </a>
                    @endif
                    @if($contactWaUrl !== null)
                        <a href="{{ $contactWaUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp PPID Dispora Sinjai {{ $contactWhatsapp }} (buka di tab baru)" class="inline-flex items-start lg:items-center gap-2 min-h-11 lg:min-h-0 w-fit max-w-full font-bold text-navy hover:text-accent-dark transition-colors tabular-nums">
                            <span class="material-symbols-outlined text-lg shrink-0 mt-0.5 lg:mt-0" aria-hidden="true">chat</span>
                            <span class="min-w-0 break-words">WhatsApp: {{ $contactWhatsapp }}</span>
                            <span class="material-symbols-outlined text-sm opacity-75 shrink-0 mt-1 lg:mt-0" aria-hidden="true">open_in_new</span>
                        </a>
                    @endif
                    @if($contactEmail !== '')
                        <a href="mailto:{{ $contactEmail }}" class="inline-flex items-start lg:items-center gap-2 min-h-11 lg:min-h-0 w-fit font-bold text-navy hover:text-accent-dark transition-colors">
                            <span class="material-symbols-outlined text-lg shrink-0 mt-0.5 lg:mt-0" aria-hidden="true">mail</span>
                            <span class="min-w-0 break-all">{{ $contactEmail }}</span>
                        </a>
                    @endif
                </address>
                <div class="pt-3 border-t border-outline flex flex-col gap-2">
                    <x-button :href="route('ppid.requests.create')" variant="primary" class="w-full">
                        <span>Ajukan Permohonan Informasi</span>
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                    </x-button>
                    <x-button :href="route('ppid.requests.track')" variant="secondary" class="w-full">
                        <span>Lacak Status Permohonan</span>
                    </x-button>
                    <x-button :href="route('ppid.objections.create')" variant="secondary" class="w-full">
                        <span>Ajukan Keberatan Informasi</span>
                    </x-button>
                    @if($ppidPortalUrl !== null || $sp4nLaporUrl !== null || $skmUrl !== null)
                        <div class="pt-2 mt-1 border-t border-outline flex flex-col gap-0.5">
                            @if($ppidPortalUrl !== null)
                                <a href="{{ $ppidPortalUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between gap-2 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                                    <span>Portal PPID Utama Sinjai</span>
                                    <span class="material-symbols-outlined text-base shrink-0" aria-hidden="true">open_in_new</span>
                                </a>
                            @endif
                            @if($sp4nLaporUrl !== null)
                                <a href="{{ $sp4nLaporUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between gap-2 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                                    <span>Pengaduan SP4N-LAPOR!</span>
                                    <span class="material-symbols-outlined text-base shrink-0" aria-hidden="true">open_in_new</span>
                                </a>
                            @endif
                            @if($skmUrl !== null)
                                <a href="{{ $skmUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between gap-2 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                                    <span>Survei Kepuasan (SKM)</span>
                                    <span class="material-symbols-outlined text-base shrink-0" aria-hidden="true">open_in_new</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </x-card>
        </div>

        <div id="daftar-informasi-publik" class="border-t border-outline pt-8 sm:pt-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
                <div>
                    <h2 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Daftar Informasi Publik (DIP)</h2>
                    <p class="font-body text-sm text-ink-muted mt-1 tabular-nums" @if($hasActiveFilter) role="status" @endif>
                        @if($hasActiveFilter)
                            {{ number_format($documents->total(), 0, ',', '.') }} informasi sesuai filter.
                        @else
                            Total {{ number_format($totalPublished, 0, ',', '.') }} informasi.
                        @endif
                    </p>
                </div>
            </div>

            <nav aria-label="Filter kategori informasi publik" class="flex overflow-x-auto -mx-4 px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0 sm:flex-wrap sm:overflow-visible gap-2 mb-5">
                <a
                    href="{{ route('ppid.index', array_filter(['tahun' => $activeYear, 'q' => $search !== '' ? $search : null])) }}#daftar-informasi-publik"
                    @if($activeCategory === '') aria-current="page" @endif
                    class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeCategory === '' ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
                >
                    Semua
                </a>
                @foreach($categories as $key => $label)
                    <a
                        href="{{ route('ppid.index', array_filter(['kategori' => $key, 'tahun' => $activeYear, 'q' => $search !== '' ? $search : null])) }}#daftar-informasi-publik"
                        @if($activeCategory === $key) aria-current="page" @endif
                        class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeCategory === $key ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <x-card class="p-4 mb-5 sm:mb-6">
                <form method="GET" action="{{ route('ppid.index') }}#daftar-informasi-publik" data-prevent-double-submit class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    @if($activeCategory !== '')
                        <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                    @endif
                    <div class="sm:col-span-8 lg:col-span-5">
                        <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Dokumen</label>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            enterkeyhint="search"
                            placeholder="Contoh: LKJ, SK PPID, Sekretariat"
                            class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                        >
                    </div>
                    <div class="sm:col-span-4 lg:col-span-3">
                        <label for="tahun" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Tahun</label>
                        <select
                            id="tahun"
                            name="tahun"
                            class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                        >
                            <option value="">Semua Tahun</option>
                            @foreach($years as $yearOption)
                                <option value="{{ $yearOption }}" @selected($activeYear === (int) $yearOption)>{{ $yearOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-12 lg:col-span-4 flex gap-2">
                        <x-button type="submit" variant="primary" class="flex-1 whitespace-nowrap">
                            <span data-submit-label data-loading-label="Mencari...">Tampilkan</span>
                        </x-button>
                        @if($hasActiveFilter)
                            <x-button :href="route('ppid.index').'#daftar-informasi-publik'" variant="secondary" class="flex-1 whitespace-nowrap">Reset</x-button>
                        @endif
                    </div>
                </form>
            </x-card>

            @if($documents->count() > 0)
                <div class="md:hidden flex flex-col gap-3">
                    @foreach($documents as $doc)
                        @php
                            $fileUrl = $doc->publicFileUrl();
                            $externalUrl = $doc->safeExternalUrl();
                            $sizeLabel = $doc->formattedFileSize();
                        @endphp
                        <x-card class="p-4 flex flex-col gap-3">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-body text-sm font-bold text-navy leading-snug min-w-0">{{ $doc->title }}</h3>
                                <x-badge :variant="$doc->categoryBadge()" class="shrink-0">{{ $doc->categoryLabel() }}</x-badge>
                            </div>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 font-label text-[11px] text-ink-muted tabular-nums">
                                @if($doc->year)
                                    <span>Tahun {{ $doc->year }}</span>
                                @endif
                                @if($doc->document_number)
                                    <span>No. {{ $doc->document_number }}</span>
                                @endif
                                @if($doc->responsible_unit)
                                    <span class="font-body">{{ $doc->responsible_unit }}</span>
                                @endif
                            </div>
                            @if($doc->description)
                                <p class="font-body text-xs text-ink-muted text-pretty">
                                    @if($doc->isExempt())
                                        <span class="font-bold text-danger-ink">Dasar pengecualian:</span>
                                    @endif
                                    {{ $doc->description }}
                                </p>
                            @endif
                            @if($doc->isExempt())
                                <p class="font-label text-[11px] uppercase tracking-wide text-danger-ink pt-2 border-t border-outline">
                                    Tertutup, tidak tersedia untuk diunduh
                                </p>
                            @elseif($fileUrl || $externalUrl)
                                <div class="flex flex-col sm:flex-row gap-2 pt-3 border-t border-outline">
                                    @if($fileUrl)
                                        <x-button :href="$fileUrl" target="_blank" rel="noopener noreferrer" variant="primary" class="w-full sm:flex-1 text-xs">
                                            <span class="material-symbols-outlined text-base" aria-hidden="true">download</span>
                                            <span>Unduh PDF{{ $sizeLabel ? ' ('.$sizeLabel.')' : '' }}</span>
                                        </x-button>
                                    @endif
                                    @if($externalUrl)
                                        <x-button :href="$externalUrl" target="_blank" rel="noopener noreferrer" variant="secondary" class="w-full sm:flex-1 text-xs">
                                            <span>Buka Tautan</span>
                                            <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                                        </x-button>
                                    @endif
                                </div>
                            @else
                                <p class="font-body text-xs text-ink-muted pt-2 border-t border-outline">
                                    Belum ada berkas.
                                </p>
                            @endif
                        </x-card>
                    @endforeach
                </div>

                <x-card class="hidden md:block overflow-hidden min-w-0">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-low border-b border-outline">
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Informasi / Dokumen</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Kategori</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Tahun</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Unit Pengolah</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Akses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline">
                                @foreach($documents as $doc)
                                    @php
                                        $fileUrl = $doc->publicFileUrl();
                                        $externalUrl = $doc->safeExternalUrl();
                                        $sizeLabel = $doc->formattedFileSize();
                                    @endphp
                                    <tr class="hover:bg-surface/60 align-top">
                                        <td class="px-4 py-3">
                                            <p class="font-body text-sm font-bold text-navy">{{ $doc->title }}</p>
                                            @if($doc->document_number)
                                                <p class="font-label text-[11px] text-ink-muted mt-0.5 tabular-nums">No. {{ $doc->document_number }}</p>
                                            @endif
                                            @if($doc->description)
                                                <p class="font-body text-xs text-ink-muted mt-1 max-w-md text-pretty">
                                                    @if($doc->isExempt())
                                                        <span class="font-bold text-danger-ink">Dasar pengecualian:</span>
                                                    @endif
                                                    {{ $doc->description }}
                                                </p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <x-badge :variant="$doc->categoryBadge()">{{ $doc->categoryLabel() }}</x-badge>
                                        </td>
                                        <td class="px-4 py-3 font-label text-sm text-ink-muted whitespace-nowrap tabular-nums">
                                            {{ $doc->year ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 font-body text-sm text-ink-muted">
                                            {{ $doc->responsible_unit ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            @if($doc->isExempt())
                                                <span class="font-label text-[11px] uppercase tracking-wide text-danger-ink">Tertutup</span>
                                            @else
                                                <div class="inline-flex items-center justify-end gap-2">
                                                    @if($fileUrl)
                                                        <a
                                                            href="{{ $fileUrl }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            aria-label="Unduh PDF {{ $doc->title }}{{ $sizeLabel ? ' ('.$sizeLabel.')' : '' }} (buka di tab baru)"
                                                            class="inline-flex items-center gap-1.5 min-h-11 px-3 rounded border border-navy bg-navy text-white hover:bg-navy-container font-body text-xs font-bold transition-colors tabular-nums"
                                                        >
                                                            <span class="material-symbols-outlined text-base" aria-hidden="true">download</span>
                                                            <span>PDF{{ $sizeLabel ? ' ('.$sizeLabel.')' : '' }}</span>
                                                        </a>
                                                    @endif
                                                    @if($externalUrl)
                                                        <a
                                                            href="{{ $externalUrl }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            aria-label="Buka tautan {{ $doc->title }} (buka di tab baru)"
                                                            class="inline-flex items-center gap-1 min-h-11 px-3 rounded border border-outline bg-white text-navy hover:bg-surface-mid hover:border-navy font-body text-xs font-bold transition-colors"
                                                        >
                                                            <span>Tautan</span>
                                                            <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                                                        </a>
                                                    @endif
                                                    @if(! $fileUrl && ! $externalUrl)
                                                        <span class="font-body text-xs text-ink-muted">Belum ada berkas</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>

                <div class="mt-6">
                    <x-pagination :pagination="['page' => $documents->currentPage(), 'total_pages' => $documents->lastPage(), 'total' => $documents->total()]" />
                </div>
            @else
                <x-empty-state
                    :title="$hasActiveFilter ? 'Dokumen Tidak Ditemukan' : 'Daftar Informasi Publik Belum Terisi'"
                    :description="$hasActiveFilter ? 'Tidak ada informasi sesuai filter ini.' : ($archivePages->count() > 0 ? 'Belum ada entri Daftar Informasi Publik. Arsip dokumen tersedia di bawah.' : 'Belum ada dokumen terbit di Daftar Informasi Publik.')"
                    :icon="$hasActiveFilter ? 'search_off' : 'inventory_2'"
                >
                    @if($hasActiveFilter)
                        <x-button :href="route('ppid.index').'#daftar-informasi-publik'" variant="secondary">Tampilkan Semua Dokumen</x-button>
                    @endif
                </x-empty-state>
            @endif
        </div>

        <div id="laporan-layanan-informasi" class="border-t border-outline pt-8 sm:pt-10 flex flex-col gap-4">
            <div>
                <h2 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Laporan Layanan Informasi</h2>
                <p class="font-body text-sm text-ink-muted mt-1">Rekap tahunan permohonan dan keberatan tanpa data pribadi.</p>
            </div>

            @if(count($serviceSummary) > 0)
                <div class="md:hidden flex flex-col gap-3">
                    @foreach($serviceSummary as $row)
                        <x-card class="p-4 flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-outline">
                                <span class="font-label text-sm font-bold text-navy tabular-nums">Tahun {{ $row['year'] }}</span>
                                <span class="font-label text-xs font-semibold text-ink-muted tabular-nums">{{ number_format($row['total'], 0, ',', '.') }} masuk</span>
                            </div>
                            <dl class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                                <div>
                                    <dt class="font-label text-[11px] uppercase tracking-wide text-ink-muted">Dalam Proses</dt>
                                    <dd class="font-label font-bold text-ink mt-0.5 tabular-nums">{{ number_format($row['open'], 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-[11px] uppercase tracking-wide text-ink-muted">Selesai</dt>
                                    <dd class="font-label font-bold text-sinjai-green-ink mt-0.5 tabular-nums">{{ number_format($row['completed'], 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-[11px] uppercase tracking-wide text-ink-muted">Ditolak</dt>
                                    <dd class="font-label font-bold text-danger-ink mt-0.5 tabular-nums">{{ number_format($row['rejected'], 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-[11px] uppercase tracking-wide text-ink-muted">Keberatan</dt>
                                    <dd class="font-label font-bold text-navy mt-0.5 tabular-nums">{{ number_format($row['objections'], 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </x-card>
                    @endforeach
                </div>

                <x-card class="hidden md:block overflow-hidden min-w-0">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <caption class="sr-only">Rekap tahunan permohonan dan keberatan layanan informasi publik PPID Dispora Sinjai</caption>
                            <thead>
                                <tr class="bg-surface-low border-b border-outline">
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Tahun</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Masuk</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Dalam Proses</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Selesai</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Ditolak</th>
                                    <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Keberatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline">
                                @foreach($serviceSummary as $row)
                                    <tr class="hover:bg-surface/60">
                                        <th scope="row" class="px-4 py-3 font-label text-sm font-bold text-navy tabular-nums whitespace-nowrap">{{ $row['year'] }}</th>
                                        <td class="px-4 py-3 font-label text-sm text-ink text-right tabular-nums whitespace-nowrap">{{ number_format($row['total'], 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 font-label text-sm text-ink-muted text-right tabular-nums whitespace-nowrap">{{ number_format($row['open'], 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 font-label text-sm text-sinjai-green-ink font-semibold text-right tabular-nums whitespace-nowrap">{{ number_format($row['completed'], 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 font-label text-sm text-danger-ink text-right tabular-nums whitespace-nowrap">{{ number_format($row['rejected'], 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 font-label text-sm text-navy font-semibold text-right tabular-nums whitespace-nowrap">{{ number_format($row['objections'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            @else
                <x-card variant="tinted" class="p-4 sm:p-5">
                    <p class="font-body text-sm text-ink-muted">Belum ada permohonan informasi masuk.</p>
                </x-card>
            @endif
        </div>

        @if($archivePages->count() > 0)
            <div class="border-t border-outline pt-8 sm:pt-10 flex flex-col gap-5 sm:gap-6">
                <div>
                    <h2 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Arsip Dokumen</h2>
                    <p class="font-body text-xs text-ink-muted mt-1">Tautan Google Drive terbuka di tab baru.</p>
                </div>
                @foreach($archivePages as $page)
                    <x-card variant="top-rule" rule="green" class="p-4 sm:p-8 min-w-0">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-outline">
                            <h3 class="font-headline text-xl sm:text-2xl font-bold text-navy">{{ $page->title }}</h3>
                            @if($page->updated_at_source)
                                <span class="font-label text-xs uppercase text-ink-muted">
                                    Diperbarui {{ $page->updated_at_source->locale('id')->translatedFormat('d F Y') }}
                                </span>
                            @endif
                        </div>

                        <div class="editorial-body break-words">
                            {!! $page->body !!}
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
