@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 min-h-11 px-5 py-2.5 rounded font-body text-sm font-bold transition-colors duration-150 ease-out cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed';

    $variants = match ($variant) {
        'accent' => 'bg-accent text-navy hover:bg-accent-dark hover:text-white focus-visible:outline-accent',
        'secondary' => 'bg-white text-navy border border-outline hover:bg-surface-mid hover:border-navy',
        'outline-light' => 'bg-transparent text-white border border-white/40 hover:bg-white/10 focus-visible:outline-white',
        default => 'bg-navy text-white hover:bg-navy-container',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$base} {$variants}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$base} {$variants}"]) }}>
        {{ $slot }}
    </button>
@endif
