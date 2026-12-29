@props([
    'variant' => 'neutral',
])

@php
    $classes = match ($variant) {
        'navy' => 'bg-navy text-white',
        'accent' => 'bg-accent-soft text-accent-ink border border-accent/25',
        'accent-solid' => 'bg-accent text-navy',
        'success' => 'bg-sinjai-green-soft text-sinjai-green-ink border border-sinjai-green/25',
        'warning' => 'bg-gold-soft text-gold-ink border border-gold/40',
        'danger' => 'bg-danger-soft text-danger-ink border border-danger/25',
        'info' => 'bg-surface-mid text-navy border border-outline',
        default => 'bg-surface-low text-ink-muted border border-outline',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 px-2 py-0.5 rounded-sm font-label text-xs font-semibold uppercase tracking-wide {$classes}"]) }}>
    {{ $slot }}
</span>
