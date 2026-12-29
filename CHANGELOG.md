# Changelog

Semua perubahan penting pada portal publik Dinas Pemuda dan Olahraga Kabupaten Sinjai dicatat di berkas ini. Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/) dan penomoran versi mengikuti [Semantic Versioning](https://semver.org/).

## [0.2.2] - 2026-12-29

### Ditambahkan
- Integrasi widget aksesibilitas `a11y-sinjaikab` (`https://cdn.jsdelivr.net/gh/kalamangna/a11y-sinjaikab@main/dist/widget.min.js`) dengan atribut `defer` pada layout publik `resources/views/components/layouts/app.blade.php`.

### Diubah
- Format `<title>` halaman publik diperbarui menjadi `Dinas Pemuda dan Olahraga | Kabupaten Sinjai` pada beranda dan akhiran `| Dispora Sinjai` pada halaman lainnya; pemisah judul panel admin diselaraskan menjadi `| Admin Dispora Sinjai`.
- Seluruh 7 halaman panel admin dan 11 halaman publik diadaptasi untuk layar ponsel dan tablet: padding `px-4 sm:px-8 lg:px-12`, kelas input `text-base sm:text-sm` guna mencegah zoom otomatis iOS Safari, atribut papan ketik seluler (`enterkeyhint`, `autocapitalize="none"`, `autocorrect="off"`, `spellcheck="false"`), transformasi tabel daftar admin menjadi kartu bertumpuk di bawah breakpoint `md`, tombol CTA lebar penuh di `<sm`, serta penyesuaian tinggi grafik dan gambar.
- Header dan footer publik maupun admin diadaptasi dengan safe-area inset horizontal/bawah (`env(safe-area-inset-*)`), pemisahan navigasi tab seluler `<sm` pada header admin, penyesuaian grid tablet pada footer publik (`md:col-span-2 lg:col-span-5`), dan target sentuh `min-h-11` hingga breakpoint `lg` pada tautan footer.
- Mikrocopy publik dan admin diperjelas: pesan error layanan data tidak lagi membocorkan istilah konfigurasi server dan menyebut bagian yang tetap dapat diakses, judul drawer seluler diselaraskan menjadi `Menu Navigasi`, judul kolom alamat footer diganti menjadi `Alamat Kantor`, tautan `Lihat Portal` mengumumkan pembukaan tab baru bagi pembaca layar, dan tombol keluar menampilkan `Keluar...` saat diproses.
- Label kicker di atas judul pada `page-header.blade.php`, 9 subhalaman portal, `youth.blade.php`, `coaching.blade.php`, dan `documents.blade.php` dihapus sementara label pada beranda dipertahankan.
- Konsistensi komponen ditingkatkan pada `pagination.blade.php` (padding tombol nonaktif disamakan `px-5 py-2.5` agar lebar tidak berubah antar halaman), `empty-state.blade.php`, dan `leadership-section.blade.php`.

### Diperbaiki
- Penjaga double-submit di `resources/js/app.js` kini menghormati `event.defaultPrevented` (tombol hapus tetap aktif saat dialog konfirmasi dibatalkan) serta mendukung atribut `data-loading-label`.
- Penambahan listener `matchMedia('(min-width: 1280px)')` di `resources/js/app.js` untuk menutup drawer navigasi seluler otomatis saat layar membesar melewati breakpoint `xl`, mencegah `overflow-hidden` dan `aria-hidden` tertahan.
- Penyelesaian `ParseError` pada `resources/views/admin/posts/index.blade.php` dengan memindahkan teks empty state ke blok `@php`.
- Pembaruan assertion pesan error layanan data pada `tests/Feature/PortalPagesTest.php` agar sesuai teks fallback baru.

## [0.2.1] - 2026-12-29

### Diperbaiki
- Penulisan deklarasi XML pada route `/sitemap.xml` dipindahkan dari `resources/views/sitemap.blade.php` ke `routes/web.php` agar tidak memicu syntax error ketika `short_open_tag = On` pada PHP produksi (`ea-php85`).
- Penambahan `connectTimeout` dan penghentian cepat per-request (`$connectionFailed`) di `App\Services\SimompoClient` agar halaman dengan banyak panggilan API tidak menumpuk timeout saat koneksi ke sumber data terputus.

## [0.2.0] - 2026-12-29

### Ditambahkan
- Tabel `posts` dan `pages` (`database/migrations/2026_12_29_101800_create_posts_table.php`, `database/migrations/2026_12_29_101801_create_pages_table.php`), model `Post` dan `Page`, serta sanitasi HTML `App\Support\HtmlSanitizer`.
- Perintah `php artisan wp:import` (`app/Console/Commands/ImportWordPressContent.php`) untuk mengimpor 61 berita (`2022–2026`) dan 4 halaman profil/dokumen dari `database/seeders/data/wordpress-content.json` secara idempoten dengan fallback gambar utama dari `<img>` pertama dalam konten.
- Rute publik `/berita`, `/berita/{post:slug}`, `/profil`, `/dokumen`, dan `/sitemap.xml` beserta controller dan tampilan Blade, serta bagian berita terbaru pada beranda.
- Aset lokal resmi di `public/images/` (`logo.png`, `meta.png`, `kadispora.jpg`, `bupati_wakil_sinjai.png` yang dikompresi), 92 gambar berita di `public/images/posts/`, dan 2 PDF arsip di `public/documents/` (`2021-LKJ-Dispora.pdf`, `SK-PA-2022.pdf`).
- Komponen reusable `resources/views/components/leadership-section.blade.php` yang menampilkan pimpinan daerah Kabupaten Sinjai dan Kepala Dinas Pemuda dan Olahraga dengan penulisan gelar sesuai EYD V.
- Panel admin Blade dua peran (`super_admin` dan `admin`) tanpa dependensi baru: login berbasis `username` (`/admin/login` dengan throttle `5,1`), CRUD berita (`/admin/berita` dengan upload gambar utama bervalidasi MIME ke `public/images/posts/`), CRUD halaman (`/admin/halaman`), dan CRUD akun pengelola (`/admin/akun`, dilindungi middleware `EnsureSuperAdmin`).
- Migrasi `2026_12_29_111700_add_username_and_role_to_users_table.php` dan `2026_12_29_112100_drop_email_from_users_table.php`, serta perintah interaktif `php artisan admin:create`.
- Pengujian unit dan fitur `tests/Unit/HtmlSanitizerTest.php`, `tests/Feature/ContentPagesTest.php`, dan `tests/Feature/AdminPanelTest.php`.

### Diubah
- Branding header, footer, favicon, `apple-touch-icon`, dan gambar berbagi sosial default (`og:image`, `twitter:image`) kini memakai `public/images/logo.png` dan `public/images/meta.png` dengan URL absolut.
- Navigasi utama dirapikan menjadi 10 tautan (`Beranda`, `Cabor`, `Atlet`, `Prestasi`, `Kepemudaan`, `Pembinaan`, `Sarana`, `Berita`, `Profil`, `Dokumen`) tanpa tombol CTA eksternal maupun tautan publik ke aplikasi internal SI-MOMPO.
- Seluruh sebutan teks `SI-MOMPO` pada antarmuka publik (`resources/views/`) diganti istilah umum seperti `Data Resmi`, `layanan data`, dan `basis data resmi Dispora Sinjai`.
- Tampilan pagination pada `/berita` dan `/admin/berita` disatukan memakai komponen `<x-pagination>` berbahasa Indonesia (`min-h-11`).
- Konfigurasi metadata diperluas dengan canonical paginasi (`?page=N`), `og:image:alt`, `twitter:image:alt`, timestamp artikel (`article:published_time`, `article:modified_time`), JSON-LD `NewsArticle` dan `GovernmentOrganization`, serta `Disallow: /admin/` dan `Sitemap:` di `public/robots.txt`.
- Responsivitas ditingkatkan pada kartu KPI beranda (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-4`), grid nama pimpinan (`grid-cols-1 sm:grid-cols-2`), `stat-card` (`text-2xl sm:text-3xl lg:text-4xl`), strip filter horizontal di ponsel, target sentuh `min-h-11`, `viewport-fit=cover` dengan safe-area inset bottom, header dan tabel admin pada layar `320px`.
- Dialog konfirmasi hapus di panel admin menyebut nama objek nyata dengan `Illuminate\Support\Js::from()`, dan pesan empty state publik bebas dari jargon CLI `wp:import`.
- Dokumentasi `PRODUCT.md`, `DESIGN.md`, `.impeccable/design.json`, dan `README.md` disinkronkan dengan fitur berita, panel admin, aset resmi, dan gaya penulisan lugas.

### Diperbaiki
- Penanganan kunci opsional `published_at` pada `Admin\PostController` (`store` dan `update`) agar tidak melempar `Undefined array key "published_at"` saat kolom dikosongkan.
- Penambahan aturan `.bg-navy :focus-visible { outline-color: #FFFFFF; }` di `resources/css/app.css` agar cincin fokus keyboard tetap terlihat di atas latar Deep Navy.
- Perbaikan semantik aksesibilitas dengan mengganti `<div role="navigation">` pada filter fasilitas menjadi `<nav>` ber-`aria-current="page"`, serta menambahkan `scope="col"` pada 28 elemen `<th>` di 6 tampilan tabel.
- Penambahan fallback gambar `data-fallback-initials` pada kartu dan halaman detail berita saat berkas gambar gagal dimuat.
- Penghapusan tautan arsip rusak `?page_id=1304` pada halaman `dokumen-publik-2024` dan konversi dua PNG besar di `public/images/posts/` menjadi JPG terkompresi (hemat sekitar 740 KB).
- Penghapusan berkas `public/hot` yang tertinggal agar aplikasi tidak memuat aset dari port Vite dev server.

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
