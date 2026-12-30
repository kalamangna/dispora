<x-layouts.app
    title="Direktori Atlet"
    description="Direktori publik atlet Kabupaten Sinjai berisi nama, jenis kelamin, cabang olahraga, dan ringkasan medali tanpa data pribadi sensitif."
    :api-status="$apiStatus"
    :api-error="$apiError"
>
    <x-page-header
        title="Direktori Atlet"
        description="Daftar atlet per cabor beserta ringkasan medali."
        breadcrumb="Direktori Atlet"
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10">
        @if($uniqueAthletes !== null && isset($pagination['total']))
            <div class="mb-5 sm:mb-6 p-3.5 sm:p-4 rounded-md bg-surface-mid border border-outline flex items-start gap-3">
                <span class="material-symbols-outlined text-navy text-xl shrink-0 mt-0.5" aria-hidden="true">info</span>
                <p class="font-body text-sm text-ink">
                    Ringkasan statistik mencatat <strong class="tabular-nums">{{ number_format((int) $uniqueAthletes, 0, ',', '.') }} atlet unik</strong>, sedangkan direktori ini menampilkan
                    <strong class="tabular-nums">{{ number_format((int) $pagination['total'], 0, ',', '.') }} entri</strong> sesuai filter (seorang atlet dapat tercatat pada lebih dari satu cabang olahraga).
                </p>
            </div>
        @endif

        <x-card class="p-4 sm:p-5 mb-6">
            <form method="GET" action="{{ route('athletes.index') }}" data-prevent-double-submit class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4 items-end">
                <div class="sm:col-span-6 lg:col-span-4">
                    <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Nama Atlet</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $filters['q'] }}"
                        placeholder="Contoh: Andi, Ahmad, Nur"
                        enterkeyhint="search"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy focus:ring-0"
                    >
                </div>

                <div class="sm:col-span-6 lg:col-span-3">
                    <label for="id_cabor" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cabang Olahraga</label>
                    <select
                        id="id_cabor"
                        name="id_cabor"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy focus:ring-0"
                    >
                        <option value="">Semua Cabang Olahraga</option>
                        @foreach($sports as $sport)
                            <option value="{{ $sport['id_cabor'] ?? '' }}" @selected($filters['id_cabor'] === (int) ($sport['id_cabor'] ?? 0))>
                                {{ $sport['nama_cabor'] ?? '-' }} ({{ $sport['kategori_induk'] ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-5 lg:col-span-2">
                    <label for="jk" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Jenis Kelamin</label>
                    <select
                        id="jk"
                        name="jk"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy focus:ring-0"
                    >
                        <option value="">Semua</option>
                        <option value="L" @selected($filters['jk'] === 'L')>Laki-laki</option>
                        <option value="P" @selected($filters['jk'] === 'P')>Perempuan</option>
                    </select>
                </div>

                <div class="sm:col-span-7 lg:col-span-3 flex gap-2">
                    <x-button type="submit" variant="primary" class="flex-1 whitespace-nowrap">
                        <span data-submit-label>Terapkan</span>
                    </x-button>
                    @if($filters['q'] !== '' || $filters['id_cabor'] > 0 || $filters['jk'] !== '')
                        <x-button :href="route('athletes.index')" variant="secondary" class="whitespace-nowrap">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if(count($athletes) > 0)
            <p class="font-body text-xs text-ink-muted mb-4">Demi privasi, direktori ini tidak menampilkan NIK, alamat, kontak, atau tanggal lahir.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                @foreach($athletes as $athlete)
                    @php
                        $name = trim((string) ($athlete['nama_lengkap'] ?? 'Atlet'));
                        $parts = preg_split('/\s+/', $name) ?: [];
                        $initials = mb_strtoupper(mb_substr($parts[0] ?? 'A', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
                        $medals = $athlete['ringkasan_medali'] ?? [];
                        $genderLabel = ($athlete['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : 'Laki-laki';
                    @endphp
                    <x-card class="p-4 sm:p-5 flex flex-col justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            @if(! empty($athlete['foto_url']))
                                <img
                                    src="{{ $athlete['foto_url'] }}"
                                    alt="Foto {{ $name }}"
                                    width="56"
                                    height="56"
                                    data-fallback-initials
                                    class="w-14 h-14 rounded object-cover border border-outline shrink-0 bg-surface-low"
                                    loading="lazy"
                                >
                                <div data-avatar-fallback class="hidden w-14 h-14 rounded bg-navy text-white font-headline font-bold text-lg items-center justify-center shrink-0" aria-hidden="true">
                                    {{ $initials }}
                                </div>
                            @else
                                <div class="w-14 h-14 rounded bg-navy text-white font-headline font-bold text-lg flex items-center justify-center shrink-0" aria-hidden="true">
                                    {{ $initials }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h2 class="font-body text-base font-bold text-navy leading-snug break-words">{{ $name }}</h2>
                                <p class="font-body text-xs text-ink-muted mt-0.5">{{ $athlete['nama_cabor'] ?? '-' }} • {{ $genderLabel }}</p>
                                <div class="mt-2">
                                    <x-badge :variant="($athlete['kategori_induk'] ?? '') === 'NPCI' ? 'success' : 'info'">
                                        {{ $athlete['kategori_induk'] ?? 'KONI' }}
                                    </x-badge>
                                </div>
                            </div>
                        </div>

                        <dl class="grid grid-cols-4 gap-1 sm:gap-2 pt-3 border-t border-outline text-center">
                            <div class="min-w-0">
                                <dt class="font-label text-[11px] uppercase tracking-tight sm:tracking-normal text-ink-muted truncate">Emas</dt>
                                <dd class="font-label text-sm font-bold text-gold-ink tabular-nums">{{ (int) ($medals['emas'] ?? 0) }}</dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="font-label text-[11px] uppercase tracking-tight sm:tracking-normal text-ink-muted truncate">Perak</dt>
                                <dd class="font-label text-sm font-bold text-ink tabular-nums">{{ (int) ($medals['perak'] ?? 0) }}</dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="font-label text-[11px] uppercase tracking-tight sm:tracking-normal text-ink-muted truncate">Perunggu</dt>
                                <dd class="font-label text-sm font-bold text-accent-ink tabular-nums">{{ (int) ($medals['perunggu'] ?? 0) }}</dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="font-label text-[11px] uppercase tracking-tight sm:tracking-normal text-ink-muted truncate">Event</dt>
                                <dd class="font-label text-sm font-bold text-navy tabular-nums">{{ (int) ($medals['total_partisipasi'] ?? 0) }}</dd>
                            </div>
                        </dl>
                    </x-card>
                @endforeach
            </div>

            <x-pagination :pagination="$pagination" />
        @else
            @php
                $hasFilter = $filters['q'] !== '' || $filters['id_cabor'] > 0 || $filters['jk'] !== '';
                $emptyTitle = $hasFilter ? 'Atlet Tidak Ditemukan' : 'Data Atlet Belum Tersedia';
                $emptyDescription = $hasFilter
                    ? 'Tidak ada atlet yang cocok dengan filter saat ini. Ubah kata kunci atau reset filter.'
                    : 'Daftar atlet sementara tidak dapat dimuat. Muat ulang halaman beberapa saat lagi.';
            @endphp
            <x-empty-state
                :title="$emptyTitle"
                :description="$emptyDescription"
                :icon="$hasFilter ? 'person_search' : 'groups'"
            >
                @if($hasFilter)
                    <x-button :href="route('athletes.index')" variant="secondary">Reset Filter</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.app>
