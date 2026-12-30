<x-layouts.app
    title="Pembinaan & TC"
    description="Program pemusatan latihan (TC) serta direktori publik pelatih dan wasit berlisensi Kabupaten Sinjai."
    :api-status="$apiStatus"
    :api-error="$apiError"
>
    <x-page-header
        title="Pembinaan & TC"
        description="Sentra pembinaan atlet serta direktori pelatih dan wasit."
        breadcrumb="Pembinaan & TC"
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10">
        <div class="mb-10 sm:mb-12">
            <h2 class="font-headline text-3xl font-bold text-navy mb-2">Pembinaan &amp; Capaian Cabang Olahraga</h2>
            <p class="font-body text-sm text-ink-muted mb-6">Sorotan prestasi dan turnamen binaan Dispora Sinjai tahun 2026.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                @foreach($trainingCenters as $tc)
                    <x-card class="overflow-hidden flex flex-col">
                        <img
                            src="{{ $tc['image'] }}"
                            alt="{{ $tc['alt'] }}"
                            width="{{ $tc['width'] }}"
                            height="{{ $tc['height'] }}"
                            class="w-full aspect-[4/3] object-cover {{ $tc['position'] ?? 'object-center' }}"
                            loading="lazy"
                        >
                        <div class="p-4 sm:p-5 flex flex-col gap-2 flex-1">
                            <h3 class="font-body text-lg font-bold text-navy">{{ $tc['title'] }}</h3>
                            <p class="font-label text-xs uppercase text-ink-muted">{{ $tc['location'] }}</p>
                            <p class="font-body text-sm text-ink-muted mt-1">{{ $tc['description'] }}</p>
                            <p class="font-body text-xs text-ink-muted mt-auto pt-2">Foto: Humas Pemkab Sinjai</p>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>

        <div class="border-t border-outline pt-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-headline text-3xl font-bold text-navy">Direktori Publik Pelatih &amp; Wasit</h2>
                    <p class="font-body text-sm text-ink-muted mt-1">Data resmi Dispora Sinjai, tanpa nomor lisensi atau kontak pribadi.</p>
                </div>

                <nav class="flex sm:inline-flex w-full sm:w-auto rounded border border-outline bg-white p-1" aria-label="Pilih peran tenaga keolahragaan">
                    <a
                        href="{{ route('coaching.index', array_merge(request()->except('page'), ['peran' => 'pelatih'])) }}"
                        @if($role === 'pelatih') aria-current="page" @endif
                        class="flex-1 sm:flex-none inline-flex items-center justify-center min-h-11 px-4 rounded-sm font-body text-sm font-bold transition-colors {{ $role === 'pelatih' ? 'bg-navy text-white' : 'text-ink-muted hover:text-navy' }}"
                    >
                        Pelatih
                    </a>
                    <a
                        href="{{ route('coaching.index', array_merge(request()->except('page'), ['peran' => 'wasit'])) }}"
                        @if($role === 'wasit') aria-current="page" @endif
                        class="flex-1 sm:flex-none inline-flex items-center justify-center min-h-11 px-4 rounded-sm font-body text-sm font-bold transition-colors {{ $role === 'wasit' ? 'bg-navy text-white' : 'text-ink-muted hover:text-navy' }}"
                    >
                        Wasit
                    </a>
                </nav>
            </div>

            <x-card class="p-4 sm:p-5 mb-6">
                <form method="GET" action="{{ route('coaching.index') }}" data-prevent-double-submit class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4 items-end">
                    <input type="hidden" name="peran" value="{{ $role }}">

                    <div class="sm:col-span-6 lg:col-span-4">
                        <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Nama {{ ucfirst($role) }}</label>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $filters['q'] }}"
                            placeholder="Contoh: Budi, Rahmat, Sri"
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
                                    {{ $sport['nama_cabor'] ?? '-' }}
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
                            <x-button :href="route('coaching.index', ['peran' => $role])" variant="secondary" class="whitespace-nowrap">Reset</x-button>
                        @endif
                    </div>
                </form>
            </x-card>

            @if(count($officials) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                    @foreach($officials as $person)
                        @php
                            $name = trim((string) ($person['nama_lengkap'] ?? ucfirst($role)));
                            $parts = preg_split('/\s+/', $name) ?: [];
                            $initials = mb_strtoupper(mb_substr($parts[0] ?? 'P', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
                            $genderLabel = ($person['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : 'Laki-laki';
                            $licenses = is_array($person['lisensi'] ?? null) ? $person['lisensi'] : [];
                        @endphp
                        <x-card class="p-4 sm:p-5 flex flex-col gap-4">
                            <div class="flex items-start gap-3.5">
                                @if(! empty($person['foto_url']))
                                    <img
                                        src="{{ $person['foto_url'] }}"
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
                                    <h3 class="font-body text-base font-bold text-navy leading-snug break-words">{{ $name }}</h3>
                                    <p class="font-body text-xs text-ink-muted mt-0.5">{{ $person['nama_cabor'] ?? '-' }} • {{ $genderLabel }}</p>
                                    <p class="font-label text-[11px] uppercase text-ink-muted mt-1 tabular-nums">
                                        {{ (int) ($person['jumlah_penugasan'] ?? 0) }} penugasan tercatat
                                    </p>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-outline flex flex-col gap-2">
                                <span class="font-label text-[11px] font-semibold uppercase tracking-wide text-ink-muted">Lisensi</span>
                                @forelse($licenses as $license)
                                    @php
                                        $status = (string) ($license['status_berlaku'] ?? '');
                                        $variant = $status === 'Berlaku' ? 'success' : 'warning';
                                    @endphp
                                    <div class="p-2.5 rounded bg-surface-low border border-outline flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="font-body text-xs font-bold text-ink">{{ $license['nama_lisensi'] ?? $license['jenis_lisensi'] ?? '-' }}</p>
                                            <p class="font-body text-[11px] text-ink-muted">
                                                {{ $license['tingkat'] ?? 'Tingkat tidak tercatat' }}
                                                @if(! empty($license['lembaga_penerbit']))
                                                    • {{ $license['lembaga_penerbit'] }}
                                                @endif
                                                @if(! empty($license['tahun_terbit']))
                                                    • {{ $license['tahun_terbit'] }}
                                                @endif
                                            </p>
                                        </div>
                                        @if($status !== '')
                                            <x-badge :variant="$variant" class="shrink-0 self-start sm:self-auto">{{ $status }}</x-badge>
                                        @endif
                                    </div>
                                @empty
                                    <p class="font-body text-xs text-ink-muted">Belum ada data lisensi.</p>
                                @endforelse
                            </div>
                        </x-card>
                    @endforeach
                </div>

                <x-pagination :pagination="$pagination" />
            @else
                @php
                    $hasFilter = $filters['q'] !== '' || $filters['id_cabor'] > 0 || $filters['jk'] !== '';
                    $emptyTitle = $hasFilter
                        ? 'Data '.ucfirst($role).' Tidak Ditemukan'
                        : 'Data '.ucfirst($role).' Belum Tersedia';
                    $emptyDescription = $hasFilter
                        ? 'Tidak ada '.strtolower($role).' yang cocok dengan filter ini. Ubah kata kunci atau reset filter.'
                        : 'Gagal memuat daftar '.strtolower($role).'. Muat ulang halaman nanti.';
                @endphp
                <x-empty-state
                    :title="$emptyTitle"
                    :description="$emptyDescription"
                    :icon="$hasFilter ? 'person_search' : 'badge'"
                >
                    @if($hasFilter)
                        <x-button :href="route('coaching.index', ['peran' => $role])" variant="secondary">Reset Filter</x-button>
                    @endif
                </x-empty-state>
            @endif
        </div>
    </section>
</x-layouts.app>
