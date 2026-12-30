<x-layouts.admin title="Kelola PPID">
    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 sm:mb-6">
            <div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">PPID Pelaksana</h1>
                <p class="font-body text-sm text-ink-muted mt-1 tabular-nums" @if($search !== '' || $activeCategory !== '') role="status" @endif>
                    @if($search !== '' || $activeCategory !== '')
                        Ditemukan {{ number_format($documents->total(), 0, ',', '.') }} dokumen sesuai filter.
                    @else
                        Total {{ number_format($documents->total(), 0, ',', '.') }} entri Daftar Informasi Publik.
                    @endif
                </p>
            </div>

            <x-button :href="route('admin.ppid.create')" variant="primary" class="w-full sm:w-auto">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Dokumen</span>
            </x-button>
        </div>

        <x-admin-ppid-tabs active="dip" :pending-count="$pendingCount ?? 0" />

        <nav aria-label="Filter kategori PPID" class="flex overflow-x-auto -mx-4 px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0 sm:flex-wrap sm:overflow-visible gap-2 mb-5">
            <a
                href="{{ route('admin.ppid.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                @if($activeCategory === '') aria-current="page" @endif
                class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeCategory === '' ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
            >
                Semua
            </a>
            @foreach($categories as $key => $label)
                <a
                    href="{{ route('admin.ppid.index', array_filter(['kategori' => $key, 'q' => $search !== '' ? $search : null])) }}"
                    @if($activeCategory === $key) aria-current="page" @endif
                    class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeCategory === $key ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <x-card class="p-4 mb-5 sm:mb-6">
            <form method="GET" action="{{ route('admin.ppid.index') }}" data-prevent-double-submit class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                @if($activeCategory !== '')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <div class="flex-1">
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
                <div class="flex gap-2">
                    <x-button type="submit" variant="primary" class="flex-1 sm:flex-none whitespace-nowrap">
                        <span data-submit-label data-loading-label="Mencari...">Cari</span>
                    </x-button>
                    @if($search !== '' || $activeCategory !== '')
                        <x-button :href="route('admin.ppid.index')" variant="secondary" class="flex-1 sm:flex-none whitespace-nowrap">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if($documents->count() > 0)
            <div class="md:hidden flex flex-col gap-3">
                @foreach($documents as $doc)
                    <x-card class="p-4 flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.ppid.edit', $doc->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors line-clamp-2">
                                    {{ $doc->title }}
                                </a>
                                <p class="font-label text-[11px] text-ink-muted mt-0.5 tabular-nums">
                                    {{ $doc->year ?? '-' }}@if($doc->document_number) &middot; No. {{ $doc->document_number }}@endif
                                </p>
                            </div>
                            <x-badge :variant="$doc->categoryBadge()" class="shrink-0">{{ $doc->categoryLabel() }}</x-badge>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                            <x-badge :variant="$doc->is_published ? 'success' : 'neutral'">{{ $doc->is_published ? 'Tayang' : 'Draf' }}</x-badge>
                            @if($doc->isExempt())
                                <span class="text-danger-ink font-bold">Tanpa lampiran publik</span>
                            @elseif($doc->publicFileUrl())
                                <span class="tabular-nums">PDF{{ $doc->formattedFileSize() ? ' ('.$doc->formattedFileSize().')' : '' }}</span>
                            @elseif($doc->safeExternalUrl())
                                <span>Tautan eksternal</span>
                            @else
                                <span>Belum ada berkas</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-outline">
                            <a
                                href="{{ route('admin.ppid.edit', $doc->id) }}"
                                aria-label="Ubah {{ $doc->title }}"
                                class="flex-1 inline-flex items-center justify-center gap-1 min-h-11 px-3 rounded border border-outline bg-white font-body text-xs font-bold text-navy hover:bg-surface-mid transition-colors"
                            >
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                                <span>Ubah</span>
                            </a>
                            <form method="POST" action="{{ route('admin.ppid.destroy', $doc->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus dokumen PPID \"{$doc->title}\"? Data dan berkas yang dihapus tidak dapat dikembalikan.") }});">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    aria-label="Hapus {{ $doc->title }}"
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
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Dokumen</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Kategori</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Tahun</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Status</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach($documents as $doc)
                                <tr class="hover:bg-surface/60">
                                    <td class="px-4 py-3">
                                        <div class="flex items-start gap-3">
                                            <span class="material-symbols-outlined text-lg text-navy shrink-0 mt-0.5" aria-hidden="true">description</span>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.ppid.edit', $doc->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors break-words">
                                                    {{ $doc->title }}
                                                </a>
                                                <p class="font-body text-xs text-ink-muted mt-0.5 tabular-nums">
                                                    @if($doc->document_number) No. {{ $doc->document_number }} &middot; @endif
                                                    @if($doc->isExempt())
                                                        <span class="text-danger-ink">Tanpa lampiran publik</span>
                                                    @elseif($doc->publicFileUrl())
                                                        PDF{{ $doc->formattedFileSize() ? ' ('.$doc->formattedFileSize().')' : '' }}
                                                    @elseif($doc->safeExternalUrl())
                                                        Tautan eksternal
                                                    @else
                                                        Belum ada berkas
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <x-badge :variant="$doc->categoryBadge()">{{ $doc->categoryLabel() }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3 font-label text-sm text-ink-muted whitespace-nowrap tabular-nums">
                                        {{ $doc->year ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <x-badge :variant="$doc->is_published ? 'success' : 'neutral'">{{ $doc->is_published ? 'Tayang' : 'Draf' }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($doc->publicFileUrl())
                                                <a
                                                    href="{{ $doc->publicFileUrl() }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    aria-label="Buka PDF {{ $doc->title }} di tab baru"
                                                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-ink-muted hover:text-navy hover:border-navy transition-colors"
                                                >
                                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                                                </a>
                                            @elseif($doc->safeExternalUrl())
                                                <a
                                                    href="{{ $doc->safeExternalUrl() }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    aria-label="Buka tautan {{ $doc->title }} di tab baru"
                                                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-ink-muted hover:text-navy hover:border-navy transition-colors"
                                                >
                                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                                                </a>
                                            @endif
                                            <a
                                                href="{{ route('admin.ppid.edit', $doc->id) }}"
                                                aria-label="Ubah {{ $doc->title }}"
                                                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors"
                                            >
                                                <span class="material-symbols-outlined text-lg" aria-hidden="true">edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('admin.ppid.destroy', $doc->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus dokumen PPID \"{$doc->title}\"? Data dan berkas yang dihapus tidak dapat dikembalikan.") }});">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    aria-label="Hapus {{ $doc->title }}"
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
                <x-pagination :pagination="['page' => $documents->currentPage(), 'total_pages' => $documents->lastPage(), 'total' => $documents->total()]" />
            </div>
        @else
            @php
                $hasFilter = $search !== '' || $activeCategory !== '';
            @endphp
            <x-empty-state
                :title="$hasFilter ? 'Dokumen Tidak Ditemukan' : 'Belum Ada Dokumen PPID'"
                :description="$hasFilter ? 'Tidak ada dokumen PPID yang sesuai dengan filter saat ini.' : 'Tambahkan entri Daftar Informasi Publik pertama.'"
                :icon="$hasFilter ? 'search_off' : 'description'"
            >
                @if($hasFilter)
                    <x-button :href="route('admin.ppid.index')" variant="secondary">Tampilkan Semua Dokumen</x-button>
                @else
                    <x-button :href="route('admin.ppid.create')" variant="primary">Tambah Dokumen</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.admin>
