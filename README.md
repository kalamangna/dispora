# Portal Publik Dispora Kabupaten Sinjai

Portal data publik cabang olahraga, prestasi atlet, sarana olahraga, kepemudaan, berita, dan layanan PPID Dinas Pemuda dan Olahraga Kabupaten Sinjai, lengkap dengan panel admin pengelola konten.

## Fitur Utama

- Ringkasan statistik tahunan pemuda, olahraga, prestasi, dan realisasi PAD terverifikasi di beranda.
- Direktori cabang olahraga KONI dan NPCI dengan filter induk organisasi dan pencarian nama.
- Direktori atlet ber-pagination dengan filter cabang olahraga, nama, jenis kelamin, serta keterangan perbedaan hitungan atlet unik dan entri relasi.
- Rekap prestasi atlet dan grafik Chart.js berdasarkan tingkat kejuaraan, tahun pelaksanaan, dan cabang olahraga.
- Statistik organisasi kepemudaan (OKP) dan kegiatan tahunan beserta ringkasan program pemberdayaan.
- Halaman pembinaan dan TC dengan direktori pelatih serta wasit berlisensi yang menampilkan status berlaku tanpa nomor lisensi atau kontak pribadi.
- Katalog fasilitas olahraga dengan filter kategori, tarif resmi aktif, tautan Google Maps, serta grafik transparansi PAD per bulan, fasilitas, kategori, dan metode pembayaran.
- Halaman berita, profil kelembagaan, PPID Pelaksana (`/ppid` dengan Daftar Informasi Publik 4 kategori UU KIP dan arsip PDF lokal), serta layanan permohonan informasi publik daring (`/ppid/permohonan` dan `/ppid/lacak`) dengan nomor tiket, tenggat 10 hari kerja, dan unduhan PDF jawaban privat bertanda tangan.
- Panel admin Blade dua peran (`super_admin` dan `admin`) dengan login username untuk mengelola berita, halaman profil, dokumen dan permohonan PPID, akun pengelola, serta kontak dan media sosial footer.
- Peta situs dinamis di `/sitemap.xml` dan pembatasan indeksasi `/admin/` serta `/ppid/permohonan/berhasil` pada `public/robots.txt`.

## Prasyarat Sistem

- PHP 8.3 atau lebih baru dengan ekstensi standar Laravel (`curl`, `mbstring`, `openssl`, `pdo_sqlite` atau `pdo_mysql`).
- Composer 2.
- Node.js 20 atau lebih baru dan npm.
- Akses jaringan dari server aplikasi ke API publik SI-MOMPO.

## Langkah Instalasi

1. Masuk ke direktori proyek dan pasang dependensi PHP:
   ```bash
   composer install
   ```
2. Pasang dependensi frontend:
   ```bash
   npm install
   ```
3. Salin templat lingkungan bila berkas `.env` belum tersedia, lalu buat kunci aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Isi variabel `SIMOMPO_API_BASE_URL` dan `SIMOMPO_API_KEY` pada berkas `.env` dengan nilai yang diperoleh dari pengelola SI-MOMPO.
5. Siapkan basis data SQLite untuk cache dan sesi, lalu jalankan migrasi:
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```
6. Kompilasi aset frontend:
   ```bash
   npm run build
   ```

## Perintah Operasional Utama

```bash
# Menjalankan server pengembangan lokal
php artisan serve

# Mengompilasi aset CSS dan JavaScript untuk produksi
npm run build

# Memeriksa gaya kode PHP
./vendor/bin/pint --test

# Menjalankan pengujian otomatis
php artisan test

# Mengimpor konten berita dan halaman dari berkas JSON hasil migrasi
php artisan wp:import database/seeders/data/wordpress-content.json

# Mencari atau menghapus gambar berita yatim di public/images/posts/
php artisan posts:prune-images
php artisan posts:prune-images --delete

# Membuat atau memperbarui akun admin panel (password diminta interaktif)
php artisan admin:create nama_user --role=admin
php artisan admin:create nama_super_admin --role=super_admin

# Membersihkan cache konfigurasi dan respons API
php artisan config:clear
php artisan cache:clear
```
