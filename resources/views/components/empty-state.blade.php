@props([
    'title' => 'Data Belum Tersedia',
    'description' => 'Silakan ubah filter pencarian atau coba beberapa saat lagi.',
    'icon' => 'inventory_2',
    'embedded' => false,
])

@php
    $containerClass = $embedded
        ? 'p-6 sm:p-8 text-center flex flex-col items-center gap-3'
        : 'bg-white border border-outline rounded-md p-6 sm:p-10 text-center flex flex-col items-center gap-3';
@endphp

<div {{ $attributes->merge(['class' => $containerClass]) }}>
    <span class="inline-flex items-center justify-center w-12 h-12 rounded bg-surface-low text-navy" aria-hidden="true">
        <span class="material-symbols-outlined text-2xl">{{ $icon }}</span>
    </span>
    <h3 class="font-body text-lg font-bold text-ink">{{ $title }}</h3>
    <p class="font-body text-sm text-ink-muted max-w-md text-pretty">{{ $description }}</p>
    @if($slot->isNotEmpty())
        <div class="mt-2">
            {{ $slot }}
        </div>
    @endif
</div>
