# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
- **Pengguna utama (ekosistem olahraga & pemuda):** Pemuda, atlet pelajar, pelatih, wasit, dan klub olahraga Kabupaten Sinjai yang mengakses direktori cabang olahraga, atlet, tenaga keolahragaan, rekam jejak prestasi, serta informasi program kepemudaan dan TC.
- **Pengguna utama (masyarakat umum):** Warga dan pemohon layanan yang mengecek lokasi fasilitas olahraga, koordinat, tarif resmi retribusi aktif, serta ringkasan realisasi PAD daerah.
- **Pengguna pendukung (belum terkonfirmasi sebagai target utama):** Pengurus KONI/NPCI/OKP, pimpinan daerah, dan jurnalis yang memantau data agregat.

## Product Purpose
Menyajikan portal publik baca-saja resmi Dinas Pemuda dan Olahraga Kabupaten Sinjai yang terintegrasi langsung dengan API publik SI-MOMPO (PORABASE). Keberhasilan diukur dari keakuratan angka terhadap data terverifikasi SI-MOMPO, kemudahan warga mencari direktori dan tarif fasilitas dari perangkat ponsel, serta tidak tereksposnya data pribadi maupun kredensial.

## Positioning
Berfungsi sebagai etalase data terbuka yang menarik angka langsung dari satu sumber resmi — API SI-MOMPO (`https://simompo.sinjaikab.go.id/api/v1`) — dengan caching server-side dan fallback aman. Tidak menggandakan input data internal atau menyimpan transaksi rinci.

## Operating Context
- **Aplikasi web:** Laravel 13, Blade, Tailwind CSS v4 (Vite), dan Chart.js.
- **Lingkungan target:** Server internal / subdomain resmi Pemerintah Kabupaten Sinjai (`.sinjaikab.go.id`).
- **Konsumsi API:** Hanya metode `GET` melalui backend (`X-API-Key` disimpan di `.env` server), rate limit 60 permintaan/menit/IP, cache respons sukses default 300 detik.
- **Perangkat:** Harus berjalan ringan dan terbaca pada ponsel berspesifikasi rendah maupun desktop.

## Capabilities and Constraints
- **Tersedia dari API SI-MOMPO:** Statistik tahunan (`/statistik`), realisasi PAD bulanan/per fasilitas/per kategori/per metode (`/pad/*`), personil per peran (`/personil/per-peran`), klub per cabor (`/klub/per-cabor`), daftar cabor KONI/NPCI (`/cabor`), statistik OKP (`/okp/statistik`), rekap prestasi (`/prestasi/rekap`), katalog fasilitas dan tarif aktif (`/fasilitas`), serta direktori atlet, pelatih, dan wasit (`/atlet`, `/pelatih`, `/wasit`).
- **Privasi publik ketat:** Direktori tidak boleh menampilkan NIK, tempat/tanggal lahir, alamat pribadi, kontak pribadi, agama, pekerjaan, nomor lisensi/sertifikat, maupun transaksi rinci.
- **Transparansi hitungan data:** Angka atlet di `/statistik` merupakan orang unik (`355` pada snapshot 2026), sedangkan `pagination.total` di `/atlet` merupakan entri relasi atlet–cabor (`365`). UI wajib menjelaskan perbedaan tersebut.
- **Normalisasi data sumber:** Field `foto_url`, `lembaga_penerbit`, dan `tahun_terbit` dapat bernilai `null` atau `0`; `lembaga_penerbit` dapat memiliki spasi berlebih; sebagian fasilitas memiliki daftar `tarif` kosong.
- **Batas ruang lingkup saat ini (baca-saja):** Pengajuan peminjaman sarpras, registrasi OKP/klub daring, autentikasi pengguna publik, dan CMS berita belum termasuk dalam portal ini dan masih mengarah ke layanan terpisah bila tersedia.

## Brand Commitments
- **Nama resmi:** Dinas Pemuda dan Olahraga Kabupaten Sinjai (Dispora Sinjai).
- **Bahasa & istilah:** Bahasa Indonesia baku dengan istilah resmi keolahragaan dan pemerintahan daerah (*Cabor*, *KONI*, *NPCI*, *OKP*, *TC*, *PAD*, *SI-MOMPO*, *PORABASE*).
- **Aset identitas:** Emblem geometris Dispora Sinjai (disertakan inline SVG pada header, footer, dan favicon).

## Evidence on Hand
- **API aktif terverifikasi:** `https://simompo.sinjaikab.go.id/api/v1` (15 endpoint data + `/manual`). Snapshot verifikasi 2026: `36` cabor (`33` KONI, `3` NPCI), `32` klub, `355` atlet unik, `31` pelatih, `19` wasit, `5` OKP, `136` partisipasi prestasi, `7` kategori / `9` lokasi fasilitas, `Rp 21.061.000` PAD terverifikasi (`180` transaksi `QRIS`).
- **Aset visual lokal (`public/images/`):** `hero-atletik.jpg`, `pemuda-forum.jpg`, `dayung-muara-tangka.jpg`, `stadion-andi-bintang.jpg`, `futsal-gor-sinjai.jpg` (berasal dari proyek Stitch `10863950559608554717`).
- **Belum memiliki endpoint API (dilarang mengarang klaim/testimoni baru):** Berita dinamis, jadwal rinci program Pemusatan Latihan (TC), serta detail nama/profil pengurus OKP per organisasi.

## Product Principles
1. **Satu sumber data resmi:** Semua angka statistik, direktori, medali, fasilitas, dan PAD bersumber langsung dari API SI-MOMPO tanpa angka rekaan.
2. **Privasi dan keamanan bawaan:** API key hanya berada di server; seluruh data publik mengikuti batas privasi ketat dari pengelola SI-MOMPO.
3. **Kejujuran atas kekosongan data:** Ketika API gagal, kosong, atau atribut bernilai `null`, tampilkan fallback jujur tanpa memunculkan error mentah.
4. **Ramah ponsel dan aksesibel:** Struktur ringan, navigasi jelas, dan mudah dibaca di perangkat layar kecil maupun spesifikasi terbatas.

## Accessibility & Inclusion
- Target standar aksesibilitas **WCAG AA** pada seluruh halaman publik.
- Menggunakan bahasa Indonesia baku (`lang="id"`), label formulir eksplisit, navigasi keyboard penuh dengan fokus terlihat, dukungan pembaca layar (`aria-label`, `aria-expanded`, `aria-controls`), serta menghormati preferensi pengurangan gerak (`prefers-reduced-motion`).
