@php
    $isEdit = $document->exists;
    $pageTitle = $isEdit ? 'Ubah Dokumen PPID' : 'Tambah Dokumen PPID';
    $action = $isEdit ? route('admin.ppid.update', $document->id) : route('admin.ppid.store');
    $selectedCategory = old('category', $document->category);
    $isExemptSelected = $selectedCategory === \App\Models\PpidDocument::CATEGORY_EXEMPT;
    $isPublishedChecked = (bool) old('is_published', $document->is_published);
    $lastUpdated = $isEdit ? $document->updated_at : null;
@endphp

<x-layouts.admin :title="$pageTitle">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <div class="mb-5 sm:mb-6">
            <a href="{{ route('admin.ppid.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-1">
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar PPID</span>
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
                <a
                    href="{{ route('ppid.index') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Lihat PPID Publik di tab baru"
                    class="inline-flex items-center justify-center gap-1.5 min-h-11 w-full sm:w-auto px-4 rounded border border-outline bg-white font-body text-sm font-bold text-navy hover:bg-surface-mid transition-colors"
                >
                    <span>Lihat PPID Publik</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                </a>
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
                        Judul Informasi / Dokumen <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        enterkeyhint="next"
                        value="{{ old('title', $document->title) }}"
                        required
                        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('title') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('title')
                        <p id="title-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="category" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Kategori Informasi <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="category"
                            name="category"
                            required
                            data-ppid-category-select
                            @error('category') aria-invalid="true" aria-describedby="category-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('category') ? 'border-danger' : 'border-outline' }}"
                        >
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" @selected($selectedCategory === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p id="category-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="year" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Tahun (Opsional)
                        </label>
                        <input
                            id="year"
                            name="year"
                            type="number"
                            inputmode="numeric"
                            enterkeyhint="next"
                            min="2000"
                            max="2100"
                            value="{{ old('year', $document->year) }}"
                            placeholder="Contoh: {{ now()->year }}"
                            @error('year') aria-invalid="true" aria-describedby="year-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink tabular-nums focus:border-navy {{ $errors->has('year') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('year')
                            <p id="year-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="document_number" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Nomor Dokumen / SK (Opsional)
                        </label>
                        <input
                            id="document_number"
                            name="document_number"
                            type="text"
                            enterkeyhint="next"
                            value="{{ old('document_number', $document->document_number) }}"
                            placeholder="Contoh: 001/SK/DISPORA/{{ now()->year }}"
                            @error('document_number') aria-invalid="true" aria-describedby="document_number-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('document_number') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('document_number')
                            <p id="document_number-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="responsible_unit" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Unit / Pejabat Pengolah (Opsional)
                        </label>
                        <input
                            id="responsible_unit"
                            name="responsible_unit"
                            type="text"
                            enterkeyhint="next"
                            value="{{ old('responsible_unit', $document->responsible_unit) }}"
                            placeholder="Contoh: Sekretariat"
                            @error('responsible_unit') aria-invalid="true" aria-describedby="responsible_unit-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('responsible_unit') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('responsible_unit')
                            <p id="responsible_unit-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Ringkasan / Dasar Hukum Pengecualian (Opsional)
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        aria-describedby="description-help @error('description') description-error @enderror"
                        @error('description') aria-invalid="true" @enderror
                        class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('description') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('description', $document->description) }}</textarea>
                    <p id="description-help" class="mt-1 font-body text-xs text-ink-muted">Cantumkan dasar hukum untuk kategori Dikecualikan.</p>
                    @error('description')
                        <p id="description-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div data-ppid-exempt-notice role="status" aria-live="polite" class="{{ $isExemptSelected ? '' : 'hidden' }} p-3.5 rounded border border-danger/30 bg-danger-soft text-danger-ink font-body text-xs font-bold">
                    @if($isEdit && ($document->publicFileUrl() || $document->safeExternalUrl()))
                        Kategori Dikecualikan tidak menyimpan berkas maupun tautan publik. Lampiran yang ada sekarang akan dihapus saat Anda menyimpan perubahan.
                    @else
                        Kategori Dikecualikan hanya menampilkan judul dan dasar hukum pengecualian tanpa berkas maupun tautan publik.
                    @endif
                </div>

                <div data-ppid-attachments class="{{ $isExemptSelected ? 'hidden' : '' }} flex flex-col gap-4 sm:gap-5 pt-4 border-t border-outline">
                    <div>
                        <label for="file" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Berkas PDF (Opsional)
                        </label>
                        @if($isEdit && $document->publicFileUrl())
                            <div class="mb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3 rounded border border-outline bg-surface-low">
                                <a
                                    href="{{ $document->publicFileUrl() }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 min-h-11 sm:min-h-0 font-body text-xs font-bold text-navy hover:text-accent-dark underline underline-offset-4"
                                >
                                    <span>Lihat PDF saat ini{{ $document->formattedFileSize() ? ' ('.$document->formattedFileSize().')' : '' }}</span>
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                                </a>
                                <label for="remove_file" class="inline-flex items-center gap-2 min-h-11 sm:min-h-0 text-xs text-danger-ink font-bold cursor-pointer">
                                    <input id="remove_file" type="checkbox" name="remove_file" value="1" class="w-4 h-4 rounded border-outline text-danger">
                                    <span>Hapus berkas ini</span>
                                </label>
                            </div>
                        @endif
                        <input
                            id="file"
                            name="file"
                            type="file"
                            accept="application/pdf"
                            aria-describedby="file-help @error('file') file-error @enderror"
                            @error('file') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-2.5 py-1.5 rounded border bg-white text-base sm:text-sm text-ink file:mr-3 file:min-h-8 file:px-3 file:py-1 file:rounded file:border-0 file:bg-surface-mid file:text-sm file:font-bold file:text-navy file:cursor-pointer hover:file:bg-surface-high {{ $errors->has('file') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="file-help" class="mt-1 font-body text-xs text-ink-muted">PDF, maks. 10 MB.</p>
                        @error('file')
                            <p id="file-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="external_url" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Tautan Eksternal / Google Drive (Opsional)
                        </label>
                        <input
                            id="external_url"
                            name="external_url"
                            type="url"
                            inputmode="url"
                            enterkeyhint="done"
                            value="{{ old('external_url', $document->external_url) }}"
                            placeholder="Contoh: https://drive.google.com/file/..."
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            @error('external_url') aria-invalid="true" aria-describedby="external_url-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('external_url') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('external_url')
                            <p id="external_url-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="is_published" class="inline-flex items-center gap-2 min-h-11 text-sm text-ink cursor-pointer">
                        <input id="is_published" type="checkbox" name="is_published" value="1" @checked($isPublishedChecked) class="w-4 h-4 rounded border-outline text-navy">
                        <span>Tampilkan di halaman PPID publik</span>
                    </label>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-4 border-t border-outline">
                    <x-button :href="route('admin.ppid.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        <span data-submit-label data-loading-label="Menyimpan...">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Dokumen' }}</span>
                    </x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.admin>
