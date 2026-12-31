<x-layouts.admin :title="'Permohonan '.$item->ticket_number">
    <section class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
        <a href="{{ route('admin.ppid.requests.index') }}" class="inline-flex items-center gap-1 min-h-11 font-body text-sm font-bold text-ink-muted hover:text-navy transition-colors mb-1">
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Permohonan</span>
        </a>

        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-5 sm:mb-6">
            <div class="min-w-0">
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy tabular-nums break-all">{{ $item->ticket_number }}</h1>
                <p class="font-body text-sm text-ink-muted mt-1 tabular-nums">
                    Diajukan {{ $item->created_at?->locale('id')->translatedFormat('d F Y, H:i') }} &middot; Tenggat {{ $item->due_at?->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-badge :variant="$item->statusBadge()">{{ $item->statusLabel() }}</x-badge>
                @if($item->isOverdue())
                    <x-badge variant="danger">Lewat Tenggat</x-badge>
                @elseif($item->isDueSoon())
                    <x-badge variant="warning">H-2 Tenggat</x-badge>
                @endif
            </div>
        </div>

        <x-admin-ppid-tabs active="requests" :pending-count="$pendingCount" />

        <div class="flex flex-col gap-5 sm:gap-6">
            <x-card variant="top-rule" rule="navy" class="p-4 sm:p-8">
                <h2 class="font-headline text-xl sm:text-2xl font-bold text-navy pb-3 mb-4 border-b border-outline">Data Pemohon &amp; Rincian</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Nama Pemohon</dt>
                        <dd class="font-body font-bold text-ink mt-0.5">{{ $item->applicant_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Cara Memperoleh</dt>
                        <dd class="font-body text-ink mt-0.5">{{ $item->deliveryMethodLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Email</dt>
                        <dd class="font-body text-ink mt-0.5 break-all">{{ $item->applicant_email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">WhatsApp</dt>
                        <dd class="font-body text-ink mt-0.5 tabular-nums">{{ $item->applicant_phone ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Alamat / Domisili</dt>
                        <dd class="font-body text-ink mt-0.5">{{ $item->applicant_address }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Rincian Informasi</dt>
                        <dd class="font-body text-ink mt-1 whitespace-pre-line break-words p-3.5 rounded border border-outline bg-surface-low text-pretty">{{ $item->information_detail }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Tujuan Penggunaan</dt>
                        <dd class="font-body text-ink mt-0.5 break-words text-pretty">{{ $item->usage_purpose }}</dd>
                    </div>
                </dl>
            </x-card>

            <x-card variant="top-rule" rule="green" class="p-4 sm:p-8">
                <h2 class="font-headline text-xl sm:text-2xl font-bold text-navy pb-3 mb-4 border-b border-outline">Tanggapan Petugas PPID</h2>

                <form method="POST" action="{{ route('admin.ppid.requests.update', $item->id) }}" enctype="multipart/form-data" data-prevent-double-submit class="flex flex-col gap-4 sm:gap-5">
                    @csrf
                    @method('PUT')

                    <div class="sm:max-w-xs">
                        <label for="status" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Status Permohonan <span class="text-danger-ink" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="status"
                            name="status"
                            required
                            @error('status') aria-invalid="true" aria-describedby="status-error" @enderror
                            class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('status') ? 'border-danger' : 'border-outline' }}"
                        >
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $item->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p id="status-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="response_note" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Catatan / Jawaban Petugas (Opsional)
                        </label>
                        <textarea
                            id="response_note"
                            name="response_note"
                            rows="5"
                            aria-describedby="response_note-help @error('response_note') response_note-error @enderror"
                            @error('response_note') aria-invalid="true" @enderror
                            class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('response_note') ? 'border-danger' : 'border-outline' }}"
                        >{{ old('response_note', $item->response_note) }}</textarea>
                        <p id="response_note-help" class="mt-1 font-body text-xs text-ink-muted">Tampil ke pemohon setelah verifikasi tiket.</p>
                        @error('response_note')
                            <p id="response_note-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="response_file" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                            Berkas PDF Jawaban Privat (Opsional)
                        </label>
                        @if($item->response_file_path)
                            <div class="mb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3 rounded border border-outline bg-surface-low">
                                <a
                                    href="{{ route('admin.ppid.requests.file', $item->id) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 min-h-11 sm:min-h-0 font-body text-xs font-bold text-navy hover:text-accent-dark underline underline-offset-4"
                                >
                                    <span>Unduh PDF saat ini{{ $item->formattedResponseFileSize() ? ' ('.$item->formattedResponseFileSize().')' : '' }}</span>
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">open_in_new</span>
                                </a>
                                <label for="remove_response_file" class="inline-flex items-center gap-2 min-h-11 sm:min-h-0 text-xs text-danger-ink font-bold cursor-pointer">
                                    <input id="remove_response_file" type="checkbox" name="remove_response_file" value="1" class="w-4 h-4 rounded border-outline text-danger">
                                    <span>Hapus berkas ini</span>
                                </label>
                            </div>
                        @endif
                        <input
                            id="response_file"
                            name="response_file"
                            type="file"
                            accept="application/pdf"
                            aria-describedby="response_file-help @error('response_file') response_file-error @enderror"
                            @error('response_file') aria-invalid="true" @enderror
                            class="w-full min-h-11 px-2.5 py-1.5 rounded border bg-white text-base sm:text-sm text-ink file:mr-3 file:min-h-8 file:px-3 file:py-1 file:rounded file:border-0 file:bg-surface-mid file:text-sm file:font-bold file:text-navy file:cursor-pointer hover:file:bg-surface-high {{ $errors->has('response_file') ? 'border-danger' : 'border-outline' }}"
                        >
                        <p id="response_file-help" class="mt-1 font-body text-xs text-ink-muted">PDF privat, maks. 10 MB.</p>
                        @error('response_file')
                            <p id="response_file-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    @if($item->responded_at)
                        <p class="font-body text-xs text-ink-muted tabular-nums">
                            Tanggapan terakhir disimpan {{ $item->responded_at->locale('id')->translatedFormat('d F Y, H:i') }}
                            @if($item->responder) oleh {{ $item->responder->name }}@endif.
                        </p>
                    @endif

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-4 border-t border-outline">
                        <x-button :href="route('admin.ppid.requests.index')" variant="secondary" class="w-full sm:w-auto">Kembali</x-button>
                        <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                            <span data-submit-label data-loading-label="Menyimpan...">Simpan Tanggapan</span>
                        </x-button>
                    </div>
                </form>
            </x-card>

            @if($item->hasObjection())
                <x-card variant="top-rule" rule="accent" class="p-4 sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-outline">
                        <div>
                            <h2 class="font-headline text-xl sm:text-2xl font-bold text-navy">Keberatan ke Atasan PPID</h2>
                            <p class="font-label text-xs text-ink-muted mt-0.5 tabular-nums">
                                {{ $item->objection_ticket }} &middot; Diajukan {{ $item->objection_submitted_at?->locale('id')->translatedFormat('d F Y, H:i') }} &middot; Tenggat {{ $item->objection_due_at?->locale('id')->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :variant="$item->objectionStatusBadge()">{{ $item->objectionStatusLabel() }}</x-badge>
                            @if($item->isObjectionOverdue())
                                <x-badge variant="danger">Lewat Tenggat</x-badge>
                            @endif
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-3 text-sm mb-5">
                        <div>
                            <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Alasan Keberatan</dt>
                            <dd class="font-body font-bold text-ink mt-0.5">{{ $item->objectionReasonLabel() }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-xs uppercase tracking-wide text-ink-muted">Uraian Keberatan</dt>
                            <dd class="font-body text-ink mt-1 whitespace-pre-line break-words p-3.5 rounded border border-outline bg-surface-low text-pretty">{{ $item->objection_detail }}</dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ route('admin.ppid.requests.objection.update', $item->id) }}" data-prevent-double-submit class="flex flex-col gap-4 pt-4 border-t border-outline">
                        @csrf
                        @method('PUT')

                        <div class="sm:max-w-xs">
                            <label for="objection_status" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                                Status Keberatan <span class="text-danger-ink" aria-hidden="true">*</span>
                            </label>
                            <select
                                id="objection_status"
                                name="objection_status"
                                required
                                @error('objection_status') aria-invalid="true" aria-describedby="objection_status-error" @enderror
                                class="w-full min-h-11 px-3 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('objection_status') ? 'border-danger' : 'border-outline' }}"
                            >
                                @foreach($objectionStatuses as $key => $label)
                                    <option value="{{ $key }}" @selected(old('objection_status', $item->objection_status) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('objection_status')
                                <p id="objection_status-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="objection_response_note" class="block font-label text-xs font-semibold uppercase tracking-wide text-ink-muted mb-1.5">
                                Keputusan Tertulis Atasan PPID (Opsional)
                            </label>
                            <textarea
                                id="objection_response_note"
                                name="objection_response_note"
                                rows="4"
                                aria-describedby="objection_response_note-help @error('objection_response_note') objection_response_note-error @enderror"
                                @error('objection_response_note') aria-invalid="true" @enderror
                                class="w-full px-3 py-2 rounded border bg-white text-base sm:text-sm text-ink focus:border-navy {{ $errors->has('objection_response_note') ? 'border-danger' : 'border-outline' }}"
                            >{{ old('objection_response_note', $item->objection_response_note) }}</textarea>
                            <p id="objection_response_note-help" class="mt-1 font-body text-xs text-ink-muted">Tampil ke pemohon setelah verifikasi tiket.</p>
                            @error('objection_response_note')
                                <p id="objection_response_note-error" role="alert" class="mt-1 font-body text-xs font-bold text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        @if($item->objection_responded_at)
                            <p class="font-body text-xs text-ink-muted tabular-nums">
                                Keputusan terakhir disimpan {{ $item->objection_responded_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                @if($item->objectionResponder) oleh {{ $item->objectionResponder->name }}@endif.
                            </p>
                        @endif

                        <div class="flex sm:justify-end">
                            <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                                <span data-submit-label data-loading-label="Menyimpan...">Simpan Keputusan Keberatan</span>
                            </x-button>
                        </div>
                    </form>
                </x-card>
            @endif
        </div>
    </section>
</x-layouts.admin>
