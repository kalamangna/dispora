@php
    $isObjection = $isObjection ?? false;
    $pageTitle = $isObjection ? 'Keberatan Terkirim' : 'Permohonan Terkirim';
    $ticketHeading = $isObjection ? 'Nomor Tiket Keberatan' : 'Nomor Tiket Anda';
    $deadlineLabel = $isObjection ? 'Batas keputusan Atasan PPID (30 hari kerja)' : 'Batas tanggapan (10 hari kerja)';
@endphp

<x-layouts.app
    :title="$pageTitle"
    :description="$isObjection ? 'Bukti pengajuan keberatan informasi publik PPID Dinas Pemuda dan Olahraga Kabupaten Sinjai.' : 'Bukti pengiriman permohonan informasi publik PPID Pelaksana Dinas Pemuda dan Olahraga Kabupaten Sinjai.'"
    robots="noindex, nofollow"
>
    <x-page-header
        :title="$pageTitle"
        :description="$isObjection ? 'Simpan nomor tiket keberatan untuk melacak keputusan Atasan PPID.' : 'Simpan nomor tiket untuk melacak status permohonan.'"
        breadcrumb="Bukti Pengajuan"
    />

    <section class="max-w-2xl mx-auto px-4 sm:px-8 lg:px-12 py-8 sm:py-12">
        <x-card variant="top-rule" rule="green" class="p-5 sm:p-8 flex flex-col items-center text-center gap-4">
            <span class="material-symbols-outlined text-4xl text-sinjai-green" aria-hidden="true">check</span>
            <div>
                <p class="font-label text-xs font-semibold uppercase tracking-wider text-ink-muted">{{ $ticketHeading }}</p>
                <p class="font-label text-xl sm:text-3xl font-bold text-navy mt-1 tracking-wide tabular-nums break-all select-all">{{ $receipt['ticket_number'] }}</p>
                @if($isObjection && !empty($receipt['reference_ticket']))
                    <p class="font-body text-xs text-ink-muted mt-1 tabular-nums">
                        Rujukan permohonan: <strong class="text-navy">{{ $receipt['reference_ticket'] }}</strong>
                    </p>
                @endif
            </div>
            <p class="font-body text-sm text-ink-muted text-pretty">
                {{ $deadlineLabel }}: <strong class="text-navy">{{ $receipt['due_at'] }}</strong>.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-2 w-full sm:w-auto pt-2">
                <button
                    type="button"
                    data-copy-link="{{ $receipt['ticket_number'] }}"
                    data-copy-label-default="Salin Nomor Tiket"
                    data-copy-message="Nomor tiket disalin."
                    class="inline-flex items-center justify-center gap-2 min-h-11 w-full sm:w-auto px-4 rounded border border-outline bg-white text-navy hover:bg-surface-mid hover:border-navy font-body text-sm font-bold transition-colors cursor-pointer"
                >
                    <span class="material-symbols-outlined text-lg" data-copy-icon aria-hidden="true">content_copy</span>
                    <span data-copy-label>Salin Nomor Tiket</span>
                </button>
                <span class="sr-only" role="status" aria-live="polite" data-copy-status></span>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full pt-4 border-t border-outline">
                <x-button :href="route('ppid.requests.track')" variant="primary" class="w-full sm:flex-1">
                    <span>Lacak Status Permohonan</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </x-button>
                <x-button :href="route('ppid.index')" variant="secondary" class="w-full sm:flex-1">
                    <span>Kembali ke PPID</span>
                </x-button>
            </div>
        </x-card>
    </section>
</x-layouts.app>
