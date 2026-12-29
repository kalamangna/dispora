# Changelog

Semua perubahan penting pada portal publik Dinas Pemuda dan Olahraga Kabupaten Sinjai dicatat di berkas ini. Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/) dan penomoran versi mengikuti [Semantic Versioning](https://semver.org/).

## [0.1.0] - 2026-12-29

### Ditambahkan
- Layanan `App\Services\SimompoClient` dan blok konfigurasi `services.simompo` di `config/services.php` untuk mengambil 14 endpoint baca-saja API SI-MOMPO dengan header `X-API-Key`, cache respons sukses 300 detik, dan fallback aman tanpa menyimpan error.
- Sistem desain Tailwind CSS v4 (`resources/css/app.css`), dokumentasi `DESIGN.md`, sidecar `.impeccable/design.json`, dan konteks produk `PRODUCT.md` berdasarkan identitas visual Dispora Sinjai.
- Delapan komponen Blade reusable di `resources/views/components/` (`layouts/app`, `badge`, `button`, `card`, `stat-card`, `page-header`, `empty-state`, dan `pagination`) lengkap dengan metadata Open Graph, Twitter Card, canonical URL, dan favicon SVG inline.
- Tujuh rute publik dan controller beserta tampilan Blade untuk beranda (`/`), cabang olahraga (`/cabang-olahraga`), direktori atlet (`/direktori-atlet`), prestasi olahraga (`/prestasi-olahraga`), organisasi kepemudaan (`/organisasi-kepemudaan`), pembinaan dan TC (`/pembinaan-olahraga`), serta sarana dan prasarana (`/sarana-prasarana`).
- Lima foto aset lokal hasil ekstraksi proyek Stitch `10863950559608554717` pada `public/images/`.
- Pengujian unit `tests/Unit/SimompoClientTest.php` dan pengujian fitur `tests/Feature/PortalPagesTest.php` dengan `Http::fake()` yang mencakup seluruh rute, filter, sanitasi URL foto, normalisasi lisensi, dan kondisi fallback API.

### Diubah
- Kompresi lima gambar JPEG di `public/images/` dari sekitar 4,3 MB menjadi 594 KB total serta penambahan atribut `width` dan `height` eksplisit pada seluruh tag `<img>` untuk menekan beban muat dan pergeseran tata letak (CLS).
- Subsetting URL Google Fonts `Material Symbols Outlined` menggunakan parameter `icon_names` untuk 17 ikon aktif agar ukuran unduhan font berkurang.
- Penyempurnaan aturan `@media (prefers-reduced-motion: reduce)` di `resources/css/app.css` agar mematikan animasi dan guliran halus sambil tetap mempertahankan transisi warna state yang singkat, serta menonaktifkan animasi Chart.js saat preferensi tersebut aktif.
- Pengambilan palet warna grafik Chart.js di `resources/js/app.js` dari CSS custom properties `:root` agar mengikuti token tema.
- Penghapusan tampilan bawaan Laravel `resources/views/welcome.blade.php` yang tidak lagi dirujuk rute mana pun.

### Diperbaiki
- Penggantian kelas `text-accent` (`#F05A28`) pada latar terang menjadi `text-accent-dark` (`#C94215`, rasio kontras 4,91:1) di halaman beranda, cabang olahraga, dan sarana prasarana agar memenuhi standar kontras WCAG AA.
- Penambahan focus trap keyboard (`Tab`/`Shift+Tab`) dan pengelolaan `aria-hidden` pada latar saat drawer navigasi seluler terbuka di `resources/js/app.js`.
- Perbaikan semantik pemilih peran `Pelatih`/`Wasit` di `/pembinaan-olahraga` dari `role="tab"` pada elemen `<a>` menjadi `<nav>` dengan `aria-current="page"`.
- Sanitasi `foto_url` di `SimompoClient` agar hanya mengizinkan protokol `https://` dari host API sumber serta penambahan fallback avatar inisial otomatis saat gambar eksternal gagal dimuat.
- Penyesuaian target sentuh `min-h-10` menjadi `min-h-11` (`44px`) pada pemilih peran dan chip filter kategori fasilitas, serta kenaikan ukuran label mikro `10px` menjadi minimal `11px–12px`.
