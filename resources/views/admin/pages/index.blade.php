<x-layouts.admin title="Kelola Halaman">
    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 sm:mb-6">
            <div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Halaman Statis</h1>
                <p class="font-body text-sm text-ink-muted mt-1 tabular-nums">
                    @if($activeGroup !== '')
                        Menampilkan {{ $pages->count() }} halaman pada kelompok {{ $groups[$activeGroup] ?? $activeGroup }}.
                    @else
                        Total {{ $pages->count() }} halaman profil, dokumen, dan arsip.
                    @endif
                </p>
            </div>

            <x-button :href="route('admin.pages.create')" variant="primary" class="w-full sm:w-auto">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Halaman</span>
            </x-button>
        </div>

        <nav aria-label="Filter kelompok halaman" class="flex overflow-x-auto pb-1 sm:pb-0 sm:flex-wrap sm:overflow-visible gap-2 mb-5 sm:mb-6">
            <a
                href="{{ route('admin.pages.index') }}"
                @if($activeGroup === '') aria-current="page" @endif
                class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeGroup === '' ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
            >
                Semua
            </a>
            @foreach($groups as $key => $label)
                <a
                    href="{{ route('admin.pages.index', ['group' => $key]) }}"
                    @if($activeGroup === $key) aria-current="page" @endif
                    class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 rounded border font-body text-sm font-bold transition-colors {{ $activeGroup === $key ? 'bg-navy text-white border-navy' : 'bg-white text-ink-muted border-outline hover:border-navy hover:text-navy' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @if($pages->count() > 0)
            <div class="md:hidden flex flex-col gap-3">
                @foreach($pages as $page)
                    @php
                        $badgeVariant = match ($page->group) {
                            'profil' => 'navy',
                            'dokumen' => 'info',
                            default => 'neutral',
                        };
                    @endphp
                    <x-card class="p-4 flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.pages.edit', $page->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                                    {{ $page->title }}
                                </a>
                                <p class="font-label text-[11px] text-ink-muted mt-0.5 truncate">{{ $page->slug }}</p>
                            </div>
                            <x-badge :variant="$badgeVariant" class="shrink-0">{{ $groups[$page->group] ?? $page->group }}</x-badge>
                        </div>
                        <p class="font-body text-xs text-ink-muted tabular-nums">
                            Diperbarui:
                            @if($page->updated_at_source)
                                {{ $page->updated_at_source->locale('id')->translatedFormat('d M Y') }}
                            @elseif($page->updated_at)
                                {{ $page->updated_at->locale('id')->translatedFormat('d M Y') }}
                            @else
                                Belum diperbarui
                            @endif
                        </p>
                        <div class="flex items-center gap-2 pt-3 border-t border-outline">
                            <a
                                href="{{ route('admin.pages.edit', $page->id) }}"
                                aria-label="Ubah {{ $page->title }}"
                                class="flex-1 inline-flex items-center justify-center gap-1 min-h-11 px-3 rounded border border-outline bg-white font-body text-xs font-bold text-navy hover:bg-surface-mid transition-colors"
                            >
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                                <span>Ubah</span>
                            </a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus halaman \"{$page->title}\"? Data yang dihapus tidak dapat dikembalikan.") }});">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    aria-label="Hapus {{ $page->title }}"
                                    class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-danger/25 bg-danger-soft text-danger-ink hover:border-danger transition-colors cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <x-card class="hidden md:block overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-low border-b border-outline">
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Judul Halaman</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Kelompok</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Diperbarui</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach($pages as $page)
                                @php
                                    $badgeVariant = match ($page->group) {
                                        'profil' => 'navy',
                                        'dokumen' => 'info',
                                        default => 'neutral',
                                    };
                                @endphp
                                <tr class="hover:bg-surface/60">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-lg text-navy shrink-0" aria-hidden="true">description</span>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.pages.edit', $page->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                                                    {{ $page->title }}
                                                </a>
                                                <p class="font-label text-xs text-ink-muted">{{ $page->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-badge :variant="$badgeVariant">{{ $groups[$page->group] ?? $page->group }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3 font-body text-sm text-ink-muted whitespace-nowrap tabular-nums">
                                        @if($page->updated_at_source)
                                            {{ $page->updated_at_source->locale('id')->translatedFormat('d M Y') }}
                                        @elseif($page->updated_at)
                                            {{ $page->updated_at->locale('id')->translatedFormat('d M Y') }}
                                        @else
                                            Belum diperbarui
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.pages.edit', $page->id) }}"
                                                aria-label="Ubah {{ $page->title }}"
                                                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors"
                                            >
                                                <span class="material-symbols-outlined text-lg" aria-hidden="true">edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('admin.pages.destroy', $page->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus halaman \"{$page->title}\"? Data yang dihapus tidak dapat dikembalikan.") }});">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    aria-label="Hapus {{ $page->title }}"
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
        @else
            @php
                $emptyDescription = $activeGroup !== ''
                    ? 'Belum ada halaman pada kelompok '.($groups[$activeGroup] ?? $activeGroup).'.'
                    : 'Mulai tambahkan halaman profil, dokumen, atau arsip pertama.';
            @endphp
            <x-empty-state
                title="Belum Ada Halaman"
                :description="$emptyDescription"
                :icon="$activeGroup !== '' ? 'search_off' : 'description'"
            >
                @if($activeGroup !== '')
                    <x-button :href="route('admin.pages.index')" variant="secondary">Tampilkan Semua Halaman</x-button>
                @else
                    <x-button :href="route('admin.pages.create')" variant="primary">Tambah Halaman</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.admin>
