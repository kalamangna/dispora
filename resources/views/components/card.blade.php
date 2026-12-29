@props([
    'variant' => 'default',
    'rule' => 'navy',
])

@php
    $ruleColor = match ($rule) {
        'accent' => 'border-t-2 border-t-accent',
        'green' => 'border-t-2 border-t-sinjai-green',
        'gold' => 'border-t-2 border-t-gold',
        default => 'border-t-2 border-t-navy',
    };

    $surface = match ($variant) {
        'top-rule' => "bg-white border border-outline {$ruleColor}",
        'tinted' => 'bg-surface-low border border-outline',
        default => 'bg-white border border-outline',
    };
@endphp

<div {{ $attributes->merge(['class' => "{$surface} rounded-md"]) }}>
    {{ $slot }}
</div>
