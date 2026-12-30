# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
- **Pengguna utama (olahraga & pemuda):** Pemuda, atlet pelajar, pelatih, wasit, dan klub olahraga Kabupaten Sinjai yang mengakses direktori cabang olahraga, atlet, tenaga keolahragaan, rekam jejak prestasi, serta informasi program kepemudaan dan TC.
- **Pengguna utama (masyarakat umum):** Warga dan pemohon layanan yang mengecek lokasi fasilitas olahraga, koordinat, tarif resmi retribusi aktif, serta ringkasan realisasi PAD daerah.
- **Pengguna pendukung (belum terkonfirmasi sebagai target utama):** Pengurus KONI/NPCI/OKP, pimpinan daerah, dan jurnalis yang memantau data agregat.

## Product Purpose
Menyajikan data publik cabang olahraga, prestasi atlet, sarana olahraga, kepemudaan, berita, serta layanan PPID Dinas Pemuda dan Olahraga Kabupaten Sinjai. Data olahraga, prestasi, OKP, dan retribusi ditarik langsung dari API publik SI-MOMPO (PORABASE). Keberhasilan diukur dari kecocokan angka dengan sumber resmi, kemudahan warga mencari direktori dan tarif di ponsel, serta tidak bocornya data pribadi atau kredensial.

## Positioning
Portal ini menarik angka dari satu sumber API resmi (`https://simompo.sinjaikab.go.id/api/v1`) dengan cache server dan fallback aman. Tidak menggandakan input data olahraga internal atau menyimpan transaksi rinci.

## Operating Context
- **Aplikasi web:** Laravel 13, Blade, Tailwind CSS v4 (Vite), dan Chart.js.
- **Lingkungan target:** Server internal / subdomain resmi Pemerintah Kabupaten Sinjai (`.sinjaikab.go.id`).
- **Konsumsi API:** Hanya metode `GET` melalui backend (`X-API-Key` disimpan di `.env` server), rate limit 60 permintaan/menit/IP, cache respons sukses default 300 detik.
- **Perangkat:** Harus berjalan ringan dan terbaca pada ponsel berspesifikasi rendah maupun desktop.

## Capabilities and Constraints
- **Tersedia dari API SI-MOMPO:** Statistik tahunan (`/statistik`), realisasi PAD bulanan/per fasilitas/per kategori/per metode (`/pad/*`), personil per peran (`/personil/per-peran`), klub per cabor (`/klub/per-cabor`), daftar cabor KONI/NPCI (`/cabor`), statistik OKP (`/okp/statistik`), rekap prestasi (`/prestasi/rekap`), katalog fasilitas dan tarif aktif (`/fasilitas`), serta direktori atlet, pelatih, dan wasit (`/atlet`, `/pelatih`, `/wasit`).
- **Privasi publik ketat:** Direktori tidak boleh menampilkan NIK, tempat/tanggal lahir, alamat pribadi, kontak pribadi, agama, pekerjaan, nomor lisensi/sertifikat, maupun transaksi rinci.
- **Transparansi hitungan data:** Angka atlet di `/statistik` menghitung orang unik (`355` pada snapshot 2026), sedangkan `pagination.total` di `/atlet` menghitung entri relasi atlet dan cabor (`365`). UI menjelaskan perbedaan itu secara terbuka.
- **Normalisasi data sumber:** Field `foto_url`, `lembaga_penerbit`, dan `tahun_terbit` dapat bernilai `null` atau `0`; `lembaga_penerbit` dapat memiliki spasi berlebih; sebagian fasilitas memiliki daftar `tarif` kosong.
- **Batas ruang lingkup saat ini:** SI-MOMPO adalah **aplikasi internal** instansi, jadi portal ini tidak menautkannya sebagai tombol akses publik dan hanya menampilkan data rekap lewat backend API. Portal menyediakan **PPID Pelaksana** (`/ppid` dengan Daftar Informasi Publik 4 kategori UU KIP dan arsip dokumen), **Permohonan Informasi Publik** (`/ppid/permohonan` dan `/ppid/lacak` dengan nomor tiket, tenggat 10 hari kerja, dan unduhan PDF jawaban privat bertanda tangan), pengelolaan **Berita, Halaman, dan PPID**, **Pengaturan Kontak & Media Sosial**, serta **panel admin Blade 2-role** (`super_admin` dan `admin`, login username-only di `/admin/login`). Pengajuan peminjaman sarpras, registrasi OKP/klub daring, dan autentikasi pengguna publik belum tersedia.

## Brand Commitments
- **Nama resmi:** Dinas Pemuda dan Olahraga Kabupaten Sinjai (Dispora Sinjai).
- **Bahasa & istilah:** Bahasa Indonesia baku untuk istilah keolahragaan dan pemerintahan daerah (*Cabor*, *KONI*, *NPCI*, *OKP*, *TC*, *PAD*). Nama aplikasi internal *SI-MOMPO* tidak ditampilkan sebagai tautan atau atribusi pada antarmuka publik.
- **Aset identitas:** Lambang resmi Kabupaten Sinjai pada `public/images/logo.png` (header, footer, favicon, `apple-touch-icon`) dan gambar berbagi sosial default pada `public/images/meta.png` (`og:image`, `twitter:image`).

## Evidence on Hand
- **API aktif terverifikasi:** `https://simompo.sinjaikab.go.id/api/v1` (15 endpoint data + `/manual`). Snapshot verifikasi 2026: `36` cabor (`33` KONI, `3` NPCI), `32` klub, `355` atlet unik, `31` pelatih, `19` wasit, `5` OKP, `136` partisipasi prestasi, `7` kategori / `9` lokasi fasilitas, `Rp 21.061.000` PAD terverifikasi (`180` transaksi `QRIS`).
- **Aset visual lokal (`public/images/`):** `hero-atletik.jpg`, `paskibraka-sinjai-2026.webp`, `knpi-sinjai-2026.webp`, `dayung-porprov-2026.webp`, `atletik-porprov-2026.webp`, `futsal-haornas-2026.webp`, `stadion-andi-bintang.jpg` (seluruhnya dokumentasi resmi Dispora/Humas Pemkab Sinjai).
- **Konten & dokumen lokal (`public/images/`, `public/documents/`):** 61 berita (`2022–2026`), 1 halaman profil (`VISI & MISI`), dan 5 entri Daftar Informasi Publik PPID awal (termasuk 2 PDF lokal `2021-LKJ-Dispora.pdf` dan `SK-PA-2022.pdf`, serta 92 gambar berita lokal). Rute lama `/dokumen` dialihkan permanen (`301`) ke `/ppid`. Berkas tanggapan permohonan informasi disimpan privat di `storage/app/private/ppid-responses/`.
- **Belum memiliki endpoint API (dilarang mengarang klaim/testimoni baru):** Jadwal rinci program Pemusatan Latihan (TC) serta detail nama/profil pengurus OKP per organisasi.

## Product Principles
1. **Satu sumber data resmi:** Semua angka statistik, direktori, medali, fasilitas, dan PAD ditarik dari API SI-MOMPO tanpa angka rekaan.
2. **Privasi dan keamanan bawaan:** API key hanya berada di server; seluruh data publik mengikuti batas privasi ketat dari pengelola SI-MOMPO.
3. **Kejujuran atas kekosongan data:** Ketika API gagal, kosong, atau atribut bernilai `null`, tampilkan fallback jujur tanpa memunculkan error mentah.
4. **Ramah ponsel dan aksesibel:** Struktur ringan, navigasi jelas, dan mudah dibaca di perangkat layar kecil maupun spesifikasi terbatas.

## Accessibility & Inclusion
- Target standar aksesibilitas **WCAG AA** pada seluruh halaman publik.
- Menggunakan bahasa Indonesia baku (`lang="id"`), label formulir eksplisit, navigasi keyboard penuh dengan fokus terlihat, dukungan pembaca layar (`aria-label`, `aria-expanded`, `aria-controls`), serta menghormati preferensi pengurangan gerak (`prefers-reduced-motion`).
