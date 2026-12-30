<x-layouts.admin title="Kelola Profil">
    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 sm:mb-6">
            <div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Halaman Profil</h1>
                <p class="font-body text-sm text-ink-muted mt-1 tabular-nums">
                    Total {{ $pages->count() }} bagian halaman profil.
                </p>
            </div>

            <x-button :href="route('admin.pages.create')" variant="primary" class="w-full sm:w-auto">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Halaman</span>
            </x-button>
        </div>

        @if($pages->count() > 0)
            <div class="md:hidden flex flex-col gap-3">
                @foreach($pages as $page)
                    <x-card class="p-4 flex flex-col gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.pages.edit', $page->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                                {{ $page->title }}
                            </a>
                            <p class="font-label text-[11px] text-ink-muted mt-0.5 truncate">{{ $page->slug }}</p>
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
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Diperbarui</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach($pages as $page)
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
            <x-empty-state
                title="Belum Ada Halaman"
                description="Mulai tambahkan halaman profil seperti Visi & Misi, Struktur Organisasi, atau Tupoksi."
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
