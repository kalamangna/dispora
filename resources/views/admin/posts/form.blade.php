@php
    $isEdit = $post->exists;
    $pageTitle = $isEdit ? 'Ubah Berita' : 'Tambah Berita';
    $action = $isEdit ? route('admin.posts.update', $post->id) : route('admin.posts.store');
    $publishedValue = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
    $needsImage = ! $isEdit || empty($post->featured_image);
    $lastUpdated = $isEdit ? ($post->updated_at_source ?? $post->updated_at) : null;
@endphp

<x-layouts.admin :title="$pageTitle">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-1">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">{{ $pageTitle }}</h1>
                    @if($lastUpdated)
                        <p class="font-body text-sm text-ink-muted mt-1 tabular-nums">
                            Terakhir diperbarui {{ $lastUpdated->locale('id')->translatedFormat('d F Y, H:i') }}.
                        </p>
                    @endif
                </div>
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
                        enterkeyhint="next"
                        value="{{ old('title', $post->title) }}"
                        required
                        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('title') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('title')
                        <p id="title-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="featured_image" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Gambar Utama @if($needsImage)<span class="text-danger-ink" aria-hidden="true">*</span>@endif
                    </label>
                    @if($isEdit && $post->featured_image)
                        <div class="mb-3 flex flex-col sm:flex-row sm:items-center gap-4 p-3 rounded border border-outline bg-surface-low">
                            <img
                                src="{{ $post->featured_image }}"
                                alt="Pratinjau gambar utama saat ini"
                                width="160"
                                height="100"
                                data-fallback-initials
                                class="w-full sm:w-40 h-44 sm:h-24 rounded border border-outline object-cover shrink-0"
                            >
                            <div data-avatar-fallback class="hidden w-full sm:w-40 h-44 sm:h-24 rounded border border-outline bg-surface-mid text-ink-muted items-center justify-center shrink-0" aria-hidden="true">
                                <span class="material-symbols-outlined text-3xl">article</span>
                            </div>
                            <p class="font-body text-xs text-ink-muted">Gambar saat ini. Pilih berkas baru di bawah untuk menggantinya.</p>
                        </div>
                    @endif
                    <div data-image-preview="featured_image" class="hidden mb-3 flex flex-col sm:flex-row sm:items-center gap-4 p-3 rounded border border-outline bg-surface-low">
                        <img src="" alt="Pratinjau gambar baru" class="w-full sm:w-40 h-44 sm:h-24 rounded border border-outline object-cover shrink-0">
                        <p class="font-body text-xs text-ink-muted">
                            Gambar baru (belum disimpan): <span class="font-bold text-ink" data-image-preview-name></span>
                        </p>
                    </div>
                    <input
                        id="featured_image"
                        name="featured_image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @if($needsImage) required @endif
                        aria-describedby="featured_image-help @error('featured_image') featured_image-error @enderror"
                        @error('featured_image') aria-invalid="true" @enderror
                        class="w-full min-h-11 px-2.5 py-1.5 rounded border bg-white text-base sm:text-sm text-ink file:mr-3 file:min-h-8 file:px-3 file:py-1 file:rounded file:border-0 file:bg-surface-mid file:text-sm file:font-bold file:text-navy file:cursor-pointer hover:file:bg-surface-high {{ $errors->has('featured_image') ? 'border-danger' : 'border-outline' }}"
                    >
                    <p id="featured_image-help" class="mt-1 font-body text-xs text-ink-muted">
                        {{ $needsImage ? 'Wajib diunggah. Format JPG, PNG, atau WebP, maksimal 2 MB.' : 'Biarkan kosong jika tidak ingin mengganti gambar. Format JPG, PNG, atau WebP, maksimal 2 MB.' }}
                    </p>
                    @error('featured_image')
                        <p id="featured_image-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="body" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Isi Berita <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <div
                        data-rich-editor="body"
                        data-rich-editor-upload-url="{{ route('admin.posts.images.store') }}"
                        class="rich-editor-shell {{ $errors->has('body') ? 'rich-editor-invalid' : '' }}"
                    >
                        <div data-rich-editor-surface></div>
                    </div>
                    <p data-rich-editor-status role="status" aria-live="polite" class="hidden mt-1.5 font-body text-xs"></p>
                    <textarea
                        id="body"
                        name="body"
                        rows="12"
                        required
                        aria-describedby="body-help @error('body') body-error @enderror"
                        @error('body') aria-invalid="true" @enderror
                        class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('body') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('body', $isEdit ? $post->renderedBody() : $post->body) }}</textarea>
                    <p id="body-help" class="mt-1.5 font-body text-xs text-ink-muted">Gunakan bilah alat untuk memformat teks atau menyisipkan gambar (JPG, PNG, WebP, maks. 2 MB). Skrip tidak aman dihapus otomatis saat disimpan.</p>
                    @error('body')
                        <p id="body-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:max-w-xs">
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
