@props([
    'pagination' => [],
])

@php
    $currentPage = max(1, (int) ($pagination['page'] ?? 1));
    $totalPages = max(1, (int) ($pagination['total_pages'] ?? 1));
    $total = (int) ($pagination['total'] ?? 0);
    $query = request()->except('page');
@endphp

@if($totalPages > 1)
    <nav aria-label="Navigasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-outline">
        <p class="font-label text-xs uppercase tracking-wide text-ink-muted tabular-nums">
            Halaman {{ $currentPage }} dari {{ $totalPages }} • Total {{ number_format($total, 0, ',', '.') }} data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-2">
            @if($currentPage > 1)
                <x-button :href="request()->fullUrlWithQuery(array_merge($query, ['page' => $currentPage - 1]))" variant="secondary">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </x-button>
            @else
                <span class="inline-flex items-center gap-2 min-h-11 px-5 py-2.5 rounded border border-outline bg-surface-low text-ink-muted text-sm font-bold opacity-60 cursor-not-allowed" aria-disabled="true">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </span>
            @endif

            @if($currentPage < $totalPages)
                <x-button :href="request()->fullUrlWithQuery(array_merge($query, ['page' => $currentPage + 1]))" variant="secondary">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_right</span>
                </x-button>
            @else
                <span class="inline-flex items-center gap-2 min-h-11 px-5 py-2.5 rounded border border-outline bg-surface-low text-ink-muted text-sm font-bold opacity-60 cursor-not-allowed" aria-disabled="true">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
