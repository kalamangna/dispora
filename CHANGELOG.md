# Changelog

Semua perubahan penting pada portal publik Dinas Pemuda dan Olahraga Kabupaten Sinjai dicatat di berkas ini. Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/) dan penomoran versi mengikuti [Semantic Versioning](https://semver.org/).

## [0.7.2] - 2026-12-31

### Diperbaiki
- Menghapus tiga teks helper redundan beserta referensi `aria-describedby` pada `resources/views/admin/settings/edit.blade.php` (`sp4n_lapor_url-help`, `skm_url-help`) dan `resources/views/admin/ppid-requests/show.blade.php` (`objection_response_note-help`).

## [0.7.1] - 2026-12-31

### Ditambahkan
- Kunci pengaturan opsional `sp4n_lapor_url` (default `https://www.lapor.go.id`) dan `skm_url` pada `App\Models\SiteSetting`, lengkap dengan validasi `url:http,https` dan pesan galat Bahasa Indonesia di `Admin\SettingController` serta dua input URL di `resources/views/admin/settings/edit.blade.php`.
- Tautan eksternal `SP4N-LAPOR!` dan `Survei Kepuasan (SKM)` (tampil bila diisi) di luar `<address>` pada footer publik (`resources/views/components/layouts/app.blade.php`) dan di kartu `Layanan Informasi PPID` (`resources/views/portal/ppid.blade.php`) dengan `rel="noopener noreferrer"`.
- Tes fitur `test_sp4n_lapor_and_skm_links_render_safely_from_settings` di `tests/Feature/PpidTest.php`.

### Diubah
- Memisahkan tiga aksi utama PPID (tombol penuh) dari tautan layanan eksternal di `resources/views/portal/ppid.blade.php`, mempersingkat label `Tautan SKM (Opsional)` dan menambahkan helper `aria-describedby` di `admin/settings/edit.blade.php`, serta merapikan `aria-label` dan pesan validasi URL.

## [0.7.0] - 2026-12-31

### Ditambahkan
- Migrasi `database/migrations/2026_12_31_171500_add_objection_fields_to_information_requests_table.php` yang menambahkan kolom keberatan (`objection_ticket`, `objection_reason`, `objection_detail`, `objection_status`, `objection_submitted_at`, `objection_due_at`, `objection_response_note`, `objection_responded_at`, `objection_responded_by`) pada tabel `information_requests`.
- Alur pengajuan keberatan publik sesuai UU KIP Pasal 35–37 (`/ppid/keberatan`, `/ppid/keberatan/berhasil`) dengan verifikasi kontak, honeypot, pembatasan laju (`throttle:5,10`), tujuh alasan resmi, nomor tiket unik `KEB-YYYY-XXXXXX`, dan batas keputusan Atasan PPID 30 hari kerja (`InformationRequest`, `InformationRequestController`, `resources/views/portal/ppid-objections/create.blade.php`).
- Seksi `Laporan Layanan Informasi` di `/ppid` (`PpidController::buildServiceSummary()`, `resources/views/portal/ppid.blade.php`) yang merangkum permohonan masuk, dalam proses, selesai, ditolak, dan keberatan per tahun tanpa data pribadi, tampil sebagai kartu ringkas pada ponsel dan tabel penuh mulai `md`.
- Filter `Keberatan` dengan jumlah tiket, lencana status dinamis, serta formulir tindak lanjut keputusan Atasan PPID (`PUT /admin/ppid/permohonan/{id}/keberatan`) yang tercatat di `AuditLog` (`Admin\InformationRequestController`, `resources/views/admin/ppid-requests/{index,show}.blade.php`).
- Pengujian fitur `test_objection_workflow_eligibility_tracking_and_admin_resolution` dan `test_public_ppid_displays_service_summary_without_personal_data` di `tests/Feature/PpidTest.php`.

### Diubah
- Pelacakan `/ppid/lacak` kini menerima nomor tiket permohonan (`PPID-...`) maupun keberatan (`KEB-...`) dan menampilkan status atau tombol `Ajukan Keberatan` bila permohonan memenuhi syarat.
- Memakai ulang tampilan `resources/views/portal/ppid-requests/submitted.blade.php` untuk bukti pengiriman keberatan, menambahkan `/ppid/keberatan` ke `/sitemap.xml`, dan memblokir `/ppid/keberatan/berhasil` di `public/robots.txt`.
- Merapikan salinan antarmuka pada halaman PPID, keberatan, pelacakan, dan pesan galat serta menyamakan `maxlength` input frontend dengan validasi backend.

## [0.6.2] - 2026-12-31

### Diperbaiki
- Menambahkan parameter `?v=<filemtime>` pada `public/images/hero-atletik.jpg` di `resources/views/portal/home.blade.php` agar browser pengunjung otomatis memuat foto hero terbaru tanpa perlu *hard refresh*.

## [0.6.1] - 2026-12-30

### Diubah
- Mengganti seluruh foto placeholder portal dengan dokumentasi resmi Dispora dan Humas Pemkab Sinjai: `public/images/hero-atletik.jpg` (Kompleks Stadion H. Andi Bintang, tanpa pejabat lama), `public/images/paskibraka-sinjai-2026.webp` (pengukuhan 70 anggota Paskibraka 2026), `public/images/knpi-sinjai-2026.webp` (pelantikan DPD KNPI Sinjai 2026–2029, dipotong 95 px di tepi kanan untuk membersihkan ponsel), `public/images/dayung-porprov-2026.webp` (cabor dayung Porprov XVIII Sulsel 2026), `public/images/atletik-porprov-2026.webp` (emas atletik Nurfaidah Porprov XVIII Sulsel 2026), dan `public/images/futsal-haornas-2026.webp` (futsal pelajar HAORNAS 2026 di GOR H. Sabirin Yahya).
- Menghapus tiga foto lama yang tidak terpakai (`dayung-muara-tangka.jpg`, `pemuda-forum.jpg`, dan `futsal-gor-sinjai.jpg`) serta menyinkronkan daftar aset di `PRODUCT.md`.
- Memindahkan slogan daerah `Mompo Pemudana, Manggola Olahragana` ke `<h1>` hero Beranda dan menghapus lencana duplikat di atasnya (`resources/views/portal/home.blade.php` dan `tests/Feature/PortalPagesTest.php`).
- Menambahkan elemen `<figure>` dan `<figcaption>` pada foto hero, Paskibraka, Dayung, Stadion H. Andi Bintang, dan KNPI, serta kredit `Foto: Humas Pemkab Sinjai` pada tiga kartu Pembinaan (`resources/views/portal/coaching.blade.php`).
- Mengganti tinggi tetap `h-56 sm:h-72 lg:h-80` dan `h-44` menjadi `aspect-[4/3]` pada foto Beranda, Kepemudaan, dan kartu Pembinaan untuk mencegah pemotongan subjek di layar tablet (`md`), menambahkan `alt` deskriptif pada `CoachingController`, memperbarui judul bagian menjadi `Pembinaan & Capaian Cabang Olahraga`, dan menghapus kunci `badge` yang tidak lagi dirender.
- Merapikan salinan antarmuka (kalimat aktif, ringkas, dan tanpa pengisi) pada halaman login (`AuthController`, `admin/auth/login`), 11 halaman publik, serta halaman admin (`posts`, `pages`, `ppid`, `ppid-requests`).

### Diperbaiki
- Mengoreksi pesan kesalahan login dan pelacakan tiket PPID (`AuthController`, `InformationRequestController`) agar lebih ringkas dan jelas bagi pengguna.

## [0.6.0] - 2026-12-30

### Ditambahkan
- Migrasi `database/migrations/2026_12_30_172000_create_audit_logs_table.php` untuk tabel `audit_logs` bersifat append-only (tanpa `updated_at`, relasi `user_id` nullable dengan `nullOnDelete`, serta indeks `actor_username`, `module`, `action`, dan `created_at`).
- Model `App\Models\AuditLog` beserta helper `AuditLog::record()` yang menyimpan snapshot nama dan username aktor, modul, aksi, subjek, ringkasan, alamat IP, dan `user_agent` (dipotong maks 255 karakter), membersihkan karakter kontrol pada input username, dan melaporkan galat lewat `report()` agar kegagalan tulis log tidak memblokir operasi panel admin.
- Halaman baca-saja `/admin/audit-log` (`App\Http\Controllers\Admin\AuditLogController`, `resources/views/admin/audit-logs/index.blade.php`) khusus peran `super_admin` dengan filter `modul`, `aksi`, pencarian `q`, pagination 25 baris, grid kartu 2 kolom pada tablet portrait (`md`), dan tabel penuh mulai `lg`.
- Pencatatan audit di tujuh controller admin (`AuthController`, `PostController`, `PageController`, `PpidDocumentController`, `InformationRequestController`, `SettingController`, `UserController`) untuk peristiwa `login`, `login_failed`, `logout`, `created`, `updated`, `deleted`, dan unduhan berkas balasan privat permohonan PPID (`downloaded`).
- Suite feature test `tests/Feature/AuditLogTest.php` yang menguji pembatasan akses `super_admin`, sanitasi username pada `login_failed`, pencatatan CRUD dan unduhan privat PPID, ketahanan snapshot saat akun aktor dihapus, serta filter halaman audit log.

### Diubah
- Menambahkan menu `Audit Log` khusus `super_admin` di navigasi `resources/views/components/layouts/admin.blade.php`, memperketat padding dan jarak menu pada breakpoint `lg` (`1024px`), serta mengubah tombol `Lihat Portal` menjadi ikon saja pada rentang `1024–1279px` agar enam item navigasi tidak meluber.
- Memperbarui `README.md` (selaraskan istilah `profil`, tambahkan `audit log khusus super_admin`, dan rapikan kalimat pasif) serta keterangan peran `Super Admin` pada `resources/views/admin/users/form.blade.php`.
- Merapikan kalimat pasif, adverbia pengisi, dan pesan empty state pada halaman publik (`app.blade.php`, `errors/404`, `home`, `sports`, `athletes`, `achievements`, `coaching`, `youth`, `facilities`, `posts/index`, `pages/profile`, `ppid`, `ppid-requests/create`, `ppid-requests/track`) serta panel admin (`audit-logs`, `posts/index`, `pages/index`, `ppid/index`, `ppid/form`, `ppid-requests/index`, `settings/edit`, `users/index`).

## [0.5.1] - 2026-12-30

### Ditambahkan
- Middleware `App\Http\Middleware\PublicSecurityHeaders` pada grup `web` (`bootstrap/app.php`) untuk memasang `X-Frame-Options: SAMEORIGIN`, `Content-Security-Policy: frame-ancestors 'self'`, `X-Content-Type-Options: nosniff`, dan `Referrer-Policy: strict-origin-when-cross-origin` di seluruh rute publik tanpa menimpa header lebih ketat dari `AdminSecurityHeaders` atau unduhan PPID privat.
- Fungsi `initConfirmForms()` di `resources/js/app.js` yang dijalankan sebelum `initDoubleSubmitGuard()` agar tombol hapus tidak terkunci saat admin membatalkan konfirmasi.

### Diubah
- Tombol bagikan berita (`resources/views/portal/posts/show.blade.php` dan `resources/js/app.js`) kini hanya mengirim URL berita untuk WhatsApp, X, dan `navigator.share` (tanpa duplikasi judul di atas kartu pratinjau Open Graph).
- Mengganti 10 atribut inline `onsubmit="return confirm(...)"` pada lima daftar admin (`posts`, `pages`, `ppid`, `ppid-requests`, `users`) menjadi `data-confirm="..."` agar kompatibel dengan kebijakan CSP ketat.
- Menambahkan rute publik `/ppid/lacak` ke `/sitemap.xml` di `routes/web.php` (hasil pelacakan POST tetap `noindex, nofollow`).
- Menambahkan `width="160" height="96"` pada elemen pratinjau gambar baru di `resources/views/admin/posts/form.blade.php` serta memperjelas komentar honeypot di `InformationRequestController.php`.

## [0.5.0] - 2026-12-30

### Ditambahkan
- Migrasi `database/migrations/2026_12_30_154200_add_is_published_to_pages_table.php` untuk menambah kolom `is_published` (boolean, default `true`) pada tabel `pages` serta menandai otomatis empat template profil yang masih memuat placeholder `[...]` sebagai draf agar tidak tampil di `/profil` sebelum disunting admin.
- Scope `Page::scopePublished()`, filter `->published()` di `PagesController::profile()`, checkbox `Tayangkan di Profil publik` di form profil admin, dan kolom/lencana status `Tayang`/`Draf` pada daftar profil admin.
- Halaman error kustom `resources/views/errors/403.blade.php` dan `404.blade.php` memakai `<x-layouts.app robots="noindex, nofollow">` serta `<x-page-header>` dengan tindakan pemulihan kontekstual (`Lacak Permohonan` pada `403`, `Lihat Berita` pada `404`), dan `resources/views/errors/500.blade.php` standalone (`errors/layout.blade.php`) tanpa ketergantungan DB, sesi, atau Vite.
- Suite feature test `tests/Feature/PpidTest.php` (5 pengujian, 74 assertion) yang memverifikasi filter `/ppid`, pemblokiran kategori `dikecualikan`, `PpidDocument::publicFileUrl()`, honeypot dan validasi kontak permohonan informasi, siklus tiket `PPID-YYYY-XXXXXX`, tenggat 10 hari kerja, verifikasi `matchesContact()`, URL bertanda tangan 15 menit, header `nosniff`, serta penghapusan berkas privat.
- Prop opsional `embedded` pada komponen `resources/views/components/empty-state.blade.php` agar empty state di dalam `<x-card>` tidak membentuk bingkai kartu bersarang.

### Diubah
- URL dan nama route modul profil admin berpindah dari `/admin/halaman` (`admin.pages.*`) ke `/admin/profil` (`admin.profiles.*`) dengan redirect permanen `301` dari `/admin/halaman`; seluruh label, pesan flash, dan validasi di `resources/views/admin/pages/` serta `Admin\PageController` diseragamkan memakai istilah `Profil`.
- Akses `/admin/pengaturan` (`GET` dan `PUT`) dibuka untuk peran `Admin` maupun `Super Admin` di `routes/web.php` dan navigasi `components/layouts/admin.blade.php`; `/admin/akun` tetap khusus `Super Admin`, dan `AdminPanelTest` menguji kedua aturan akses tersebut.
- Konfigurasi Chart.js di `resources/js/app.js` menyingkat nama bulan Indonesia di layar `< 640px` (`maxRotation: 0`), memotong rapi label kategori horizontal di batas kata sambil menjaga nama penuh di judul tooltip, memperbarui skala lewat listener `matchMedia`, menetapkan `maxBarThickness`, menghapus duplikasi `(Rp)` pada tooltip PAD, menampilkan footer `Total: N medali` pada grafik bertumpuk `sportChart`, serta menerapkan font `Lato`/`Source Code Pro` pada tooltip.
- Seluruh 12 halaman publik, 12 halaman admin, serta header/footer publik dan admin disempurnakan untuk layar ponsel/tablet: perbaikan breakpoint grid filter (`sports`, `athletes`, `coaching`, `posts/index`, `track`), `min-w-0` pada wadah tabel/grafik, scroll horizontal penuh (`-mx-4 px-4 sm:mx-0 sm:px-0`) pada tab filter dan tabel, `break-words` untuk URL/nama panjang, penyelarasan tombol submit filter utama ke varian `primary`, penghapusan hentian fokus duplikat pada tautan gambar kartu berita, `aria-label` dan teks fallback di dalam seluruh `<canvas>` grafik, serta penyelarasan istilah menu footer dengan dropdown `Olahraga` dan penanda `H-2 Tenggat` di detail permohonan PPID.
- Identitas header admin dirapikan menjadi `DISPORA SINJAI / Panel Admin` dengan lencana peran tampil di `lg–xl` dan baris akun aktif tampil di footer ponsel (`< sm`).
- Placeholder dan `aria-label` editor Quill di `resources/js/app.js` membaca label `<label for="...">` terkait agar tidak selalu menyebut `Isi Berita` di form profil.

### Diperbaiki
- Memperbaiki ukuran toolbar Quill di layar ponsel (`resources/css/app.css`) dengan mengunci ukuran ikon SVG ke `18×18px`, mengatur tombol toolbar `36×36px` di mobile (`32×32px` di desktop), merapikan lebar dan padding dropdown `.ql-picker.ql-header` agar label `"Normal"` tidak menabrak ikon panah, serta memakai selektor berspesifisitas lebih tinggi daripada `quill.snow.css`.
- Menghapus sisa variabel `$activeGroup` yang tidak lagi dikirim `Admin\PageController::index()` dari empty state `resources/views/admin/pages/index.blade.php` sehingga tabel profil kosong tidak memicu galat `Undefined variable`.
- Memperbaiki deskripsi grafik PAD bulanan di beranda dan `/sarana-prasarana` dari `"Akumulasi bulanan..."` menjadi `"Total per bulan dari transaksi terverifikasi bendahara."` serta menambahkan `safe-area-inset` kiri/kanan pada `components/page-header.blade.php`.
- Mengganti istilah lama `"dokumen"` pada pesan gangguan API di `components/layouts/app.blade.php` menjadi `"layanan PPID"`.

## [0.4.0] - 2026-12-30

### Ditambahkan
- Modul **PPID Pelaksana** (`database/migrations/2026_12_30_092000_create_ppid_documents_table.php`, `App\Models\PpidDocument`, `App\Http\Controllers\PpidController`, `App\Http\Controllers\Admin\PpidDocumentController`) dengan halaman publik `/ppid` dan panel `/admin/ppid` untuk mengelola Daftar Informasi Publik (DIP) empat kategori UU KIP (`berkala`, `serta_merta`, `setiap_saat`, `dikecualikan`), termasuk unggah PDF maks. 10 MB ke `public/documents/ppid/`, pemblokiran berkas/tautan publik untuk kategori `dikecualikan`, serta pengalihan permanen (`301`) dari `/dokumen` ke `/ppid`.
- Modul **Permohonan Informasi Publik** (`database/migrations/2026_12_30_093700_create_information_requests_table.php`, `App\Models\InformationRequest`, `App\Http\Controllers\InformationRequestController`, `App\Http\Controllers\Admin\InformationRequestController`) dengan rute publik `/ppid/permohonan`, bukti tiket `/ppid/permohonan/berhasil`, pelacakan `/ppid/lacak`, serta panel `/admin/ppid/permohonan` dilengkapi honeypot, rate limit, tenggat 10 hari kerja, verifikasi kontak `hash_equals()`, penyimpanan PDF jawaban privat di `storage/app/private/ppid-responses/`, dan tautan unduhan bertanda tangan berlaku 15 menit.
- Migrasi data idempoten `2026_12_30_102100_import_legacy_documents_into_ppid_table.php` untuk memindahkan 5 dokumen arsip aktif (LKJ 2024, IKU 2024-2026, PROBIS, SK PA 2022, LKJ 2021) ke `ppid_documents` dan menghapus 2 halaman `group=dokumen` lama agar tidak tampil ganda di `/ppid`.
- Migrasi data idempoten `2026_12_30_103100_seed_profile_page_templates.php` untuk menyiapkan 4 template halaman profil (`Tugas Pokok & Fungsi`, `Struktur Organisasi`, `Sejarah Singkat`, `Maklumat Pelayanan`) yang dapat langsung disesuaikan admin di `/admin/halaman`.
- Migrasi data `2026_12_30_103300_normalize_visi_misi_title.php` untuk menyeragamkan judul `VISI & MISI` menjadi `Visi & Misi` dan mengubah heading isi ke `<h3>`.
- Komponen `resources/views/components/admin-ppid-tabs.blade.php` untuk submenu `Dokumen DIP` dan `Permohonan` dengan lencana jumlah permohonan baru.
- Prop opsional `robots` pada layout publik `resources/views/components/layouts/app.blade.php` untuk memasang `<meta name="robots" content="noindex, nofollow">` pada halaman bukti tiket dan hasil pelacakan permohonan; `/ppid/permohonan/berhasil` juga ditambahkan ke `public/robots.txt`.
- Dukungan `colorToken`, `stacked`, dan `formatCompactRupiah()` pada `initCharts()` di `resources/js/app.js`, serta `initPpidCategoryToggle()` untuk menggantikan inline `<script>` pada form PPID admin.

### Diubah
- Navigasi publik dan footer mengganti tautan `Dokumen` menjadi `PPID` serta memperbarui `/sitemap.xml` dengan `/ppid` dan `/ppid/permohonan`.
- Modul `/admin/halaman` disederhanakan khusus untuk **Profil** (label menu `Halaman` menjadi `Profil`), menghapus filter dan dropdown `group`, menghapus input manual `Slug URL` (dibuat otomatis saat tambah dan dijaga tetap saat ubah), menambahkan batas `max:100000`, serta mengaktifkan editor visual Quill v2; `pages` di `/profil` dan `/admin/halaman` diurutkan deterministik (`Visi & Misi`, `Tugas Pokok & Fungsi`, `Struktur Organisasi`, `Sejarah Singkat`, `Maklumat Pelayanan`).
- Halaman `/profil` menghapus `<x-leadership-section>` agar foto pimpinan hanya tampil di beranda `/`, menghapus badge `Profil` berulang pada kartu, dan menyeragamkan navigasi loncat bagian.
- Beranda (`resources/views/portal/home.blade.php`) dan `resources/views/components/leadership-section.blade.php` menghapus 11 eyebrow/badge redundan, mengganti kartu akses cepat ke-4 menjadi **PPID Pelaksana** (tautan **Lihat Rekap Prestasi** dipindah ke kepala seksi data), memendekkan 5 judul `<h2>`, serta memperbarui tombol pimpinan menjadi `Lihat Profil Lengkap`.
- Seluruh deskripsi website (`app.blade.php`, `home.blade.php`, footer, `README.md`, `PRODUCT.md`) diselaraskan dengan urutan **olahraga di depan**: `cabang olahraga, prestasi atlet, sarana olahraga, kepemudaan, dan layanan PPID`.
- Seluruh 12 subhalaman publik menyelaraskan `meta title` dengan judul `<h1>` pada `<x-page-header>` serta menyingkat judul dan subjudul hero; detail berita menormalisasi NBSP, membatasi `<title>` otomatis dengan `Str::limit(..., 58, '…', preserveWords: true)`, dan menambah fallback `meta description` untuk berita tanpa teks isi.
- Form admin `users` menambahkan tombol tampil/sembunyikan kata sandi pada kedua kolom sandi dan memperbarui penjelasan peran; form `settings` mengisi nilai bawaan alamat kantor dan `ppid_portal_url` (`https://ppid.sinjaikab.go.id`), menyeragamkan placeholder `Contoh: ...`, menghapus teks helper kolom yang redundan, dan mengganti tombol `Kembali` menjadi `Batal`.
- Keempat controller grafik (`PortalController`, `AchievementsController`, `FacilitiesController`, `YouthOrganizationsController`) mengganti hex hardcoded dengan `colorToken`; grafik `Perolehan Medali per Cabor` berubah menjadi stacked horizontal bar; kontainer grafik horizontal pada `achievements.blade.php` dan `facilities.blade.php` memakai tinggi dinamis sesuai jumlah baris data.
- Menghapus gambar yatim `public/images/posts/0cd8cdb8-35ee-40e8-a935-ebf8cad6bf20.png`, view legacy `resources/views/portal/pages/documents.blade.php`, dan method `PagesController::documents()`.
- Dokumentasi `DESIGN.md`, `PRODUCT.md`, dan `README.md` diselaraskan dengan modul PPID, Permohonan Informasi, dan perintah `posts:prune-images`.

### Diperbaiki
- Memperbaiki ukuran **110 dari 113 ikon Material Symbols Outlined** yang sebelumnya terkunci di `24px` akibat CSS unlayered Google Fonts mengalahkan utility `text-*` Tailwind CSS v4 dengan menambahkan aturan unlayered `.material-symbols-outlined.text-{xs..5xl}` berbasis variabel `--text-*` di `resources/css/app.css`.
- Menambahkan `beginAtZero: true` pada sumbu `x` untuk grafik horizontal, `precision: 0` untuk grafik hitungan bulat, batas pembulatan `formatCompactRupiah()` (`999_500` dan `999_950_000`), serta `Chart.getChart(canvas)?.destroy()` dan `try/catch` di `resources/js/app.js`.
- Memperbaiki grid filter DIP pada `resources/views/portal/ppid.blade.php` (`sm:col-span-8/4/12 lg:col-span-5/3/4`) agar tombol `Tampilkan` dan `Reset` tidak meluap di tablet, menambah `break-all` nomor tiket di `track.blade.php`, dan melepas `whitespace-nowrap` pada nama pemohon di tabel admin permohonan.
- Memperbaiki pesan salin tiket pada `initShareControls()` (`data-copy-label-default` dan `data-copy-message`) serta mengizinkan `PpidDocument::publicFileUrl()` membaca PDF arsip di `/documents/` sementara `deleteStoredFile()` tetap dibatasi ke `/documents/ppid/`.

## [0.3.1] - 2026-12-29

### Ditambahkan
- Perintah `php artisan posts:prune-images` (`app/Console/Commands/PruneUnusedPostImages.php`) untuk mencari atau menghapus gambar yatim di `public/images/posts/` (mode default dry-run, `--delete` untuk hapus permanen, `--min-age=24` jam untuk melindungi unggahan aktif di editor Quill).

### Diubah
- Gambar berbagi sosial default `public/images/meta.png` diperbarui menjadi desain ringkas `1200×630` (`192 KB`) menampilkan logo Kabupaten Sinjai, judul Dinas Pemuda dan Olahraga Kabupaten Sinjai, domain `dispora.sinjaikab.go.id`, dan foto resmi Kepala Dinas (`Dr. Mansyur, S.Pd., M.Si.`).
- Layout publik `resources/views/components/layouts/app.blade.php` menambahkan parameter `?v={filemtime}` pada `meta.png` default, memperbarui `og:image:alt` serta dimensi `1200×630`, dan mendeteksi otomatis `og:image:type`, `og:image:width`, serta `og:image:height` untuk gambar berita lokal.
- JSON-LD `NewsArticle` (`resources/views/portal/posts/show.blade.php`) menambahkan `author` dan `mainEntityOfPage` berbentuk objek `WebPage`; JSON-LD `GovernmentOrganization` (`resources/views/portal/home.blade.php`) menyertakan `telephone`, `email`, dan `sameAs` dari `SiteSetting`.
- Deskripsi meta pada `resources/views/portal/sports.blade.php` dan `resources/views/portal/coaching.blade.php` dipersingkat agar tidak mengulang frasa sumber data.

### Diperbaiki
- Deskripsi meta dan JSON-LD pada detail berita kini memakai `HtmlSanitizer::excerpt(..., 155)` dengan fallback ke isi berita lalu judul berita sehingga 2 berita tanpa teks deskripsi tidak menghasilkan meta kosong dan 57 ringkasan panjang tidak melebihi batas.
- Tag `canonical` pada `resources/views/components/layouts/app.blade.php` kini hanya menambahkan `?page=N` bila tidak ada query filter lain yang aktif.

## [0.3.0] - 2026-12-29

### Ditambahkan
- Tabel `site_settings` (`database/migrations/2026_12_29_132500_create_site_settings_table.php`), model `App\Models\SiteSetting`, controller `App\Http\Controllers\Admin\SettingController`, serta halaman `/admin/pengaturan` khusus `super_admin` untuk mengelola alamat kantor, jam layanan, telepon, WhatsApp, email, tautan peta, dan lima akun media sosial footer.
- Middleware `App\Http\Middleware\AdminSecurityHeaders` (`admin_headers`) pada grup rute `guest` dan `auth` admin untuk menetapkan header `X-Frame-Options: DENY`, `Content-Security-Policy: frame-ancestors 'none'`, `X-Content-Type-Options: nosniff`, dan `Referrer-Policy: same-origin`.
- Editor WYSIWYG Quill v2 yang dimuat dinamis pada form berita panel admin (`resources/js/app.js`, `resources/css/app.css`), lengkap dengan fallback otomatis ke `<textarea>` untuk konten bertabel HTML serta penyisipan gambar via endpoint `POST /admin/berita/gambar` (`throttle:30,1`, validasi JPG/PNG/WebP maks. 2 MB).
- Bar berbagi berita di bagian bawah halaman detail artikel (`resources/views/portal/posts/show.blade.php`) untuk WhatsApp, Facebook, X, tombol salin tautan berumpan balik `aria-live="polite"`, dan tombol `navigator.share` khusus perangkat yang mendukung.
- Tombol tampil/sembunyikan kata sandi (`initPasswordToggles()`) di `/admin/login` serta pratinjau gambar langsung (`initImagePreviews()`) di form berita admin.
- Method `Post::renderedBody()` untuk menyaring duplikasi `<img>` foto utama tanpa `<figcaption>` pada tampilan artikel maupun pratinjau awal editor.
- Aset WebP `public/images/bupati_wakil_sinjai.webp` (`40 KB`, turun dari `388 KB` PNG) dengan `<picture>` dan fallback PNG pada `resources/views/components/leadership-section.blade.php`.
- Pengujian regresi pada `tests/Feature/AdminPanelTest.php` untuk kewajiban gambar utama serta pembuatan otomatis `slug` dan `excerpt`.

### Diubah
- Navigasi publik diringkas menjadi 7 menu utama mulai breakpoint `lg` (`1024px`) dengan dropdown `Olahraga` (`Cabang Olahraga`, `Direktori Atlet`, `Prestasi Olahraga`, `Pembinaan & TC`); navigasi dan lencana pengguna panel admin turut dipindahkan ke `lg+`/`xl+` agar tidak meluber di tablet.
- Footer publik menampilkan kontak dan ikon media sosial SVG solid secara dinamis dari `SiteSetting` dengan alamat bawaan `Jl. Bulu Kunyi, Kelurahan Balangnipa, Kecamatan Sinjai Utara, Kabupaten Sinjai, Sulawesi Selatan.`, menghapus tautan `Lihat Lokasi Sarana` dan teks `Pemerintah Kabupaten Sinjai`, memakai grid `4/4/4` di `lg` dan `5/3/4` di `xl`, menata baris bawah vertikal di mobile serta kiri-kanan di `sm+` (tautan `Masuk Admin`/`Panel Admin`), dan menaikkan padding bawah agar tidak bertumpuk dengan widget `a11y-sinjaikab`.
- Form berita (`resources/views/admin/posts/form.blade.php`) menghapus input `slug` dan `ringkasan` (keduanya dihasilkan otomatis saat simpan dan `slug` dijaga tetap saat ubah), mewajibkan gambar utama saat tambah atau saat berita belum bergambar, memindahkan kolom tanggal terbit ke bawah, dan menampilkan waktu pembaruan terakhir; daftar berita menampilkan ringkasan serta fallback thumbnail.
- Foto Stadion H. Andi Bintang (`public/images/stadion-andi-bintang.jpg`) diganti dokumentasi asli domain publik Pemkab Sinjai (`696×496`, rasio `aspect-[4/3]`); hero beranda menampilkan badge `MOMPO PEMUDANA, MANGGOLA OLAHRAGANA`, rasio `aspect-[16/10]`, dan CTA sekunder `Sarana & Tarif`.
- Format `<title>` diseragamkan memakai akhiran `| Dispora Sinjai` pada subhalaman publik dan panel admin (termasuk `Cabang Olahraga`, `Atlet`, dan `Masuk Admin`); subjudul halaman dan keterangan publik dipersingkat tanpa buzzword atau em-dash; subjudul brand header dinaikkan ke `text-[11px]`.
- Widget `a11y-sinjaikab` dipin ke commit `34e27e2fa7a8aee93c9bafe207ffcd534f8af24b` dengan hash SRI `sha384` dan `crossorigin="anonymous"`.
- `Chart.js` diubah ke dynamic `import('chart.js/auto')` di `initCharts()` sehingga halaman tanpa grafik tidak mengunduh bundle grafik.
- Target sentuh tombol dan picker toolbar Quill di mobile dinaikkan menjadi `44×44px` dengan `flex-wrap`, `aria-label` Bahasa Indonesia, dan styling gambar `.ql-editor img` yang seragam dengan `.editorial-body img`.
- Dokumentasi `README.md`, `PRODUCT.md`, dan `DESIGN.md` diselaraskan dengan breakpoint `1024px`, fitur `/admin/pengaturan`, serta gaya penulisan langsung.

### Diperbaiki
- Menambahkan `RateLimiter` per kombinasi `username` dan IP (5 percobaan per 60 detik), batas `max:255` pada kata sandi, dan pesan gagal seragam bagi akun tanpa akses admin di `App\Http\Controllers\Admin\AuthController`; batas throttle rute login dinaikkan ke `throttle:20,1` sebagai lapis penahan banjir IP.
- Menambahkan ikon `chevron_left` dan `chevron_right` yang sebelumnya hilang dari subset `icon_names` Google Fonts layout admin serta menyinkronkan subset ikon layout publik (`chat`, `call`, `mail`, `schedule`, `keyboard_arrow_down`, `check`, `content_copy`, `share`).
- Memperbaiki duplikasi foto utama pada 4 berita hasil migrasi WordPress (termasuk `/berita/2041`) melalui `Post::renderedBody()` tanpa mengubah data mentah basis data.
- Menyinkronkan `streetAddress` pada JSON-LD `GovernmentOrganization` di beranda dengan `SiteSetting::allCached()` agar mengikuti perubahan alamat dari `/admin/pengaturan`.
- Memperluas pengecekan `PostController::deleteImageIfUnused()` ke kolom `posts.body` dan `pages.body`, serta menetapkan batas `max:100000` pada isi berita.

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
