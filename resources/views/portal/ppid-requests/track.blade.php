<x-layouts.app
    title="Lacak Permohonan"
    description="Cek status dan unduh tanggapan permohonan informasi publik PPID Pelaksana Dinas Pemuda dan Olahraga Kabupaten Sinjai."
    :robots="$result ? 'noindex, nofollow' : null"
>
    <x-page-header
        title="Lacak Permohonan"
        description="Masukkan nomor tiket beserta email atau nomor WhatsApp."
        breadcrumb="Lacak Permohonan"
    />

    <section class="max-w-3xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-10 flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-0 sm:gap-2">
            <a href="{{ route('ppid.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_left</span>
                <span>Kembali ke PPID</span>
            </a>
            <a href="{{ route('ppid.requests.create') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-navy hover:text-accent-dark transition-colors">
                <span>Ajukan permohonan baru</span>
                <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8">
            <form method="POST" action="{{ route('ppid.requests.track.submit') }}" data-prevent-double-submit class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                @csrf
                <div>
                    <label for="ticket_number" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                        Nomor Tiket <span class="text-danger-ink" aria-hidden="true">*</span>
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
                        value="{{ old('ticket_number', $result?->ticket_number) }}"
                        placeholder="PPID-{{ now()->year }}-... atau KEB-{{ now()->year }}-..."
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
                        enterkeyhint="go"
                        value="{{ old('contact') }}"
                        placeholder="Contoh: budi@gmail.com atau 081234567890"
                        required
                        @error('contact') aria-invalid="true" aria-describedby="contact-error" @enderror
                        class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('contact') ? 'border-danger' : 'border-outline' }}"
                    >
                    @error('contact')
                        <p id="contact-error" role="alert" class="mt-1.5 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2 flex sm:justify-end">
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto whitespace-nowrap">
                        <span data-submit-label data-loading-label="Mencari...">Cek Status</span>
                    </x-button>
                </div>
            </form>
        </x-card>

        @if($result)
            <x-card variant="top-rule" rule="green" class="p-4 sm:p-8 flex flex-col gap-5">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-outline">
                    <div class="min-w-0">
                        <p class="font-label text-xs font-semibold uppercase tracking-wider text-ink-muted">Nomor Tiket</p>
                        <h2 class="font-label text-xl sm:text-2xl font-bold text-navy mt-0.5 tabular-nums break-all">{{ $result->ticket_number }}</h2>
                    </div>
                    <x-badge :variant="$result->statusBadge()" class="shrink-0">{{ $result->statusLabel() }}</x-badge>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Tanggal Pengajuan</dt>
                        <dd class="font-body font-bold text-ink mt-0.5 tabular-nums">{{ $result->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Batas Tanggapan (10 Hari Kerja)</dt>
                        <dd class="font-body font-bold text-ink mt-0.5 tabular-nums">{{ $result->due_at?->locale('id')->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Rincian Informasi</dt>
                        <dd class="font-body text-ink mt-1 whitespace-pre-line break-words text-pretty">{{ $result->information_detail }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Cara Memperoleh</dt>
                        <dd class="font-body text-ink mt-0.5">{{ $result->deliveryMethodLabel() }}</dd>
                    </div>
                </dl>

                @if($result->response_note || $downloadUrl)
                    <div class="pt-4 border-t border-outline flex flex-col gap-3">
                        <h3 class="font-headline text-xl font-bold text-navy">Tanggapan Petugas PPID</h3>
                        @if($result->responded_at)
                            <p class="font-label text-xs text-ink-muted tabular-nums">
                                Diperbarui {{ $result->responded_at->locale('id')->translatedFormat('d F Y, H:i') }}
                            </p>
                        @endif
                        @if($result->response_note)
                            <p class="font-body text-sm text-ink whitespace-pre-line break-words p-4 rounded border border-outline bg-surface-low text-pretty">{{ $result->response_note }}</p>
                        @endif
                        @if($downloadUrl)
                            <div>
                                <x-button :href="$downloadUrl" target="_blank" rel="noopener noreferrer" variant="primary" class="w-full sm:w-auto">
                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">download</span>
                                    <span>Unduh PDF Jawaban{{ $result->formattedResponseFileSize() ? ' ('.$result->formattedResponseFileSize().')' : '' }}</span>
                                </x-button>
                                <p class="font-body text-xs text-ink-muted mt-1.5">Tautan unduhan berlaku 15 menit. Cek ulang status di atas bila tautan kedaluwarsa.</p>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="font-body text-sm text-ink-muted pt-4 border-t border-outline">
                        Petugas PPID belum mengirim tanggapan tertulis. Cek kembali status memakai nomor tiket dan kontak Anda.
                    </p>
                @endif

                @if($result->hasObjection())
                    <div class="pt-4 border-t border-outline flex flex-col gap-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="font-headline text-xl font-bold text-navy">Keberatan ke Atasan PPID</h3>
                            <x-badge :variant="$result->objectionStatusBadge()">{{ $result->objectionStatusLabel() }}</x-badge>
                        </div>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                            <div>
                                <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Nomor Tiket Keberatan</dt>
                                <dd class="font-label font-bold text-navy mt-0.5 tabular-nums break-all">{{ $result->objection_ticket }}</dd>
                            </div>
                            <div>
                                <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Batas Keputusan (30 Hari Kerja)</dt>
                                <dd class="font-body font-bold text-ink mt-0.5 tabular-nums">{{ $result->objection_due_at?->locale('id')->translatedFormat('d F Y') }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Alasan Keberatan</dt>
                                <dd class="font-body text-ink mt-0.5">{{ $result->objectionReasonLabel() }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Uraian Keberatan</dt>
                                <dd class="font-body text-ink mt-1 whitespace-pre-line break-words text-pretty">{{ $result->objection_detail }}</dd>
                            </div>
                        </dl>
                        @if($result->objection_response_note)
                            <div class="p-4 rounded border border-outline bg-surface-low">
                                <p class="font-label text-xs uppercase tracking-wide text-ink-muted mb-1">
                                    Keputusan Atasan PPID
                                    @if($result->objection_responded_at)
                                        &middot; {{ $result->objection_responded_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                    @endif
                                </p>
                                <p class="font-body text-sm text-ink whitespace-pre-line break-words text-pretty">{{ $result->objection_response_note }}</p>
                            </div>
                        @else
                            <p class="font-body text-xs text-ink-muted">Atasan PPID belum mengirim keputusan tertulis atas keberatan ini.</p>
                        @endif
                    </div>
                @elseif($result->canSubmitObjection())
                    <div class="pt-4 border-t border-outline flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="font-body text-xs text-ink-muted">Tanggapan tidak sesuai atau melewati 10 hari kerja? Ajukan keberatan ke Atasan PPID.</p>
                        <x-button :href="route('ppid.objections.create', ['tiket' => $result->ticket_number])" variant="secondary" class="w-full sm:w-auto shrink-0">
                            <span>Ajukan Keberatan</span>
                        </x-button>
                    </div>
                @endif
            </x-card>
        @endif
    </section>
</x-layouts.app>
