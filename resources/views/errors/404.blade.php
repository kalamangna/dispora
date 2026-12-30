<x-layouts.app title="Halaman Tidak Ditemukan" robots="noindex, nofollow">
    <x-page-header title="Halaman Tidak Ditemukan" breadcrumb="404" />

    <section class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-16">
        <p class="font-body text-base text-ink-muted max-w-xl mb-6 text-pretty">
            Alamat halaman ini tidak tersedia atau sudah dipindahkan.
        </p>
        <div class="flex flex-col sm:flex-row gap-3">
            <x-button :href="route('home')" variant="primary" class="w-full sm:w-auto">Kembali ke Beranda</x-button>
            <x-button :href="route('posts.index')" variant="secondary" class="w-full sm:w-auto">Lihat Berita</x-button>
        </div>
    </section>
</x-layouts.app>
