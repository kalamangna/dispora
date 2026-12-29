@php
    $isEdit = $page->exists;
    $pageTitle = $isEdit ? 'Ubah Halaman' : 'Tambah Halaman';
    $action = $isEdit ? route('admin.pages.update', $page->id) : route('admin.pages.store');
@endphp

<x-layouts.admin :title="$pageTitle">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-1">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Halaman</span>
            </a>
            <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy">{{ $pageTitle }}</h1>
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
                        value="{{ old('title', $page->title) }}"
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
                            value="{{ old('slug', $page->slug) }}"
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
                        <label for="group" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Kelompok Halaman <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="group"
                            name="group"
                            required
                            aria-describedby="group-help @error('group') group-error @enderror"
                            @error('group') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('group') ? 'border-danger' : 'border-outline' }}"
                        >
                            @foreach($groups as $key => $label)
                                <option value="{{ $key }}" @selected(old('group', $page->group) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p id="group-help" class="mt-1 font-body text-xs text-ink-muted">Profil dan Arsip tampil di halaman Profil; Dokumen tampil di halaman Dokumen Publik.</p>
                        @error('group')
                            <p id="group-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="body" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Isi Halaman <span class="text-danger-ink" aria-hidden="true">*</span>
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
                    >{{ old('body', $page->body) }}</textarea>
                    <p id="body-help" class="mt-1 font-body text-xs text-ink-muted">Boleh memakai format paragraf, subjudul, daftar, tautan, gambar, kutipan, dan tabel. Skrip atau sematan tidak aman dihapus otomatis saat disimpan.</p>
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
