@props([
    'label',
    'value',
    'sublabel' => null,
    'rule' => 'navy',
])

<x-card variant="top-rule" :rule="$rule" {{ $attributes->merge(['class' => 'p-5 flex flex-col gap-1.5']) }}>
    <span class="font-label text-xs font-semibold uppercase tracking-wide text-ink-muted">{{ $label }}</span>
    <span class="font-headline text-3xl sm:text-4xl font-bold text-navy tabular-nums leading-none">{{ $value }}</span>
    @if($sublabel)
        <span class="font-body text-xs text-ink-muted mt-1">{{ $sublabel }}</span>
    @endif
</x-card>
