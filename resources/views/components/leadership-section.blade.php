@props([
    'showLink' => true,
])

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    <div class="lg:col-span-7 bg-navy text-white border border-navy-container border-b-4 border-b-accent rounded-md overflow-hidden flex flex-col justify-between">
        <div class="p-5 sm:p-8 flex flex-col gap-3">
            <div>
                <x-badge variant="accent-solid">Pemerintah Kabupaten Sinjai</x-badge>
            </div>
            <h2 class="font-headline text-2xl sm:text-3xl font-bold leading-tight text-white">
                Pimpinan Daerah Kabupaten Sinjai
            </h2>
            <p class="font-body text-sm sm:text-base text-navy-muted max-w-xl text-pretty">
                “Sinjai Maju, Sejahtera, Mandiri dan Berkeadilan”
            </p>
        </div>

        <div class="px-4 sm:px-8 pt-2">
            <picture>
                <source srcset="{{ asset('images/bupati_wakil_sinjai.webp') }}" type="image/webp">
                <img
                    src="{{ asset('images/bupati_wakil_sinjai.png') }}"
                    alt="Dra. Hj. Ratnawati Arif, M.Si. (Bupati Sinjai) dan A. Mahyanto Mazda, S.H., M.H. (Wakil Bupati Sinjai)"
                    width="1000"
                    height="637"
                    class="w-full max-w-xl mx-auto h-auto object-contain object-bottom block"
                    loading="lazy"
                >
            </picture>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 border-t border-white/15 bg-navy-container/60">
            <div class="px-4 py-3 text-center border-b sm:border-b-0 sm:border-r border-white/15">
                <p class="font-body text-xs sm:text-sm font-bold text-white leading-snug">Dra. Hj. Ratnawati Arif, M.Si.</p>
                <p class="font-label text-[11px] uppercase tracking-wide text-gold mt-0.5">Bupati Sinjai</p>
            </div>
            <div class="px-4 py-3 text-center">
                <p class="font-body text-xs sm:text-sm font-bold text-white leading-snug">A. Mahyanto Mazda, S.H., M.H.</p>
                <p class="font-label text-[11px] uppercase tracking-wide text-gold mt-0.5">Wakil Bupati Sinjai</p>
            </div>
        </div>
    </div>

    <x-card variant="top-rule" rule="green" class="lg:col-span-5 p-5 sm:p-6 flex flex-col justify-between gap-5">
        <div class="flex flex-col items-center text-center gap-4">
            <x-badge variant="success">Kepala Dinas</x-badge>
            <div class="w-44 aspect-[2/3] rounded-md overflow-hidden border border-outline bg-surface-low">
                <img
                    src="{{ asset('images/kadispora.jpg') }}"
                    alt="Dr. Mansyur, S.Pd., M.Si., Kepala Dinas Pemuda dan Olahraga Kabupaten Sinjai"
                    width="401"
                    height="601"
                    class="w-full h-full object-cover object-top"
                    loading="lazy"
                >
            </div>
            <div>
                <h3 class="font-headline text-2xl font-bold text-navy leading-snug">Dr. Mansyur, S.Pd., M.Si.</h3>
                <p class="font-body text-sm text-ink-muted mt-1">Kepala Dinas Pemuda dan Olahraga<br>Kabupaten Sinjai</p>
            </div>
        </div>

        @if($showLink)
            <div class="pt-4 border-t border-outline flex justify-center">
                <x-button :href="route('pages.profile')" variant="secondary" class="w-full sm:w-auto">
                    <span>Lihat Visi &amp; Misi</span>
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </x-button>
            </div>
        @endif
    </x-card>
</div>
