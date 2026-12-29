@php
    $isEdit = $post->exists;
    $pageTitle = $isEdit ? 'Ubah Berita' : 'Tambah Berita';
    $action = $isEdit ? route('admin.posts.update', $post->id) : route('admin.posts.store');
    $publishedValue = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
@endphp

<x-layouts.admin :title="$pageTitle">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-1">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">{{ $pageTitle }}</h1>
                @if($isEdit)
                    <a
                        href="{{ route('posts.show', $post) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Lihat berita di tab baru"
                        class="inline-flex items-center justify-center gap-1.5 min-h-11 w-full sm:w-auto px-4 rounded border border-outline bg-white font-body text-sm font-bold text-navy hover:bg-surface-mid transition-colors"
                    >
                        <span>Lihat Berita</span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                    </a>
                @endif
            </div>
        </div>

        <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data" data-prevent-double-submit class="flex flex-col gap-4 sm:gap-5">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <label for="title" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Judul Berita <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title', $post->title) }}"
                        required
                        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('title') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('title')
                        <p id="title-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="slug" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Slug URL (Opsional)
                        </label>
                        <input
                            id="slug"
                            name="slug"
                            type="text"
                            value="{{ old('slug', $post->slug) }}"
                            placeholder="otomatis-dari-judul"
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            aria-describedby="slug-help @error('slug') slug-error @enderror"
                            @error('slug') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('slug') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="slug-help" class="mt-1 font-body text-xs text-ink-muted">
                            {{ $isEdit ? 'Mengubah slug akan membuat tautan lama tidak dapat diakses.' : 'Kosongkan agar dibuat otomatis dari judul.' }}
                        </p>
                        @error('slug')
                            <p id="slug-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="published_at" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Tanggal Terbit (Opsional)
                        </label>
                        <input
                            id="published_at"
                            name="published_at"
                            type="datetime-local"
                            value="{{ $publishedValue }}"
                            aria-describedby="published_at-help @error('published_at') published_at-error @enderror"
                            @error('published_at') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('published_at') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="published_at-help" class="mt-1 font-body text-xs text-ink-muted">
                            {{ $isEdit ? 'Menentukan urutan berita pada halaman publik.' : 'Kosongkan untuk memakai waktu saat disimpan.' }}
                        </p>
                        @error('published_at')
                            <p id="published_at-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="featured_image" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Gambar Utama (Opsional)
                    </label>
                    @if($isEdit && $post->featured_image)
                        <div class="mb-3 flex flex-col sm:flex-row sm:items-center gap-4 p-3 rounded border border-outline bg-surface-low">
                            <img
                                src="{{ $post->featured_image }}"
                                alt="{{ $post->title }}"
                                width="160"
                                height="100"
                                class="w-full sm:w-40 h-44 sm:h-24 rounded border border-outline object-cover shrink-0"
                            >
                            <label class="inline-flex items-center gap-2 min-h-11 text-sm text-danger-ink font-bold cursor-pointer">
                                <input type="checkbox" name="remove_featured_image" value="1" class="w-4 h-4 rounded border-outline">
                                <span>Hapus gambar saat disimpan</span>
                            </label>
                        </div>
                    @endif
                    <input
                        id="featured_image"
                        name="featured_image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        aria-describedby="featured_image-help @error('featured_image') featured_image-error @enderror"
                        @error('featured_image') aria-invalid="true" @enderror
                        class="w-full min-h-11 px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink {{ $errors->has('featured_image') ? 'border-danger' : 'border-outline' }}"
                    >
                    <p id="featured_image-help" class="mt-1 font-body text-xs text-ink-muted">
                        {{ $isEdit && $post->featured_image ? 'Unggah berkas baru untuk mengganti gambar. ' : '' }}Format JPG, PNG, atau WebP, maksimal 2 MB.
                    </p>
                    @error('featured_image')
                        <p id="featured_image-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="excerpt" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Ringkasan (Opsional)
                    </label>
                    <textarea
                        id="excerpt"
                        name="excerpt"
                        rows="2"
                        aria-describedby="excerpt-help @error('excerpt') excerpt-error @enderror"
                        @error('excerpt') aria-invalid="true" @enderror
                        class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('excerpt') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('excerpt', $post->excerpt) }}</textarea>
                    <p id="excerpt-help" class="mt-1 font-body text-xs text-ink-muted">Tampil pada daftar berita dan pratinjau tautan. Kosongkan agar diringkas otomatis dari isi berita.</p>
                    @error('excerpt')
                        <p id="excerpt-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="body" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Isi Berita <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="body"
                        name="body"
                        rows="12"
                        required
                        spellcheck="false"
                        aria-describedby="body-help @error('body') body-error @enderror"
                        @error('body') aria-invalid="true" @enderror
                        class="w-full px-3 py-2 rounded border bg-white font-label text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('body') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('body', $post->body) }}</textarea>
                    <p id="body-help" class="mt-1 font-body text-xs text-ink-muted">Boleh memakai format paragraf, subjudul, daftar, tautan, gambar, kutipan, dan tabel. Skrip atau sematan tidak aman dihapus otomatis saat disimpan.</p>
                    @error('body')
                        <p id="body-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-4 border-t border-outline">
                    <x-button :href="route('admin.posts.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        <span data-submit-label data-loading-label="Menyimpan...">{{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Berita' }}</span>
                    </x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.admin>
