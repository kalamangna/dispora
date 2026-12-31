<x-layouts.admin title="Permohonan Informasi PPID">
    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-4 sm:mb-5">
            <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">PPID Pelaksana</h1>
            <p class="font-body text-sm text-ink-muted mt-1 tabular-nums" @if($search !== '' || $activeStatus !== '' || $onlyObjections) role="status" @endif>
                @if($search !== '' || $activeStatus !== '' || $onlyObjections)
                    {{ number_format($requests->total(), 0, ',', '.') }} permohonan sesuai filter.
                @else
                    Total {{ number_format($requests->total(), 0, ',', '.') }} permohonan informasi publik.
                @endif
            </p>
        </div>

        <x-admin-ppid-tabs active="requests" :pending-count="$pendingCount" />

        <nav aria-label="Filter status permohonan" class="flex overflow-x-auto -mx-4 px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0 sm:flex-wrap sm:overflow-visible gap-2 mb-5">
            <a
                href="{{ route('admin.ppid.requests.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                @if($activeStatus === '' && ! $onlyObjections) aria-current="page" @endif
                class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeStatus === '' && ! $onlyObjections ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
            >
                Semua
            </a>
            @foreach($statuses as $key => $label)
                <a
                    href="{{ route('admin.ppid.requests.index', array_filter(['status' => $key, 'q' => $search !== '' ? $search : null])) }}"
                    @if($activeStatus === $key && ! $onlyObjections) aria-current="page" @endif
                    class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeStatus === $key && ! $onlyObjections ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
            <a
                href="{{ route('admin.ppid.requests.index', array_filter(['keberatan' => '1', 'q' => $search !== '' ? $search : null])) }}"
                @if($onlyObjections) aria-current="page" @endif
                class="inline-flex items-center gap-1.5 shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors tabular-nums {{ $onlyObjections ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
            >
                <span>Keberatan</span>
                @if($objectionCount > 0)
                    <span class="px-1.5 py-0.5 rounded-sm text-[11px] font-label {{ $onlyObjections ? 'bg-navy-container text-white' : 'bg-accent-soft text-accent-ink' }}">{{ $objectionCount }}</span>
                @endif
            </a>
        </nav>

        <x-card class="p-4 mb-5 sm:mb-6">
            <form method="GET" action="{{ route('admin.ppid.requests.index') }}" data-prevent-double-submit class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                @if($activeStatus !== '')
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                @endif
                @if($onlyObjections)
                    <input type="hidden" name="keberatan" value="1">
                @endif
                <div class="flex-1">
                    <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Permohonan</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        enterkeyhint="search"
                        placeholder="Contoh: PPID-{{ now()->year }}, Budi, anggaran"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                    >
                </div>
                <div class="flex gap-2">
                    <x-button type="submit" variant="primary" class="flex-1 sm:flex-none whitespace-nowrap">
                        <span data-submit-label data-loading-label="Mencari...">Cari</span>
                    </x-button>
                    @if($search !== '' || $activeStatus !== '' || $onlyObjections)
                        <x-button :href="route('admin.ppid.requests.index')" variant="secondary" class="flex-1 sm:flex-none whitespace-nowrap">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if($requests->count() > 0)
            <div class="md:hidden flex flex-col gap-3">
                @foreach($requests as $item)
                    <x-card class="p-4 flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.ppid.requests.show', $item->id) }}" class="font-label text-xs font-bold text-navy hover:text-accent-dark transition-colors tabular-nums">
                                    {{ $item->ticket_number }}
                                </a>
                                <p class="font-body text-sm font-bold text-ink mt-0.5">{{ $item->applicant_name }}</p>
                            </div>
                            <x-badge :variant="$item->statusBadge()" class="shrink-0">{{ $item->statusLabel() }}</x-badge>
                        </div>
                        <p class="font-body text-xs text-ink-muted line-clamp-2">{{ $item->information_detail }}</p>
                        <div class="flex flex-wrap items-center gap-2 font-label text-[11px] text-ink-muted tabular-nums">
                            <span>Tenggat: {{ $item->due_at?->locale('id')->translatedFormat('d M Y') }}</span>
                            @if($item->isOverdue())
                                <x-badge variant="danger">Lewat Tenggat</x-badge>
                            @elseif($item->isDueSoon())
                                <x-badge variant="warning">H-2 Tenggat</x-badge>
                            @endif
                            @if($item->hasObjection())
                                <x-badge :variant="$item->objectionStatusBadge()">Keberatan: {{ $item->objectionStatusLabel() }}</x-badge>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-outline">
                            <a
                                href="{{ route('admin.ppid.requests.show', $item->id) }}"
                                aria-label="Proses permohonan {{ $item->ticket_number }}"
                                class="flex-1 inline-flex items-center justify-center gap-1 min-h-11 px-3 rounded border border-outline bg-white font-body text-xs font-bold text-navy hover:bg-surface-mid transition-colors"
                            >
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                                <span>Proses</span>
                            </a>
                            <form method="POST" action="{{ route('admin.ppid.requests.destroy', $item->id) }}" data-prevent-double-submit data-confirm="Hapus permohonan &quot;{{ $item->ticket_number }}&quot;? Aksi ini menghapus data dan berkas balasan permanen.">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    aria-label="Hapus permohonan {{ $item->ticket_number }}"
                                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-danger/25 bg-danger-soft text-danger-ink hover:border-danger transition-colors cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <x-card class="hidden md:block overflow-hidden min-w-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-low border-b border-outline">
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Tiket &amp; Pemohon</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Rincian Informasi</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Tenggat</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Status</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach($requests as $item)
                                <tr class="hover:bg-surface/60 align-top">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.ppid.requests.show', $item->id) }}" class="font-label text-xs font-bold text-navy hover:text-accent-dark tabular-nums whitespace-nowrap">
                                            {{ $item->ticket_number }}
                                        </a>
                                        <p class="font-body text-sm font-bold text-ink mt-0.5 max-w-[220px] break-words">{{ $item->applicant_name }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-body text-xs text-ink-muted line-clamp-2 max-w-md">{{ $item->information_detail }}</p>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <p class="font-label text-xs text-ink-muted tabular-nums">{{ $item->due_at?->locale('id')->translatedFormat('d M Y') }}</p>
                                        @if($item->isOverdue())
                                            <x-badge variant="danger" class="mt-1">Lewat Tenggat</x-badge>
                                        @elseif($item->isDueSoon())
                                            <x-badge variant="warning" class="mt-1">H-2 Tenggat</x-badge>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex flex-col items-start gap-1">
                                            <x-badge :variant="$item->statusBadge()">{{ $item->statusLabel() }}</x-badge>
                                            @if($item->hasObjection())
                                                <x-badge :variant="$item->objectionStatusBadge()">Keberatan: {{ $item->objectionStatusLabel() }}</x-badge>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.ppid.requests.show', $item->id) }}"
                                                aria-label="Proses permohonan {{ $item->ticket_number }}"
                                                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors"
                                            >
                                                <span class="material-symbols-outlined text-lg" aria-hidden="true">edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('admin.ppid.requests.destroy', $item->id) }}" data-prevent-double-submit data-confirm="Hapus permohonan &quot;{{ $item->ticket_number }}&quot;? Aksi ini menghapus data dan berkas balasan permanen.">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    aria-label="Hapus permohonan {{ $item->ticket_number }}"
                                                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-danger/25 bg-danger-soft text-danger-ink hover:border-danger transition-colors cursor-pointer"
                                                >
                                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>

            <div class="mt-6">
                <x-pagination :pagination="['page' => $requests->currentPage(), 'total_pages' => $requests->lastPage(), 'total' => $requests->total()]" />
            </div>
        @else
            @php
                $hasFilter = $search !== '' || $activeStatus !== '' || $onlyObjections;
            @endphp
            <x-empty-state
                :title="$hasFilter ? 'Permohonan Tidak Ditemukan' : 'Belum Ada Permohonan Informasi'"
                :description="$hasFilter ? 'Tidak ada permohonan sesuai filter ini.' : 'Permohonan informasi dari warga tampil di sini.'"
                :icon="$hasFilter ? 'search_off' : 'description'"
            >
                @if($hasFilter)
                    <x-button :href="route('admin.ppid.requests.index')" variant="secondary">Tampilkan Semua Permohonan</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.admin>
