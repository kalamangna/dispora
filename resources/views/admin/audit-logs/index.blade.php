<x-layouts.admin title="Audit Log">
    @php
        $hasFilter = $activeModule !== '' || $activeAction !== '' || $search !== '';
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Audit Log</h1>
            <p class="font-body text-sm text-ink-muted mt-1 tabular-nums" @if($hasFilter) role="status" @endif>
                @if($hasFilter)
                    {{ number_format($logs->total(), 0, ',', '.') }} aktivitas sesuai filter.
                @else
                    {{ number_format($logs->total(), 0, ',', '.') }} catatan aktivitas. Sistem tidak mengizinkan perubahan atau penghapusan.
                @endif
            </p>
        </div>

        <x-card class="p-4 mb-5 sm:mb-6">
            <form method="GET" action="{{ route('admin.audit-logs.index') }}" data-prevent-double-submit class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-row gap-3 items-stretch sm:items-end">
                <div class="min-w-0 lg:w-48 lg:shrink-0">
                    <label for="modul" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Modul</label>
                    <select
                        id="modul"
                        name="modul"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                    >
                        <option value="">Semua Modul</option>
                        @foreach($modules as $key => $label)
                            <option value="{{ $key }}" @selected($activeModule === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 lg:w-40 lg:shrink-0">
                    <label for="aksi" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Aksi</label>
                    <select
                        id="aksi"
                        name="aksi"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                    >
                        <option value="">Semua Aksi</option>
                        @foreach($actions as $key => $label)
                            <option value="{{ $key }}" @selected($activeAction === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-0 sm:col-span-2 lg:flex-1">
                    <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Kata Kunci</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        enterkeyhint="search"
                        placeholder="Username, ringkasan, judul, atau IP"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                    >
                </div>

                <div class="sm:col-span-2 lg:shrink-0 flex gap-2">
                    <x-button type="submit" variant="primary" class="flex-1 lg:flex-none whitespace-nowrap">
                        <span data-submit-label data-loading-label="Memfilter...">Terapkan Filter</span>
                    </x-button>
                    @if($hasFilter)
                        <x-button :href="route('admin.audit-logs.index')" variant="secondary" class="flex-1 lg:flex-none whitespace-nowrap">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if($logs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:hidden gap-3">
                @foreach($logs as $log)
                    <x-card class="p-4 flex flex-col gap-2.5 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <p class="font-body text-sm font-bold text-navy break-words">{{ $log->actor_name ?: $log->actor_username }}</p>
                                @if($log->actor_name)
                                    <p class="font-label text-xs text-ink-muted truncate">{{ $log->actor_username }}</p>
                                @elseif($log->action === \App\Models\AuditLog::ACTION_LOGIN_FAILED)
                                    <p class="font-body text-[11px] text-ink-muted">Username percobaan</p>
                                @endif
                            </div>
                            <x-badge :variant="$log->actionBadge()" class="shrink-0">{{ $log->actionLabel() }}</x-badge>
                        </div>

                        <p class="font-body text-sm text-ink break-words flex-1">{{ $log->summary }}</p>

                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 pt-2 border-t border-outline font-label text-xs text-ink-muted">
                            <span class="font-semibold text-navy">{{ $log->moduleLabel() }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <span class="tabular-nums">{{ $log->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            @if($log->ip_address)
                                <span aria-hidden="true">&middot;</span>
                                <span class="tabular-nums">{{ $log->ip_address }}</span>
                            @endif
                        </div>
                        @if($log->user_agent)
                            <p class="font-body text-[11px] text-ink-muted break-words line-clamp-2">{{ $log->user_agent }}</p>
                        @endif
                    </x-card>
                @endforeach
            </div>

            <x-card class="hidden lg:block overflow-hidden min-w-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <caption class="sr-only">Daftar catatan aktivitas panel admin</caption>
                        <thead>
                            <tr class="bg-surface-low border-b border-outline">
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Waktu</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Pengguna</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Modul</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Aksi</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Ringkasan</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">IP / Peramban</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach($logs as $log)
                                <tr class="hover:bg-surface/60 align-top">
                                    <td class="px-4 py-3 font-label text-xs text-ink-muted whitespace-nowrap tabular-nums">
                                        {{ $log->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="px-4 py-3 max-w-44">
                                        <p class="font-body text-sm font-bold text-navy break-words">{{ $log->actor_name ?: $log->actor_username }}</p>
                                        @if($log->actor_name)
                                            <p class="font-label text-xs text-ink-muted truncate">{{ $log->actor_username }}</p>
                                        @elseif($log->action === \App\Models\AuditLog::ACTION_LOGIN_FAILED)
                                            <p class="font-body text-[11px] text-ink-muted">Username percobaan</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-body text-sm text-ink whitespace-nowrap">
                                        {{ $log->moduleLabel() }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <x-badge :variant="$log->actionBadge()">{{ $log->actionLabel() }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3 font-body text-sm text-ink max-w-md break-words">
                                        {{ $log->summary }}
                                    </td>
                                    <td class="px-4 py-3 max-w-44">
                                        <p class="font-label text-xs text-ink tabular-nums">
                                            @if($log->ip_address)
                                                {{ $log->ip_address }}
                                            @else
                                                <span aria-hidden="true">-</span><span class="sr-only">Tidak tercatat</span>
                                            @endif
                                        </p>
                                        @if($log->user_agent)
                                            <p class="font-body text-[11px] text-ink-muted truncate mt-0.5" title="{{ $log->user_agent }}">{{ $log->user_agent }}</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>

            <div class="mt-6">
                <x-pagination :pagination="['page' => $logs->currentPage(), 'total_pages' => $logs->lastPage(), 'total' => $logs->total()]" />
            </div>
        @else
            <x-empty-state
                :title="$hasFilter ? 'Aktivitas Tidak Ditemukan' : 'Belum Ada Catatan Aktivitas'"
                :description="$hasFilter ? 'Tidak ada catatan yang cocok dengan filter ini.' : 'Sistem mencatat aktivitas masuk, keluar, dan pengelolaan data di sini.'"
                icon="search_off"
            >
                @if($hasFilter)
                    <x-button :href="route('admin.audit-logs.index')" variant="secondary">Tampilkan Semua Log</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.admin>
