<x-layouts.app
    title="Ajukan Keberatan Informasi"
    description="Formulir pengajuan keberatan layanan informasi publik kepada Atasan PPID Dinas Pemuda dan Olahraga Kabupaten Sinjai sesuai UU KIP."
>
    <x-page-header
        title="Ajukan Keberatan"
        description="Sampaikan keberatan tertulis ke Atasan PPID sesuai UU KIP."
        breadcrumb="Keberatan Informasi"
    />

    <section class="max-w-3xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10 flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-0 sm:gap-2">
            <a href="{{ route('ppid.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_left</span>
                <span>Kembali ke PPID</span>
            </a>
            <a href="{{ route('ppid.requests.track') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                <span>Lacak status permohonan</span>
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <x-card variant="tinted" class="p-4 sm:p-5">
            <p class="font-body text-sm text-ink-muted text-pretty">
                Ajukan keberatan bila permohonan ditolak, ditanggapi tidak sesuai, atau melewati 10 hari kerja. Atasan PPID wajib menjawab tertulis dalam <strong class="text-navy">30 hari kerja</strong>.
            </p>
        </x-card>

        <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8">
            <form method="POST" action="{{ route('ppid.objections.store') }}" data-prevent-double-submit class="flex flex-col gap-4 sm:gap-5">
                @csrf

                <div class="hidden" aria-hidden="true">
                    <label for="website">Jangan diisi</label>
                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="ticket_number" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Nomor Tiket Permohonan <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="ticket_number"
                            name="ticket_number"
                            type="text"
                            maxlength="24"
                            autocapitalize="characters"
                            autocorrect="off"
                            spellcheck="false"
                            enterkeyhint="next"
                            value="{{ old('ticket_number', $prefillTicket) }}"
                            placeholder="Contoh: PPID-{{ now()->year }}-AB3K9M"
                            required
                            @error('ticket_number') aria-invalid="true" aria-describedby="ticket_number-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm font-label uppercase placeholder:normal-case placeholder:font-body text-ink focus:border-navy {{ $errors->has('ticket_number') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('ticket_number')
                            <p id="ticket_number-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Email atau WhatsApp <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="contact"
                            name="contact"
                            type="text"
                            maxlength="150"
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            enterkeyhint="next"
                            value="{{ old('contact') }}"
                            placeholder="Email atau WhatsApp saat pengajuan tiket"
                            required
                            @error('contact') aria-invalid="true" aria-describedby="contact-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact') ? 'border-danger' : 'border-outline' }}"
                        >
                        @error('contact')
                            <p id="contact-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="objection_reason" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Alasan Keberatan (UU KIP Pasal 35) <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <select
                        id="objection_reason"
                        name="objection_reason"
                        required
                        @error('objection_reason') aria-invalid="true" aria-describedby="objection_reason-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('objection_reason') ? 'border-danger' : 'border-outline' }}"
                    >
                        <option value="">Pilih salah satu alasan</option>
                        @foreach($reasons as $key => $label)
                            <option value="{{ $key }}" @selected(old('objection_reason') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('objection_reason')
                        <p id="objection_reason-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="objection_detail" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Uraian Keberatan <span class="text-danger-ink" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="objection_detail"
                        name="objection_detail"
                        rows="5"
                        maxlength="2000"
                        required
                        placeholder="Jelaskan alasan keberatan dan informasi yang Anda minta."
                        aria-describedby="objection_detail-help @error('objection_detail') objection_detail-error @enderror"
                        @error('objection_detail') aria-invalid="true" @enderror
                        class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('objection_detail') ? 'border-danger' : 'border-outline' }}"
                    >{{ old('objection_detail') }}</textarea>
                    <p id="objection_detail-help" class="mt-1 font-body text-xs text-ink-muted">Maksimal 2.000 karakter.</p>
                    @error('objection_detail')
                        <p id="objection_detail-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-4 border-t border-outline">
                    <x-button :href="route('ppid.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        <span data-submit-label data-loading-label="Mengirim...">Kirim Keberatan</span>
                    </x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.app>
