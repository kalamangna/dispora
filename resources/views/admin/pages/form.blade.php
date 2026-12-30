@php
    $isEdit = $page->exists;
    $pageTitle = $isEdit ? 'Ubah Halaman Profil' : 'Tambah Halaman Profil';
    $action = $isEdit ? route('admin.pages.update', $page->id) : route('admin.pages.store');
    $lastUpdated = $isEdit ? ($page->updated_at_source ?? $page->updated_at) : null;
    $publicUrl = $isEdit ? route('pages.profile') : null;
@endphp

<x-layouts.admin :title="$pageTitle">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-1">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Halaman</span>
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
                @if($publicUrl)
                    <a
                        href="{{ $publicUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Lihat halaman publik di tab baru"
                        class="inline-flex items-center justify-center gap-1.5 min-h-11 w-full sm:w-auto px-4 rounded border border-outline bg-white font-body text-sm font-bold text-navy hover:bg-surface-mid transition-colors"
                    >
                        <span>Lihat Halaman</span>
                        <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                    </a>
                @endif
            </div>
        </div>

        <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8">
            <form method="POST" action="{{ $action }}" data-prevent-double-submit class="flex flex-col gap-4 sm:gap-5">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <label for="title" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Judul Halaman <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        enterkeyhint="next"
                        value="{{ old('title', $page->title) }}"
                        placeholder="Contoh: Visi & Misi, Struktur Organisasi, Tupoksi"
                        required
                        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('title') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('title')
                        <p id="title-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="body" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Isi Halaman <span class="text-danger-ink" aria-hidden="true">*</span>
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
                        class="w-full px-3 py-2 rounded border bg-white font-body text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('body') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('body', $page->body) }}</textarea>
                    <p id="body-help" class="mt-1.5 font-body text-xs text-ink-muted">Gambar sisipan: JPG, PNG, atau WebP, maks. 2 MB.</p>
                    @error('body')
                        <p id="body-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-4 border-t border-outline">
                    <x-button :href="route('admin.pages.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        <span data-submit-label data-loading-label="Menyimpan...">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Halaman' }}</span>
                    </x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.admin>
