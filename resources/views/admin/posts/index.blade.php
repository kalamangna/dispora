<x-layouts.admin title="Kelola Berita">
    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 sm:mb-6">
            <div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Berita &amp; Kegiatan</h1>
                <p class="font-body text-sm text-ink-muted mt-1 tabular-nums" @if($search !== '') role="status" @endif>
                    @if($search !== '')
                        Ditemukan {{ number_format($posts->total(), 0, ',', '.') }} berita untuk &ldquo;{{ $search }}&rdquo;.
                    @else
                        Total {{ number_format($posts->total(), 0, ',', '.') }} berita terbit.
                    @endif
                </p>
            </div>

            <x-button :href="route('admin.posts.create')" variant="primary" class="w-full sm:w-auto">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Berita</span>
            </x-button>
        </div>

        <x-card class="p-4 mb-5 sm:mb-6">
            <form method="GET" action="{{ route('admin.posts.index') }}" data-prevent-double-submit class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                <div class="flex-1">
                    <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Berita</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        enterkeyhint="search"
                        placeholder="Contoh: futsal, rapat, atletik"
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-base sm:text-sm text-ink focus:border-navy"
                    >
                </div>
                <div class="flex gap-2">
                    <x-button type="submit" variant="primary" class="flex-1 sm:flex-none whitespace-nowrap">
                        <span data-submit-label data-loading-label="Mencari...">Cari</span>
                    </x-button>
                    @if($search !== '')
                        <x-button :href="route('admin.posts.index')" variant="secondary" class="flex-1 sm:flex-none whitespace-nowrap">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if($posts->count() > 0)
            <div class="md:hidden flex flex-col gap-3">
                @foreach($posts as $post)
                    <x-card class="p-4 flex flex-col gap-3">
                        <div class="flex items-start gap-3">
                            @if($post->featured_image)
                                <img
                                    src="{{ $post->featured_image }}"
                                    alt=""
                                    width="64"
                                    height="48"
                                    data-fallback-initials
                                    class="w-16 h-12 rounded border border-outline object-cover shrink-0"
                                    loading="lazy"
                                >
                                <div data-avatar-fallback class="hidden w-16 h-12 rounded border border-outline bg-surface-low text-ink-muted items-center justify-center shrink-0" aria-hidden="true">
                                    <span class="material-symbols-outlined text-lg">article</span>
                                </div>
                            @else
                                <div class="w-16 h-12 rounded border border-outline bg-surface-low text-ink-muted flex items-center justify-center shrink-0" aria-hidden="true">
                                    <span class="material-symbols-outlined text-lg">article</span>
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors line-clamp-2">
                                    {{ $post->title }}
                                </a>
                                <p class="font-label text-[11px] text-ink-muted mt-0.5 tabular-nums">
                                    @if($post->published_at)
                                        {{ $post->published_at->locale('id')->translatedFormat('d M Y') }}
                                    @else
                                        Belum ada tanggal
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-outline">
                            <a
                                href="{{ route('posts.show', $post) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Buka {{ $post->title }} di tab baru"
                                class="flex-1 inline-flex items-center justify-center gap-1 min-h-11 px-3 rounded border border-outline bg-white font-body text-xs font-bold text-ink-muted hover:text-navy hover:border-navy transition-colors"
                            >
                                <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                                <span>Lihat</span>
                            </a>
                            <a
                                href="{{ route('admin.posts.edit', $post->id) }}"
                                aria-label="Ubah {{ $post->title }}"
                                class="flex-1 inline-flex items-center justify-center gap-1 min-h-11 px-3 rounded border border-outline bg-white font-body text-xs font-bold text-navy hover:bg-surface-mid transition-colors"
                            >
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                                <span>Ubah</span>
                            </a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus berita \"{$post->title}\"? Data yang dihapus tidak dapat dikembalikan.") }});">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    aria-label="Hapus {{ $post->title }}"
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
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Berita</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Tanggal Terbit</th>
                                <th scope="col" class="px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach($posts as $post)
                                <tr class="hover:bg-surface/60">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            @if($post->featured_image)
                                                <img
                                                    src="{{ $post->featured_image }}"
                                                    alt=""
                                                    width="64"
                                                    height="48"
                                                    data-fallback-initials
                                                    class="w-16 h-12 rounded border border-outline object-cover shrink-0"
                                                    loading="lazy"
                                                >
                                                <div data-avatar-fallback class="hidden w-16 h-12 rounded border border-outline bg-surface-low text-ink-muted items-center justify-center shrink-0" aria-hidden="true">
                                                    <span class="material-symbols-outlined text-lg">article</span>
                                                </div>
                                            @else
                                                <div class="flex w-16 h-12 rounded border border-outline bg-surface-low text-ink-muted items-center justify-center shrink-0" aria-hidden="true">
                                                    <span class="material-symbols-outlined text-lg">article</span>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors line-clamp-2">
                                                    {{ $post->title }}
                                                </a>
                                                @if($post->excerpt)
                                                    <p class="font-body text-xs text-ink-muted truncate max-w-md mt-0.5">{{ $post->excerpt }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-body text-sm text-ink-muted whitespace-nowrap tabular-nums">
                                        @if($post->published_at)
                                            {{ $post->published_at->locale('id')->translatedFormat('d M Y') }}
                                        @else
                                            Belum ada tanggal
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('posts.show', $post) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                aria-label="Buka {{ $post->title }} di tab baru"
                                                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-ink-muted hover:text-navy hover:border-navy transition-colors"
                                            >
                                                <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                                            </a>
                                            <a
                                                href="{{ route('admin.posts.edit', $post->id) }}"
                                                aria-label="Ubah {{ $post->title }}"
                                                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-outline bg-white text-navy hover:bg-surface-mid transition-colors"
                                            >
                                                <span class="material-symbols-outlined text-lg" aria-hidden="true">edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" data-prevent-double-submit onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus berita \"{$post->title}\"? Data yang dihapus tidak dapat dikembalikan.") }});">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    aria-label="Hapus {{ $post->title }}"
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
                <x-pagination :pagination="['page' => $posts->currentPage(), 'total_pages' => $posts->lastPage(), 'total' => $posts->total()]" />
            </div>
        @else
            @php
                $emptyTitle = $search !== '' ? 'Berita Tidak Ditemukan' : 'Belum Ada Berita';
                $emptyDescription = $search !== ''
                    ? "Tidak ada berita yang cocok dengan kata kunci “{$search}”."
                    : 'Mulai tambahkan berita atau kegiatan resmi pertama.';
            @endphp
            <x-empty-state
                :title="$emptyTitle"
                :description="$emptyDescription"
                :icon="$search !== '' ? 'search_off' : 'article'"
            >
                @if($search !== '')
                    <x-button :href="route('admin.posts.index')" variant="secondary">Tampilkan Semua Berita</x-button>
                @else
                    <x-button :href="route('admin.posts.create')" variant="primary">Tambah Berita</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</x-layouts.admin>
