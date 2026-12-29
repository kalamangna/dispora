@props([
    'label',
    'value',
    'sublabel' => null,
    'rule' => 'navy',
])

<x-card variant="top-rule" :rule="$rule" {{ $attributes->merge(['class' => 'p-4 sm:p-5 flex flex-col gap-1.5 min-w-0']) }}>
    <span class="font-label text-[11px] sm:text-xs font-semibold uppercase tracking-wide text-ink-muted">{{ $label }}</span>
    <span class="font-headline text-2xl sm:text-3xl lg:text-4xl font-bold text-navy tabular-nums leading-tight break-words">{{ $value }}</span>
    @if($sublabel)
        <span class="font-body text-xs text-ink-muted mt-0.5">{{ $sublabel }}</span>
    @endif
</x-card>
