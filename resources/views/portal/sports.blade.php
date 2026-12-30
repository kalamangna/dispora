<x-layouts.app
    title="Cabang Olahraga"
    description="Daftar cabang olahraga binaan KONI dan NPCI Kabupaten Sinjai beserta jumlah atlet, pelatih, wasit, dan klub."
    :api-status="$apiStatus"
    :api-error="$apiError"
>
    <x-page-header
        title="Cabang Olahraga"
        description="Cabor KONI dan NPCI beserta data klub dan personil."
        breadcrumb="Cabang Olahraga"
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
            <x-stat-card
                label="Total Cabor"
                :value="number_format($summary['total'], 0, ',', '.')"
                :sublabel="$summary['koni'].' KONI • '.$summary['npci'].' NPCI'"
                rule="navy"
            />
            <x-stat-card
                label="Klub Terdaftar"
                :value="number_format($summary['clubs'], 0, ',', '.')"
                rule="green"
            />
            <x-stat-card
                label="Entri Atlet per Cabor"
                :value="number_format($summary['athletes'], 0, ',', '.')"
                sublabel="Atlet lintas cabor dihitung di tiap cabang"
                rule="accent"
            />
            <x-stat-card
                label="Pelatih & Wasit"
                :value="number_format($summary['coaches'] + $summary['referees'], 0, ',', '.')"
                :sublabel="$summary['coaches'].' Pelatih • '.$summary['referees'].' Wasit'"
                rule="gold"
            />
        </div>

        <x-card class="p-4 sm:p-5 mb-6">
            <form method="GET" action="{{ route('sports.index') }}" data-prevent-double-submit class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4 items-end">
                <div class="sm:col-span-7 lg:col-span-6">
                    <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Cabang Olahraga</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Contoh: Futsal, Atletik, Menembak"
                        enterkeyhint="search"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy focus:ring-0"
                    >
                </div>

                <div class="sm:col-span-5 lg:col-span-3">
                    <label for="induk" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Induk Organisasi</label>
                    <select
                        id="induk"
                        name="induk"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy focus:ring-0"
                    >
                        <option value="">Semua Induk</option>
                        <option value="KONI" @selected($parentFilter === 'KONI')>KONI</option>
                        <option value="NPCI" @selected($parentFilter === 'NPCI')>NPCI</option>
                    </select>
                </div>

                <div class="sm:col-span-12 lg:col-span-3 flex gap-2">
                    <x-button type="submit" variant="primary" class="flex-1 whitespace-nowrap">
                        <span data-submit-label>Terapkan</span>
                    </x-button>
                    @if($search !== '' || $parentFilter !== '')
                        <x-button :href="route('sports.index')" variant="secondary" class="whitespace-nowrap">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if(count($sports) > 0)
            @if($search !== '' || $parentFilter !== '')
                <p class="font-body text-sm text-ink-muted mb-4" role="status">
                    Menampilkan <span class="font-bold text-navy tabular-nums">{{ count($sports) }}</span> cabang olahraga.
                </p>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($sports as $sport)
                    @php
                        $isNpci = strtoupper((string) ($sport['kategori_induk'] ?? '')) === 'NPCI';
                    @endphp
                    <x-card variant="top-rule" :rule="$isNpci ? 'green' : 'navy'" class="p-4 sm:p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="font-body text-lg font-bold text-navy leading-snug">{{ $sport['nama_cabor'] ?? '-' }}</h2>
                                <x-badge :variant="$isNpci ? 'success' : 'info'">{{ $sport['kategori_induk'] ?? '-' }}</x-badge>
                            </div>

                            <dl class="grid grid-cols-4 gap-1.5 sm:gap-2 mt-4 pt-4 border-t border-outline text-center">
                                <div>
                                    <dt class="font-label text-[11px] sm:text-xs uppercase text-ink-muted">Atlet</dt>
                                    <dd class="font-label text-sm sm:text-base font-bold text-navy tabular-nums mt-0.5">{{ number_format((int) ($sport['jumlah_atlet'] ?? 0), 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-[11px] sm:text-xs uppercase text-ink-muted">Pelatih</dt>
                                    <dd class="font-label text-sm sm:text-base font-bold text-navy tabular-nums mt-0.5">{{ number_format((int) ($sport['jumlah_pelatih'] ?? 0), 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-[11px] sm:text-xs uppercase text-ink-muted">Wasit</dt>
                                    <dd class="font-label text-sm sm:text-base font-bold text-navy tabular-nums mt-0.5">{{ number_format((int) ($sport['jumlah_wasit'] ?? 0), 0, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="font-label text-[11px] sm:text-xs uppercase text-ink-muted">Klub</dt>
                                    <dd class="font-label text-sm sm:text-base font-bold text-navy tabular-nums mt-0.5">{{ number_format((int) ($sport['jumlah_klub'] ?? 0), 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="pt-3 border-t border-outline flex flex-wrap items-center justify-between gap-2">
                            <a
                                href="{{ route('athletes.index', ['id_cabor' => $sport['id_cabor'] ?? null]) }}"
                                aria-label="Lihat atlet {{ $sport['nama_cabor'] ?? 'cabang ini' }}"
                                class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-accent-dark hover:text-navy transition-colors"
                            >
                                <span>Lihat Atlet</span>
                                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                            </a>
                            <a
                                href="{{ route('coaching.index', ['id_cabor' => $sport['id_cabor'] ?? null]) }}"
                                aria-label="Lihat pelatih dan wasit {{ $sport['nama_cabor'] ?? 'cabang ini' }}"
                                class="inline-flex items-center min-h-11 px-2 -mr-2 font-body text-xs font-bold text-ink-muted hover:text-navy transition-colors whitespace-nowrap"
                            >
                                Pelatih &amp; Wasit
                            </a>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @else
            @php
                $hasFilter = $search !== '' || $parentFilter !== '';
                $emptyTitle = $hasFilter ? 'Cabang Olahraga Tidak Ditemukan' : 'Data Cabang Olahraga Belum Tersedia';
                $emptyDescription = $hasFilter
                    ? 'Tidak ada cabang olahraga yang cocok dengan filter saat ini. Ubah kata kunci atau tampilkan semua cabor.'
                    : 'Daftar cabang olahraga sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi.';
            @endphp
            <x-empty-state
                :title="$emptyTitle"
                :description="$emptyDescription"
                :icon="$hasFilter ? 'search_off' : 'emoji_events'"
            >
                @if($hasFilter)
                    <x-button :href="route('sports.index')" variant="secondary">Tampilkan Semua Cabor</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.app>
