<x-layouts.admin title="Kelola Berita">
    <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-headline text-3xl font-bold text-navy">Berita &amp; Kegiatan</h1>
                <p class="font-body text-sm text-ink-muted mt-1 tabular-nums">Total {{ number_format($posts->total(), 0, ',', '.') }} berita terdaftar.</p>
            </div>

            <x-button :href="route('admin.posts.create')" variant="primary">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Berita</span>
            </x-button>
        </div>

        <x-card class="p-4 mb-6">
            <form method="GET" action="{{ route('admin.posts.index') }}" data-prevent-double-submit class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                <div class="flex-1">
                    <label for="q" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">Cari Judul atau Slug</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Ketik kata kunci berita..."
                        class="w-full min-h-11 px-3 rounded border border-outline bg-white text-sm text-ink focus:border-navy"
                    >
                </div>
                <div class="flex gap-2">
                    <x-button type="submit" variant="secondary">
                        <span data-submit-label>Cari</span>
                    </x-button>
                    @if($search !== '')
                        <x-button :href="route('admin.posts.index')" variant="secondary">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if($posts->count() > 0)
            <x-card class="overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-low border-b border-outline">
                                <th scope="col" class="px-3 sm:px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">Berita</th>
                                <th scope="col" class="px-3 sm:px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted whitespace-nowrap">Tanggal Terbit</th>
                                <th scope="col" class="px-3 sm:px-4 py-3 font-label text-xs font-semibold uppercase tracking-wide text-ink-muted text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline">
                            @foreach($posts as $post)
                                <tr class="hover:bg-surface/60">
                                    <td class="px-3 sm:px-4 py-3 min-w-[200px]">
                                        <div class="flex items-center gap-3">
                                            @if($post->featured_image)
                                                <img
                                                    src="{{ $post->featured_image }}"
                                                    alt=""
                                                    width="64"
                                                    height="48"
                                                    class="hidden sm:block w-16 h-12 rounded border border-outline object-cover shrink-0"
                                                    loading="lazy"
                                                >
                                            @else
                                                <div class="hidden sm:flex w-16 h-12 rounded border border-outline bg-surface-low text-ink-muted items-center justify-center shrink-0" aria-hidden="true">
                                                    <span class="material-symbols-outlined text-lg">article</span>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors line-clamp-2">
                                                    {{ $post->title }}
                                                </a>
                                                <p class="font-label text-xs text-ink-muted truncate max-w-md">/berita/{{ $post->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 sm:px-4 py-3 font-body text-sm text-ink-muted whitespace-nowrap tabular-nums">
                                        @if($post->published_at)
                                            {{ $post->published_at->locale('id')->translatedFormat('d M Y') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-3 sm:px-4 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('posts.show', $post) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                aria-label="Lihat {{ $post->title }}"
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
                                            <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus berita \"{$post->title}\"? Data yang dihapus tidak dapat dikembalikan.") }});">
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
            <x-empty-state
                title="Belum Ada Berita"
                description="Tambahkan berita baru atau ubah kata kunci pencarian."
                icon="search_off"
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
