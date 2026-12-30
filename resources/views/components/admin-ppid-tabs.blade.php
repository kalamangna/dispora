@props([
    'active' => 'dip',
    'pendingCount' => 0,
])

<nav class="flex overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0 items-center gap-1 border-b border-outline mb-5 sm:mb-6" aria-label="Submenu PPID Admin">
    <a
        href="{{ route('admin.ppid.index') }}"
        @if($active === 'dip') aria-current="page" @endif
        class="inline-flex items-center shrink-0 whitespace-nowrap min-h-11 px-4 border-b-2 -mb-px font-body text-sm font-bold transition-colors {{ $active === 'dip' ? 'border-accent text-navy' : 'border-transparent text-ink-muted hover:text-navy' }}"
    >
        Dokumen DIP
    </a>
    <a
        href="{{ route('admin.ppid.requests.index') }}"
        @if($active === 'requests') aria-current="page" @endif
        class="inline-flex items-center shrink-0 whitespace-nowrap gap-2 min-h-11 px-4 border-b-2 -mb-px font-body text-sm font-bold transition-colors {{ $active === 'requests' ? 'border-accent text-navy' : 'border-transparent text-ink-muted hover:text-navy' }}"
    >
        <span>Permohonan</span>
        @if($pendingCount > 0)
            <x-badge variant="warning" class="tabular-nums">{{ $pendingCount }}</x-badge>
        @endif
    </a>
</nav>
