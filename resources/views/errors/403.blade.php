<x-layouts.app title="Akses Ditolak" robots="noindex, nofollow">
    <x-page-header title="Akses Ditolak" breadcrumb="403" />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-16">
        <p class="font-body text-base text-ink-muted max-w-xl mb-6 text-pretty">
            Tautan ini memerlukan izin akses atau sudah kedaluwarsa (batas 15 menit untuk unduhan jawaban PPID).
        </p>
        <div class="flex flex-col sm:flex-row gap-3">
            <x-button :href="route('home')" variant="primary" class="w-full sm:w-auto">Kembali ke Beranda</x-button>
            <x-button :href="route('ppid.requests.track')" variant="secondary" class="w-full sm:w-auto">Lacak Permohonan</x-button>
        </div>
    </section>
</x-layouts.app>
