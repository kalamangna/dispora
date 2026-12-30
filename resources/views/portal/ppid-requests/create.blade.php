<x-layouts.app
    title="Permohonan Informasi"
    description="Formulir pengajuan permohonan informasi publik PPID Pelaksana Dinas Pemuda dan Olahraga Kabupaten Sinjai tanpa unggah KTP."
>
    <x-page-header
        title="Permohonan Informasi"
        description="Ajukan permintaan informasi publik dan terima nomor tiket."
        breadcrumb="Permohonan Informasi"
    />

    <section class="max-w-3xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10 flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-0 sm:gap-2">
            <a href="{{ route('ppid.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_left</span>
                <span>Kembali ke Halaman PPID</span>
            </a>
            <a href="{{ route('ppid.requests.track') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                <span>Sudah punya nomor tiket? Lacak status</span>
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8">
            <p class="font-body text-xs text-ink-muted mb-5 pb-4 border-b border-outline">
                Demi privasi, formulir ini tidak meminta NIK atau foto KTP. Cantumkan minimal email atau nomor WhatsApp aktif agar petugas dapat mengirim tanggapan. Estimasi layanan sesuai UU KIP: paling lambat 10 hari kerja.
            </p>

            <form method="POST" action="{{ route('ppid.requests.store') }}" data-prevent-double-submit class="flex flex-col gap-4 sm:gap-5">
                @csrf

                <div class="hidden" aria-hidden="true">
                    <label for="website">Jangan isi kolom ini</label>
                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" value="">
                </div>

                <div>
                    <label for="applicant_name" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Nama Pemohon <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="applicant_name"
                        name="applicant_name"
                        type="text"
                        autocomplete="name"
                        enterkeyhint="next"
                        value="{{ old('applicant_name') }}"
                        required
                        @error('applicant_name') aria-invalid="true" aria-describedby="applicant_name-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('applicant_name') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('applicant_name')
                        <p id="applicant_name-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <fieldset class="flex flex-col gap-3">
                    <legend class="font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1">
                        Kontak Pemohon (isi minimal salah satu) <span class="text-danger-ink" aria-hidden="true">*</span>
                    </legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <label for="applicant_email" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                                Email
                            </label>
                            <input
                                id="applicant_email"
                                name="applicant_email"
                                type="email"
                                inputmode="email"
                                autocomplete="email"
                                autocapitalize="none"
                                autocorrect="off"
                                spellcheck="false"
                                enterkeyhint="next"
                                value="{{ old('applicant_email') }}"
                                placeholder="Contoh: budi@gmail.com"
                                @error('applicant_email') aria-invalid="true" aria-describedby="applicant_email-error" @enderror
                                class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('applicant_email') ? 'border-danger' : 'border-outline' }}"
                            >
                            @error('applicant_email')
                                <p id="applicant_email-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="applicant_phone" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                                Nomor WhatsApp
                            </label>
                            <input
                                id="applicant_phone"
                                name="applicant_phone"
                                type="tel"
                                inputmode="tel"
                                autocomplete="tel"
                                enterkeyhint="next"
                                value="{{ old('applicant_phone') }}"
                                placeholder="Contoh: 081234567890"
                                @error('applicant_phone') aria-invalid="true" aria-describedby="applicant_phone-error" @enderror
                                class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('applicant_phone') ? 'border-danger' : 'border-outline' }}"
                            >
                            @error('applicant_phone')
                                <p id="applicant_phone-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <div>
                    <label for="applicant_address" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Alamat / Domisili <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="applicant_address"
                        name="applicant_address"
                        type="text"
                        autocomplete="street-address"
                        enterkeyhint="next"
                        value="{{ old('applicant_address') }}"
                        placeholder="Contoh: Kel. Balangnipa, Kec. Sinjai Utara"
                        required
                        @error('applicant_address') aria-invalid="true" aria-describedby="applicant_address-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('applicant_address') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('applicant_address')
                        <p id="applicant_address-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="information_detail" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Rincian Informasi yang Dibutuhkan <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="information_detail"
                        name="information_detail"
                        rows="4"
                        required
                        placeholder="Contoh: Salinan laporan kinerja tahun 2024 bidang olahraga"
                        @error('information_detail') aria-invalid="true" aria-describedby="information_detail-error" @enderror
                        class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('information_detail') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('information_detail') }}</textarea>
                    @error('information_detail')
                        <p id="information_detail-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="usage_purpose" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Tujuan Penggunaan Informasi <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="usage_purpose"
                        name="usage_purpose"
                        type="text"
                        enterkeyhint="next"
                        value="{{ old('usage_purpose') }}"
                        required
                        placeholder="Contoh: penelitian, liputan media"
                        @error('usage_purpose') aria-invalid="true" aria-describedby="usage_purpose-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('usage_purpose') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('usage_purpose')
                        <p id="usage_purpose-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="delivery_method" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Cara Memperoleh Informasi <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <select
                        id="delivery_method"
                        name="delivery_method"
                        required
                        @error('delivery_method') aria-invalid="true" aria-describedby="delivery_method-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('delivery_method') ? 'border-danger' : 'border-outline' }}"
                    >
                        @foreach($deliveryMethods as $key => $label)
                            <option value="{{ $key }}" @selected(old('delivery_method', 'online') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('delivery_method')
                        <p id="delivery_method-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-4 border-t border-outline">
                    <x-button :href="route('ppid.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        <span data-submit-label data-loading-label="Mengirim...">Kirim Permohonan</span>
                    </x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.app>
